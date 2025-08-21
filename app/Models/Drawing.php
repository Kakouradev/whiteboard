<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Drawing extends Model
{
    use HasFactory;

    protected $fillable = ['board_id', 'data'];
    protected $casts = ['data' => 'array'];

    public function board() {
        return $this->belongsTo(Board::class);
    }
}
