<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $table = 'reservations';
    protected $primaryKey = 'id_reservation';
    public $timestamps = false;
    protected $guarded = [];

    public function activite() { return $this->belongsTo(Activite::class, 'id_activite', 'id_activite'); }
    public function salle() { return $this->belongsTo(Salle::class, 'id_salle', 'id_salle'); }
    public function confirmeur() { return $this->belongsTo(Personnel::class, 'id_confirmeur', 'id_utilisateur'); }
}
