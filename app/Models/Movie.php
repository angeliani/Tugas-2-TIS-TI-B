<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

// Angeliani Junitaviana Herman
// 245150700111021

class Movie extends Model
{
    protected $fillable = [
        'title', 
        'director', 
        'year', 
        'description'
    ];
}