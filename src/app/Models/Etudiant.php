<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $table = 'etudiants';
    protected $primaryKey = 'id_utilisateur';
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    public function utilisateur() { return $this->belongsTo(User::class, 'id_utilisateur', 'id_utilisateur'); }
}
