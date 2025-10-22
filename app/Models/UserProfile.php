<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class UserProfile extends Model
{
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'date_of_birth',
        'avatar_url',
        'bio',
        'religion',
        'phone',
        'address',
        'picture_url',
        'speed_limit',
    ];

    // 🟢 Tambahkan di sini (setelah $fillable, sebelum function)
    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    
    public function getFullNameAttribute()
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    
    public function getPictureUrlAttribute($value)
{
    // Jika belum ada gambar, pakai default
    if (!$value) {
        return asset('images/default-avatar.png');
    }

    // Kalau sudah ada gambar di folder public/profile_pictures
    return asset($value);
}

    
    public function getFormattedDateOfBirthAttribute()
    {
        if (!$this->date_of_birth) {
            return 'Tidak diketahui';
        }

        try {
            return $this->date_of_birth->format('d M Y');
        } catch (\Exception $e) {
            return 'Tidak diketahui';
        }
    }

    
    public function getReligionAttribute($value)
    {
        return $value ?: 'Tidak diisi';
    }

    
    public function getBioAttribute($value)
    {
        return $value ?: 'Belum ada deskripsi profil.';
    }

    public function getProfileSummary()
    {
        return [
            'full_name' => $this->full_name,
            'date_of_birth' => $this->formatted_date_of_birth, // ✅ gunakan accessor baru
            'picture_url' => $this->picture_url,
            'bio' => $this->bio,
            'religion' => $this->religion,
            'phone' => $this->phone,
            'address' => $this->address,
        ];
    }
}