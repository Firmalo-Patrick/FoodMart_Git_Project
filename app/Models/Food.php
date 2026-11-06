<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['food_name', 'description', 'status', 'user_id'])]
class Food extends Model
{
    use HasFactory;

    // Your migration uses the singular table name "food"
    protected $table = 'food';
}
