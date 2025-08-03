<?php

namespace App\Models;

use App\Models\categorieTheses;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class these extends Model
{
    protected $fillable = ['titre', 'description', 'categorieth_id','delais_date'];
    use HasFactory;

    public function categorieTheses()
    {
        return $this->belongsTo(categorieTheses::class);
    }
}
