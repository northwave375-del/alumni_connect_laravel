<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlumniProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'nim',
        'jurusan',
        'tahun_masuk',
        'tahun_lulus',
        'pekerjaan',
        'perusahaan',
        'gaji',
        'alamat',
        'no_telepon',
        'email_alumni',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'foto_profil',
        'bio',
        'linkedin',
        'instagram',
        'facebook',
        'status_alumni',
        'status_verifikasi',
    ];

    protected function casts(): array
    {
        return [
            'tahun_masuk' => 'integer',
            'tahun_lulus' => 'integer',
            'gaji' => 'decimal:2',
            'tanggal_lahir' => 'date',
        ];
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
