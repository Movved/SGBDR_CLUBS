<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Personnel extends Model
{
    protected $table = 'personnels';
    protected $primaryKey = 'id_utilisateur';
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    public function utilisateur() { return $this->belongsTo(User::class, 'id_utilisateur', 'id_utilisateur'); }
    public function organisationParrainee() { return $this->hasOne(Organisation::class, 'id_parrain', 'id_utilisateur'); }
}
