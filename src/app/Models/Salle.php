<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salle extends Model
{
    protected $table = 'salles';
    protected $primaryKey = 'id_salle';
    public $timestamps = false;
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'capacite' => 'integer',
            'actif' => 'boolean',
        ];
    }

    public function reservations() { return $this->hasMany(Reservation::class, 'id_salle', 'id_salle'); }
}
