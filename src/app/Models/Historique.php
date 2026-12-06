<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historique extends Model
{
    protected $table = 'historiques';
    protected $primaryKey = 'id_historique';
    public $timestamps = false;
    protected $guarded = [];

    public function activite() { return $this->belongsTo(Activite::class, 'id_activite', 'id_activite'); }
    public function utilisateur() { return $this->belongsTo(User::class, 'id_utilisateur', 'id_utilisateur'); }
}
