<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    public function getBookImageUrlAttribute(): ?string
    {
        return $this->imageUrl('book', $this->book_img);
    }

    public function getAuthorImageUrlAttribute(): ?string
    {
        return $this->imageUrl('auther', $this->auther_img);
    }

    private function imageUrl(string $directory, ?string $filename): ?string
    {
        if (! $filename || ! is_file(public_path($directory.'/'.$filename))) {
            return null;
        }

        return asset($directory.'/'.$filename);
    }

    public function borrows(): HasMany
    {
        return $this->hasMany(Borrow::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
