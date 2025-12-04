<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pessoa extends Model
{
    use HasFactory;

    public $timestamp = false;
    
    protected $fillable = [
    'nome',
    'data_nascimento',
   ];
}
