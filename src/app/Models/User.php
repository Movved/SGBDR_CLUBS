<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    protected $table = 'utilisateurs';
    protected $primaryKey = 'id_utilisateur';

    protected $fillable = ['nom', 'prenom', 'email', 'password', 'photo', 'telephone', 'actif', 'id_role'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'actif' => 'boolean'];
    }

    public function role() { return $this->belongsTo(Role::class, 'id_role', 'id_role'); }
    public function etudiant() { return $this->hasOne(Etudiant::class, 'id_utilisateur', 'id_utilisateur'); }
    public function personnel() { return $this->hasOne(Personnel::class, 'id_utilisateur', 'id_utilisateur'); }
    public function notifications() { return $this->hasMany(Notification::class, 'id_destinataire', 'id_utilisateur'); }

    public function aLeRole(string ...$roles): bool
    {
        return in_array($this->role?->libelle, $roles, true);
    }

    public function getNomCompletAttribute(): string
    {
        return $this->prenom.' '.$this->nom;
    }

    /**
     * Retourne le mandat actif d'un CLUB dont l'utilisateur est actuellement Président (règle R6).
     */
    public function mandatPresidentActif(): ?Mandat
    {
        if (! $this->aLeRole('ETUDIANT')) {
            return null;
        }

        $idMandat = DB::table('occupations as oc')
            ->join('fonctions as f', 'f.id_fonction', '=', 'oc.id_fonction')
            ->join('mandats as m', 'm.id_mandat', '=', 'oc.id_mandat')
            ->join('organisations as o', 'o.id_organisation', '=', 'm.id_organisation')
            ->where('oc.id_etudiant', $this->id_utilisateur)
            ->where('f.libelle', 'Président')
            ->where('o.type_organisation', 'CLUB')
            ->whereRaw("CURRENT_DATE BETWEEN oc.date_debut AND COALESCE(oc.date_fin, DATE '9999-12-31')")
            ->value('m.id_mandat');

        return $idMandat ? Mandat::with('organisation')->find($idMandat) : null;
    }

    public function estPresidentClub(): bool
    {
        return $this->mandatPresidentActif() !== null;
    }

    public function estMembreClub(): bool
    {
        return $this->occupationsActives()->contains('type_organisation', 'CLUB');
    }

    public function estMembreAde(): bool
    {
        return $this->occupationsActives()->contains('type_organisation', 'ADE');
    }

    /**
     * Retourne les fonctions de bureau actuellement occupées par l'étudiant.
     */
    public function occupationsActives(): Collection
    {
        if (! $this->aLeRole('ETUDIANT')) {
            return collect();
        }

        return DB::table('occupations as oc')
            ->join('fonctions as f', 'f.id_fonction', '=', 'oc.id_fonction')
            ->join('mandats as m', 'm.id_mandat', '=', 'oc.id_mandat')
            ->join('organisations as o', 'o.id_organisation', '=', 'm.id_organisation')
            ->where('oc.id_etudiant', $this->id_utilisateur)
            ->whereRaw("CURRENT_DATE BETWEEN oc.date_debut AND COALESCE(oc.date_fin, DATE '9999-12-31')")
            ->select('o.id_organisation', 'o.nom as organisation', 'o.type_organisation', 'm.id_mandat', 'f.libelle as fonction')
            ->get();
    }
}
