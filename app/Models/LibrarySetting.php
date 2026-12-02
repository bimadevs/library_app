<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class LibrarySetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_name',
        'school_address',
        'school_logo',
    ];

    public function getDisplayNameAttribute(): string
    {
        return $this->school_name && $this->school_name !== 'Perpustakaan Sekolah'
            ? $this->school_name
            : 'SMK Mudita Singkawang';
    }

    public function getLogoUrlAttribute(): ?string
    {
        if ($this->school_logo && Storage::disk('public')->exists($this->school_logo)) {
            return Storage::url($this->school_logo);
        }

        return null;
    }
}
