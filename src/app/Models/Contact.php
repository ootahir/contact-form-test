<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'last_name',
        'first_name',
        'name',
        'gender',
        'email',
        'tel1',
        'tel2',
        'tel3',
        'tel',
        'address',
        'building',
        'category_id',
        'detail',
        'content'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
