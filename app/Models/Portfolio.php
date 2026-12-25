<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'client_name',
        'image',
        'description',
        'project_date',
        'status',
        'project_url',  // Tantangan Mandiri
        'is_featured',  // Tantangan Mandiri
    ];

    protected $casts = [
        'project_date' => 'date',
        'is_featured'  => 'boolean', // Tantangan Mandiri
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}