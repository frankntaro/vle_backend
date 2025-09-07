<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    public $timestamps = false; // roles table usually doesn’t need created_at/updated_at

    protected $fillable = ['name'];

    // Relationships
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
