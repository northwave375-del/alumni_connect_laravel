<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterSetting extends Model
{
    protected $fillable = [
        'school_name',
        'description',
        'address',
        'phone',
        'email',
        'facebook_url',
        'instagram_url',
        'youtube_url',
        'twitter_url',
        'linkedin_url'
    ];

    public static function getSettings()
    {
        $settings = self::first();
        
        if (!$settings) {
            $settings = self::create([
                'school_name' => 'SMK Bina Sriwijaya',
                'description' => 'Sistem Informasi Alumni SMK Bina Sriwijaya - Menghubungkan alumni, membangun masa depan bersama.',
                'address' => 'Jl. Pendidikan No. 123, Palembang',
                'phone' => '(0711) 123-4567',
                'email' => 'info@smkbinasriwijaya.sch.id'
            ]);
        }
        
        return $settings;
    }
}
