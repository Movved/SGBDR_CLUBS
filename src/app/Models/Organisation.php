<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organisation extends Model
{
    protected $table = 'organisations';
    protected $primaryKey = 'id_organisation';
    public $timestamps = false;
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'date_creation' => 'date',
            'actif' => 'boolean',
        ];
    }

    public function parrain() { return $this->belongsTo(Personnel::class, 'id_parrain', 'id_utilisateur'); }
    public function mandats() { return $this->hasMany(Mandat::class, 'id_organisation', 'id_organisation'); }
}
