<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Berita extends Model
{
    protected $fillable = ['judul', 'isi', 'gambar', 'slug'];
    
    // Casting untuk tanggal
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($berita) {
            $berita->slug = Str::slug($berita->judul);
        });
        
        static::updating(function ($berita) {
            $berita->slug = Str::slug($berita->judul);
        });
    }
    
    // Accessor untuk excerpt (ringkasan)
    public function getExcerptAttribute()
    {
        return Str::limit(strip_tags($this->isi), 150);
    }
    
    // Accessor untuk tanggal format Indonesia
    public function getTanggalAttribute()
    {
        return $this->created_at->translatedFormat('d F Y');
    }
    
    // Accessor untuk waktu baca
    public function getWaktuBacaAttribute()
    {
        $wordCount = str_word_count(strip_tags($this->isi));
        $minutes = ceil($wordCount / 200); // 200 kata per menit
        return max(1, $minutes) . ' menit';
    }
    
    // Scope untuk berita terbaru
    public function scopeLatestNews($query, $limit = 3)
    {
        return $query->latest()->limit($limit);
    }
    
    // Scope untuk pencarian
    public function scopeSearch($query, $keyword)
    {
        return $query->where('judul', 'like', "%{$keyword}%")
                     ->orWhere('isi', 'like', "%{$keyword}%");
    }
}