<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; // Corregido

class Students extends Model
{
    use HasFactory; // Ahora apunta al trait correcto
    
    protected $table = "students";
    
    protected $fillable = [
        'name',
        'email',
        'phone',
        'language'
    ];
}
