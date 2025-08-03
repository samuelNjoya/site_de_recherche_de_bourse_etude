<?php

namespace App\Models;

use App\Models\these;
// use App\Models\theses;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class categorieTheses extends Model
{
    use HasFactory;
    protected $fillable = ['nom'];

    public function theses()
    {//modification de Article  offre
        return $this->hasMany(these::class, 'id_categorieth');
    }
}
