<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fonction extends Model
{
    protected $table = 'fonctions';
    protected $primaryKey = 'id_fonction';
    public $timestamps = false;
    protected $guarded = [];
}
