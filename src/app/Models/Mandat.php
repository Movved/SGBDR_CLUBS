<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mandat extends Model
{
    protected $table = 'mandats';
    protected $primaryKey = 'id_mandat';
    public $timestamps = false;
    protected $guarded = [];

    public function organisation() { return $this->belongsTo(Organisation::class, 'id_organisation', 'id_organisation'); }
    public function activites() { return $this->hasMany(Activite::class, 'id_mandat', 'id_mandat'); }
    public function occupations() { return $this->hasMany(Occupation::class, 'id_mandat', 'id_mandat'); }
}
