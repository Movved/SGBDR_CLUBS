<?php
// Adaptateur de lecture pour les vues, sans enregistrement ni modification des modèles.
use App\Models\Activite;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$etapes = [
    'VALIDEE_PARRAIN'=>'À examiner par le responsable',
    'VALIDEE_RESPONSABLE'=>'En direction',
    'VALIDEE'=>'Validation terminée',
    'REALISEE'=>'Activité réalisée',
    'ARCHIVEE'=>'Archives',
];
$champ = static function ($objet, $cles, $defaut = null) {
    $valeurs = $objet instanceof \Illuminate\Database\Eloquent\Model
        ? $objet->getAttributes() : (array) $objet;
    foreach ($cles as $cle) {
        if (isset($valeurs[$cle]) && $valeurs[$cle] !== '') return $valeurs[$cle];
    }
    return $defaut;
};
$dateFr = static function ($valeur, $format='d/m/Y') {
    if (!$valeur) return '—';
    try { return \Carbon\Carbon::parse($valeur)->format($format); }
    catch (\Exception $e) { return '—'; }
};
$titre = static fn($a) => $champ($a,['titre','intitule','nom','libelle'],'Activité n° '.$a->getKey());
$club = static fn($a) => $champ($a->mandat?->organisation,['nom','nom_organisation','libelle','sigle'],'Organisation non renseignée');
$debut = static fn($a) => $champ($a,['date_debut','debut','date_activite']);
$statut = static fn($a) => $a->getRawOriginal('statut');
$texte = static fn($v) => is_string($v) ? trim($v) : '';
$requete = static fn() => Activite::with('mandat.organisation')
    ->whereIn('statut',array_keys($etapes))->orderByDesc('date_depot');

if (request()->routeIs('responsable.demandes.show')) {
    $activite = $requete()->findOrFail($id);
    $activites = collect([$activite]);
} elseif (!isset($activites)) {
    $activites = $requete()->get();
}
$clubs = $activites->map($club)->unique()->sort()->values();
$recherche = $texte(request('q'));
$choixClub = $texte(request('club'));
$choixStatut = $texte(request('statut'));
if (!request()->routeIs('responsable.dashboard','responsable.demandes.show')) {
    $activites = $activites->filter(static fn($a) =>
        (!$recherche || mb_stripos($titre($a),$recherche)!==false)
        && ($choixClub==='' || $club($a)===$choixClub)
        && ($choixStatut==='' || $statut($a)===$choixStatut)
    )->values();
}
// Charger uniquement les enregistrements des activités admises par le tableau de bord.
$associes = static function ($table) use ($activites) {
    $cles = $activites->map(fn($a)=>$a->getKey())->all();
    if (!$cles) return collect();
    $fk = collect(['id_activite','activite_id'])->first(fn($nom)=>Schema::hasColumn($table,$nom));
    if (!$fk) return null;
    return DB::table($table)->whereIn($fk,$cles)->get()->groupBy($fk);
};
if (request()->routeIs('responsable.documents','responsable.statistiques','responsable.demandes.show')) {
    $bilans = $associes('bilans');
}
if (request()->routeIs('responsable.historique','responsable.demandes.show')) {
    $decisions = $associes('decisions');
}
