<?php
// Simple test script to add data and test real-time updates
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Galeri;
use App\Models\ForumTopic;

echo "Adding test data to see real-time updates...\n";

// Add a new gallery item
$galeri = new Galeri();
$galeri->judul = 'Test Gallery Item ' . date('H:i:s');
$galeri->deskripsi = 'Test description for real-time update';
$galeri->gambar = 'test.jpg';
$galeri->save();

echo "Added gallery item. New galeri count: " . Galeri::count() . "\n";

// Add a new forum topic
$forum = new ForumTopic();
$forum->judul = 'Test Forum Topic ' . date('H:i:s');
$forum->deskripsi = 'Test forum topic for real-time update';
$forum->status = 'aktif';
$forum->user_id = 1; // Assuming user ID 1 exists
$forum->save();

echo "Added forum topic. New forum count: " . ForumTopic::where('status', 'aktif')->count() . "\n";

echo "Test data added! Check the homepage for real-time updates.\n";
