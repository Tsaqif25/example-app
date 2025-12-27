<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class articlenews extends Model
{
     use HasFactory,SoftDeletes ;
     protected $fillable = [
    'name',
    'slug',
    'thumbnail',
    'content'  ,
    'category_id',
    'author_id',
    'is_featured',     

    ];

        public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
         $this->attributes['slug'] = Str::slug($value);
    }
   public function category(): BelongsTo
    {
        return $this->belongsTo(category::class,'category_id');
    }

      public function author(): BelongsTo
    {
        return $this->belongsTo(author::class,'author_id');
    }
    
}
