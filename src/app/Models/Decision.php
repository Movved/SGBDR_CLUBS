<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Decision extends Model
{
    protected $table = 'decisions';
    protected $primaryKey = 'id_decision';
    public $timestamps = false;
    protected $guarded = [];

    public function activite() { return $this->belongsTo(Activite::class, 'id_activite', 'id_activite'); }
    public function personnel() { return $this->belongsTo(Personnel::class, 'id_personnel', 'id_utilisateur'); }
}
