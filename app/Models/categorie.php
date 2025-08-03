<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class categorie extends Model
{
    use HasFactory;
    protected $fillable = ['nom'];

    public function Offre()
    {//modification de Article  offre
        return $this->hasMany(Offre::class, 'id_categorie');
    }
}
