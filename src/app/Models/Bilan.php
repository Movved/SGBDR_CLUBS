<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bilan extends Model
{
    protected $table = 'bilans';
    protected $primaryKey = 'id_bilan';
    public $timestamps = false;
    protected $guarded = [];

    public function activite() { return $this->belongsTo(Activite::class, 'id_activite', 'id_activite'); }
}
