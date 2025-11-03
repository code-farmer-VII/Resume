<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resume extends Model
{
    use HasFactory;

    protected $table = 'resumes';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'user_id',
        'title',
        'full_name',
        'email',
        'phone',
        'linkedin',
        'summary',
        'experience',
        'education',
        'skills',
        'projects',
        'certifications',
        'ai_enhanced',
    ];

    protected $casts = [
        'experience' => 'array',
        'education' => 'array',
        'skills' => 'array',
        'projects' => 'array',
        'certifications' => 'array',
        'ai_enhanced' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
