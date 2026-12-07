<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ProductContent extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'platform',
        'content_type',
        'hook',
        'title',
        'caption',
        'hashtags',
        'video_script',
        'call_to_action',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'hashtags' => 'array',
        ];
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
