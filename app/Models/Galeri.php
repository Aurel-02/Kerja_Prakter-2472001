<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Galeri extends Model
{
    use HasFactory;

    protected $table = 'galeri';

    protected $primaryKey = 'id_galeri';

    protected $fillable = [
        'id_profil',
        'judul',
        'kategori',
        'link_foto',
        'deskripsi',
    ];

    public function getFotoUrlAttribute(): string
    {
        $link = trim((string) ($this->link_foto ?? ''));
        if ($link === '') {
            return '';
        }

        if (preg_match('#drive\.google\.com/(?:file/(?:u/\d+/)?d/|open\?[^"\s]*id=|uc\?[^"\s]*id=|thumbnail\?[^"\s]*id=)([a-zA-Z0-9_-]+)#', $link, $matches)) {
            return 'https://lh3.googleusercontent.com/d/'.$matches[1].'=w1200';
        }

        if (str_starts_with($link, 'http://') || str_starts_with($link, 'https://')) {
            return $link;
        }

        if (str_starts_with($link, 'assets/')) {
            $link = 'adward/'.substr($link, 7);
        }

        return asset($link);
    }

    public function sekolah(): BelongsTo
    {
        return $this->belongsTo(Sekolah::class, 'id_profil', 'id_profil');
    }

    public function strukturSekolah(): HasMany
    {
        return $this->hasMany(StrukturSekolah::class, 'id_galeri', 'id_galeri');
    }
}
