<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'program_id',
        'reviewer_id',
        'stage',
        'decision',
        'note',
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}