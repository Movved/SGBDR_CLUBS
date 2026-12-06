<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'id_role';
    public $timestamps = false;
    protected $guarded = [];

    public function utilisateurs() { return $this->hasMany(User::class, 'id_role', 'id_role'); }
}
