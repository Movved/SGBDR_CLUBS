<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications';
    protected $primaryKey = 'id_notification';
    public $timestamps = false;
    protected $guarded = [];

    public function destinataire() { return $this->belongsTo(User::class, 'id_destinataire', 'id_utilisateur'); }
    public function activite() { return $this->belongsTo(Activite::class, 'id_activite', 'id_activite'); }
}
