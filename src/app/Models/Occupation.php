<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Association OCCUPER. Clé composite (id_etudiant, id_mandat, id_fonction, date_debut) :
 * Eloquent ne gère pas les clés composites, on l'utilise donc pour lire (relations) et on
 * écrit avec DB::table('occupations') ou Occupation::insert([...]).
 */
class Occupation extends Model
{
    protected $table = 'occupations';
    public $incrementing = false;
    public $timestamps = false;
    protected $primaryKey = null;
    protected $guarded = [];

    public function etudiant() { return $this->belongsTo(Etudiant::class, 'id_etudiant', 'id_utilisateur'); }
    public function mandat() { return $this->belongsTo(Mandat::class, 'id_mandat', 'id_mandat'); }
    public function fonction() { return $this->belongsTo(Fonction::class, 'id_fonction', 'id_fonction'); }
}
