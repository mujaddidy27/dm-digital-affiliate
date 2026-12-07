<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\ProductContent;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

protected $fillable = [
    'user_id',
    'name',
    'platform',
    'category',
    'price',
    'commission_rate',
    'affiliate_url',
    'image_url',
    'status',
    'notes',
    'ai_score',
    'ai_score_analysis',
];



public function contents(): HasMany
{
    return $this->hasMany(ProductContent::class);
}
}
