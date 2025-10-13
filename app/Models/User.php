<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'verification_status',
        'rejection_reason',
        'verified_at',
        'verified_by',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'verified_at' => 'datetime',
        ];
    }

    // Relationships
    public function alumniProfile()
    {
        return $this->hasOne(AlumniProfile::class);
    }

    public function berita()
    {
        return $this->hasMany(Berita::class, 'penulis_id');
    }

    public function lowonganKerja()
    {
        return $this->hasMany(LowonganKerja::class, 'created_by');
    }

    public function forumTopics()
    {
        return $this->hasMany(ForumTopic::class, 'created_by');
    }

    public function forumPosts()
    {
        return $this->hasMany(ForumPost::class);
    }

    public function galeri()
    {
        return $this->hasMany(Galeri::class, 'uploaded_by');
    }

    // Verification relationship
    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Helper methods
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isAlumni()
    {
        return $this->role === 'alumni';
    }

    // Verification status methods
    public function isVerified()
    {
        return $this->verification_status === 'verified';
    }

    public function isPending()
    {
        return $this->verification_status === 'pending';
    }

    public function isRejected()
    {
        return $this->verification_status === 'rejected';
    }

    public function canLogin()
    {
        return $this->isVerified() || $this->isAdmin();
    }

    public function markAsVerified($verifiedBy = null)
    {
        $this->update([
            'verification_status' => 'verified',
            'verified_at' => now(),
            'verified_by' => $verifiedBy,
            'rejection_reason' => null,
        ]);
    }

    public function markAsRejected($reason = null, $rejectedBy = null)
    {
        $this->update([
            'verification_status' => 'rejected',
            'rejection_reason' => $reason,
            'verified_at' => null,
            'verified_by' => $rejectedBy,
        ]);
    }

    public function markAsPending()
    {
        $this->update([
            'verification_status' => 'pending',
            'verified_at' => null,
            'verified_by' => null,
            'rejection_reason' => null,
        ]);
    }
}
