<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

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
}
