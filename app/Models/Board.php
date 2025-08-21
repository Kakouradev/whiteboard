<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Board extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'owner_id', 'uuid'];

    protected static function booted() {
        static::creating(function ($board) {
            $board->uuid = Str::uuid();
        });
    }

    public function owner() {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function drawings() {
        return $this->hasMany(Drawing::class);
    }
}
