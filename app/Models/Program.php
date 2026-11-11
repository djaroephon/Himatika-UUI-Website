<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'division',
        'description',
        'target_date',
        'budget',
        'proposal_file',
        'status',
        'submitted_by',
    ];

    public function submitter()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function reviews()
    {
        return $this->hasMany(ProgramReview::class)->latest();
    }
}