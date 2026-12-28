<?php

namespace Tests\Feature;

use App\Models\Mandat;
use App\Models\Organisation;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Tests d'intégration PostgreSQL pour la création automatique du premier mandat,
 * le renouvellement / la clôture et le respect des contraintes métier SGBDR.
 *
 * Exécution :
 * docker compose exec -e DB_CONNECTION=pgsql app php artisan test --filter=OrganisationMandatTest
 */
class OrganisationMandatTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        if (DB::getDriverName() !== 'pgsql') {
            $this->markTestSkipped('Ces tests vérifient les contraintes et triggers PostgreSQL (exécuter avec DB_CONNECTION=pgsql).');
        }

        $this->seed(RoleSeeder::class);
        $this->admin = $this->creerPersonnel('admin@test.ma', 'ADMINISTRATEUR');
    }

    public function test_creation_club_genere_premier_mandat_un_an_avec_date_creation(): void
    {
        $parrain = $this->creerPersonnel('parrain.club@test.ma', 'PARRAIN');

        $response = $this->actingAs($this->admin)->post(route('admin.organisations.store'), [
            'type_organisation' => 'CLUB',
            'nom' => 'Club IA',
            'date_creation' => '2026-09-01',
            'id_parrain' => $parrain->id_utilisateur,
            'description' => 'Intelligence artificielle',
            'actif' => '1',
        ]);

        $response->assertRedirect(route('admin.organisations.index'));
        $response->assertSessionHas('ok');

        $org = Organisation::where('nom', 'Club IA')->firstOrFail();
        $mandats = Mandat::where('id_organisation', $org->id_organisation)->get();

        $this->assertCount(1, $mandats);
        $this->assertSame('2026-09-01', $mandats[0]->date_debut->toDateString());
        $this->assertSame('2027-09-01', $mandats[0]->date_fin->toDateString());
        $this->assertTrue($mandats[0]->date_fin->gt($mandats[0]->date_debut));
    }

    public function test_creation_club_sans_date_creation_utilise_date_du_jour(): void
    {
        $parrain = $this->creerPersonnel('parrain.today@test.ma', 'PARRAIN');
        $dateAttendueDebut = today()->toDateString();
        $dateAttendueFin = (today()->year + 1).'-09-01';

        $response = $this->actingAs($this->admin)->post(route('admin.organisations.store'), [
            'type_organisation' => 'CLUB',
            'nom' => 'Club Cybersécurité',
            'id_parrain' => $parrain->id_utilisateur,
            'actif' => '1',
        ]);

        $response->assertRedirect(route('admin.organisations.index'));

        $org = Organisation::where('nom', 'Club Cybersécurité')->firstOrFail();
        $mandat = Mandat::where('id_organisation', $org->id_organisation)->sole();

        $this->assertSame($dateAttendueDebut, $mandat->date_debut->toDateString());
        $this->assertSame($dateAttendueFin, $mandat->date_fin->toDateString());
        $this->assertTrue($mandat->date_fin->gt($mandat->date_debut));
    }

    public function test_creation_ade_genere_premier_mandat_un_an(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.organisations.store'), [
            'type_organisation' => 'ADE',
            'nom' => 'ADE ENSET',
            'date_creation' => '2026-09-15',
            'id_parrain' => null,
            'actif' => '1',
        ]);

        $response->assertRedirect(route('admin.organisations.index'));

        $ade = Organisation::where('type_organisation', 'ADE')->firstOrFail();
        $mandat = Mandat::where('id_organisation', $ade->id_organisation)->sole();

        $this->assertNull($ade->id_parrain);
        $this->assertSame('2026-09-15', $mandat->date_debut->toDateString());
        $this->assertSame('2027-09-01', $mandat->date_fin->toDateString());
    }

    public function test_deuxieme_ade_rejetee_proprement_sans_sql_ni_mandat_orphelin(): void
    {
        $this->actingAs($this->admin)->post(route('admin.organisations.store'), [
            'type_organisation' => 'ADE',
            'nom' => 'ADE ENSET',
            'date_creation' => '2026-09-01',
            'actif' => '1',
        ])->assertRedirect(route('admin.organisations.index'));

        $response = $this->actingAs($this->admin)
            ->from(route('admin.organisations.create'))
            ->post(route('admin.organisations.store'), [
                'type_organisation' => 'ADE',
                'nom' => 'Deuxième ADE',
                'date_creation' => '2026-09-01',
                'actif' => '1',
            ]);

        $response->assertRedirect(route('admin.organisations.create'));
        $response->assertSessionHasErrors('type_organisation');

        $message = session('errors')->first('type_organisation');
        $this->assertStringContainsString('ADE', $message);
        $this->assertStringNotContainsStringIgnoringCase('SQLSTATE', $message);
        $this->assertStringNotContainsStringIgnoringCase('insert into', $message);

        $this->assertDatabaseCount('organisations', 1);
        $this->assertDatabaseCount('mandats', 1);
    }

    public function test_erreurs_parrain_et_type_sont_rejetees_par_postgresql(): void
    {
        $nonParrain = $this->creerPersonnel('resp@test.ma', 'RESPONSABLE_VIE_ESTUDIANTINE');
        $parrain = $this->creerPersonnel('parrain.ok@test.ma', 'PARRAIN');

        // CLUB sans parrain -> chk_parrain_selon_type
        $r1 = $this->actingAs($this->admin)
            ->from(route('admin.organisations.create'))
            ->post(route('admin.organisations.store'), [
                'type_organisation' => 'CLUB',
                'nom' => 'Club sans parrain',
            ]);
        $r1->assertSessionHasErrors('id_parrain');
        $this->assertStringNotContainsStringIgnoringCase('SQLSTATE', session('errors')->first('id_parrain'));

        // ADE avec parrain -> chk_parrain_selon_type
        $r2 = $this->actingAs($this->admin)
            ->from(route('admin.organisations.create'))
            ->post(route('admin.organisations.store'), [
                'type_organisation' => 'ADE',
                'nom' => 'ADE avec parrain',
                'id_parrain' => $parrain->id_utilisateur,
            ]);
        $r2->assertSessionHasErrors('id_parrain');

        // Parrain n'ayant pas le rôle PARRAIN -> trg_verifier_organisation
        $r3 = $this->actingAs($this->admin)
            ->from(route('admin.organisations.create'))
            ->post(route('admin.organisations.store'), [
                'type_organisation' => 'CLUB',
                'nom' => 'Club mauvais role parrain',
                'id_parrain' => $nonParrain->id_utilisateur,
            ]);
        $r3->assertSessionHasErrors('id_parrain');
        $this->assertStringContainsString('PARRAIN', session('errors')->first('id_parrain'));

        // Type invalide -> chk_type_organisation
        $r4 = $this->actingAs($this->admin)
            ->from(route('admin.organisations.create'))
            ->post(route('admin.organisations.store'), [
                'type_organisation' => 'INCONNU',
                'nom' => 'Org invalide',
            ]);
        $r4->assertSessionHasErrors('type_organisation');

        $this->assertDatabaseCount('organisations', 0);
        $this->assertDatabaseCount('mandats', 0);
    }

    public function test_parrain_deja_assigne_a_un_club_est_rejete_par_postgresql(): void
    {
        $parrain = $this->creerPersonnel('parrain.unique@test.ma', 'PARRAIN');

        $this->actingAs($this->admin)->post(route('admin.organisations.store'), [
            'type_organisation' => 'CLUB',
            'nom' => 'Premier Club',
            'date_creation' => '2026-09-01',
            'id_parrain' => $parrain->id_utilisateur,
        ])->assertRedirect(route('admin.organisations.index'));

        $response = $this->actingAs($this->admin)
            ->from(route('admin.organisations.create'))
            ->post(route('admin.organisations.store'), [
                'type_organisation' => 'CLUB',
                'nom' => 'Second Club',
                'date_creation' => '2026-09-01',
                'id_parrain' => $parrain->id_utilisateur,
            ]);

        $response->assertSessionHasErrors('id_parrain');
        $this->assertStringContainsString('déjà associé', session('errors')->first('id_parrain'));
        $this->assertStringNotContainsStringIgnoringCase('SQLSTATE', session('errors')->first('id_parrain'));

        $this->assertDatabaseCount('organisations', 1);
        $this->assertDatabaseCount('mandats', 1);
    }

    public function test_chevauchement_et_dates_invalides_de_mandat_rejetes_proprement(): void
    {
        $parrain = $this->creerPersonnel('parrain.chev@test.ma', 'PARRAIN');
        $this->actingAs($this->admin)->post(route('admin.organisations.store'), [
            'type_organisation' => 'CLUB',
            'nom' => 'Club Musique',
            'date_creation' => '2026-09-01',
            'id_parrain' => $parrain->id_utilisateur,
        ]);

        $org = Organisation::where('nom', 'Club Musique')->firstOrFail();

        // Chevauchement avec le premier mandat (2026-09-01 au 2027-09-01)
        $rOverlap = $this->actingAs($this->admin)
            ->from(route('admin.organisations.edit', $org))
            ->post(route('admin.organisations.mandats.store', $org), [
                'date_debut' => '2027-06-01',
                'date_fin' => '2028-06-01',
            ]);

        $rOverlap->assertRedirect(route('admin.organisations.edit', $org));
        $rOverlap->assertSessionHasErrors('date_debut');
        $msgOverlap = session('errors')->first('date_debut');
        $this->assertStringContainsString('chevauche', $msgOverlap);
        $this->assertStringNotContainsStringIgnoringCase('SQLSTATE', $msgOverlap);

        // date_fin <= date_debut -> chk_mandat_dates
        $rDates = $this->actingAs($this->admin)
            ->from(route('admin.organisations.edit', $org))
            ->post(route('admin.organisations.mandats.store', $org), [
                'date_debut' => '2028-09-01',
                'date_fin' => '2028-09-01',
            ]);

        $rDates->assertSessionHasErrors('date_fin');
        $this->assertDatabaseCount('mandats', 1);

        // Renouvellement valide à partir du lendemain (aucun chevauchement)
        $rOk = $this->actingAs($this->admin)
            ->post(route('admin.organisations.mandats.store', $org), [
                'date_debut' => '2027-09-02',
            ]);
        $rOk->assertRedirect(route('admin.organisations.edit', $org));
        $this->assertDatabaseCount('mandats', 2);
    }

    public function test_cloture_mandat_depuis_fiche_organisation(): void
    {
        $parrain = $this->creerPersonnel('parrain.clot@test.ma', 'PARRAIN');
        $debut = today()->subMonths(2)->toDateString();

        $this->actingAs($this->admin)->post(route('admin.organisations.store'), [
            'type_organisation' => 'CLUB',
            'nom' => 'Club Sport',
            'date_creation' => $debut,
            'id_parrain' => $parrain->id_utilisateur,
        ]);

        $org = Organisation::where('nom', 'Club Sport')->firstOrFail();
        $mandat = Mandat::where('id_organisation', $org->id_organisation)->sole();
        $dateCloture = today()->toDateString();

        $response = $this->actingAs($this->admin)->patch(
            route('admin.organisations.mandats.cloturer', [$org, $mandat]),
            ['date_fin' => $dateCloture]
        );

        $response->assertRedirect(route('admin.organisations.edit', $org));
        $this->assertSame($dateCloture, $mandat->fresh()->date_fin->toDateString());
    }

    public function test_modification_mandat_depuis_fiche_organisation(): void
    {
        $parrain = $this->creerPersonnel('parrain.modif@test.ma', 'PARRAIN');

        $this->actingAs($this->admin)->post(route('admin.organisations.store'), [
            'type_organisation' => 'CLUB',
            'nom' => 'Club Photo',
            'date_creation' => '2026-09-01',
            'id_parrain' => $parrain->id_utilisateur,
        ]);

        $org = Organisation::where('nom', 'Club Photo')->firstOrFail();
        $mandat = Mandat::where('id_organisation', $org->id_organisation)->sole();

        // Mise à jour valide
        $rOk = $this->actingAs($this->admin)->patch(
            route('admin.organisations.mandats.update', [$org, $mandat]),
            ['date_debut' => '2026-09-10', 'date_fin' => '2027-09-15']
        );
        $rOk->assertRedirect(route('admin.organisations.edit', $org));
        $this->assertSame('2026-09-10', $mandat->fresh()->date_debut->toDateString());
        $this->assertSame('2027-09-15', $mandat->fresh()->date_fin->toDateString());

        // Dates invalides (date_fin <= date_debut) -> chk_mandat_dates
        $rInvalide = $this->actingAs($this->admin)
            ->from(route('admin.organisations.edit', $org))
            ->patch(
                route('admin.organisations.mandats.update', [$org, $mandat]),
                ['date_debut' => '2027-09-15', 'date_fin' => '2027-09-15']
            );
        $rInvalide->assertSessionHasErrors('date_fin');
        $this->assertSame('2026-09-10', $mandat->fresh()->date_debut->toDateString());

        // Ajout d'un second mandat puis tentative de chevauchement lors de la modification
        $this->actingAs($this->admin)->post(route('admin.organisations.mandats.store', $org), [
            'date_debut' => '2027-09-16',
            'date_fin' => '2028-09-01',
        ]);

        $rOverlap = $this->actingAs($this->admin)
            ->from(route('admin.organisations.edit', $org))
            ->patch(
                route('admin.organisations.mandats.update', [$org, $mandat]),
                ['date_debut' => '2026-09-10', 'date_fin' => '2027-09-20']
            );
        $rOverlap->assertSessionHasErrors('date_debut');
        $this->assertSame('2027-09-15', $mandat->fresh()->date_fin->toDateString());
    }

    public function test_mandat_ade_ne_peut_pas_proposer_activite(): void
    {
        $this->actingAs($this->admin)->post(route('admin.organisations.store'), [
            'type_organisation' => 'ADE',
            'nom' => 'ADE ENSET',
            'date_creation' => '2026-09-01',
        ]);

        $ade = Organisation::where('type_organisation', 'ADE')->firstOrFail();
        $mandatAde = Mandat::where('id_organisation', $ade->id_organisation)->sole();

        $exception = null;
        try {
            DB::transaction(function () use ($mandatAde) {
                DB::table('activites')->insert([
                    'id_mandat' => $mandatAde->id_mandat,
                    'titre' => 'Activité interdite ADE',
                    'date_debut' => '2026-11-01 10:00:00',
                    'date_fin' => '2026-11-01 12:00:00',
                    'nb_participants_prevus' => 20,
                    'statut' => 'BROUILLON',
                ]);
            });
        } catch (QueryException $e) {
            $exception = $e;
        }

        $this->assertNotNull($exception, 'La règle R5 doit empêcher un mandat de l\'ADE de proposer une activité.');
        $this->assertStringContainsString('R5', $exception->getMessage());
        $this->assertDatabaseCount('activites', 0);
    }

    public function test_entree_mandats_retiree_du_menu_et_module_autonome_supprime(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.organisations.index'));
        $response->assertOk();
        $response->assertDontSee('>Mandats</span>', false);

        $this->actingAs($this->admin)->get('/admin/mandats')->assertNotFound();
    }

    private function creerPersonnel(string $email, string $roleLibelle): User
    {
        $idRole = DB::table('roles')->where('libelle', $roleLibelle)->value('id_role');

        $id = DB::transaction(function () use ($email, $idRole) {
            $userId = DB::table('utilisateurs')->insertGetId([
                'nom' => 'Test',
                'prenom' => 'User',
                'email' => $email,
                'password' => Hash::make('password'),
                'actif' => true,
                'id_role' => $idRole,
                'created_at' => now(),
                'updated_at' => now(),
            ], 'id_utilisateur');

            DB::table('personnels')->insert([
                'id_utilisateur' => $userId,
                'departement' => 'Test',
            ]);

            return $userId;
        });

        return User::findOrFail($id);
    }
}
