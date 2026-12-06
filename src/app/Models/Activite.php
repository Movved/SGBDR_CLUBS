<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activite extends Model
{
    protected $table = 'activites';
    protected $primaryKey = 'id_activite';
    public $timestamps = false;
    protected $guarded = [];

    public function mandat() { return $this->belongsTo(Mandat::class, 'id_mandat', 'id_mandat'); }
    public function deposant() { return $this->belongsTo(Etudiant::class, 'id_deposant', 'id_utilisateur'); }
    public function decisions() { return $this->hasMany(Decision::class, 'id_activite', 'id_activite'); }
    public function reservations() { return $this->hasMany(Reservation::class, 'id_activite', 'id_activite'); }
    public function bilan() { return $this->hasOne(Bilan::class, 'id_activite', 'id_activite'); }
    public function historiques() { return $this->hasMany(Historique::class, 'id_activite', 'id_activite'); }
}
