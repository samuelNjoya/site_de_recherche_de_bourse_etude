<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offre extends Model
{
    use HasFactory;
    protected $fillable = ['titre', 'description', 'categorie_id', 'image','delais_date'];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }
}
