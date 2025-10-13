<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\LowonganKerja;
use App\Models\ForumTopic;
use App\Models\ForumPost;
use App\Models\Galeri;
use App\Models\User;
use App\Models\AlumniProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get alumni profile or create if doesn't exist
        $profile = $user->alumniProfile;
        if (!$profile) {
            $profile = AlumniProfile::create([
                'user_id' => $user->id,
                'status_verifikasi' => 'pending'
            ]);
        }
        
        // Dashboard statistics
        $stats = [
            'total_alumni' => User::where('role', 'alumni')->count(),
            'lowongan_aktif' => LowonganKerja::where('status', 'active')->count(),
            'forum_topics' => ForumTopic::where('status', 'active')->count(),
            'galeri_count' => Galeri::count(),
        ];
        
        // Recent content
        $recent_berita = Berita::where('status', 'published')
            ->with('penulis')
            ->latest()
            ->take(3)
            ->get();

        $recent_lowongan = LowonganKerja::where('status', 'active')
            ->latest()
            ->take(5)
            ->get();

        $recent_forum_topics = ForumTopic::where('status', 'active')
            ->with('creator')
            ->latest()
            ->take(5)
            ->get();
            
        // Recent gallery items
        $recent_galeri = Galeri::latest()
            ->take(6)
            ->get();
            
        // Alumni network - recent alumni
        $recent_alumni = User::where('role', 'alumni')
            ->where('id', '!=', $user->id)
            ->with('alumniProfile')
            ->latest()
            ->take(5)
            ->get();

        return view('alumni.dashboard', compact(
            'user', 
            'profile',
            'stats',
            'recent_berita', 
            'recent_lowongan', 
            'recent_forum_topics',
            'recent_galeri',
            'recent_alumni'
        ));
    }
    
    public function profile()
    {
        $user = Auth::user();
        $profile = $user->alumniProfile ?? new AlumniProfile();
        
        return view('alumni.profile', compact('user', 'profile'));
    }
    
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'jurusan' => 'required|string|max:255',
            'tahun_lulus' => 'required|integer|min:1990|max:' . (date('Y') + 1),
            'alamat' => 'nullable|string',
            'pekerjaan_saat_ini' => 'nullable|string|max:255',
            'perusahaan' => 'nullable|string|max:255',
            'status_alumni' => 'required|in:bekerja,kuliah,wirausaha,mencari_kerja',
            'linkedin' => 'nullable|url',
            'instagram' => 'nullable|string|max:255',
        ]);
        
        // Update user data
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);
        
        // Update or create alumni profile
        $profileData = $request->only([
            'phone', 'jurusan', 'tahun_lulus', 'alamat', 
            'pekerjaan_saat_ini', 'perusahaan', 'status_alumni',
            'linkedin', 'instagram'
        ]);
        
        $user->alumniProfile()->updateOrCreate(
            ['user_id' => $user->id],
            $profileData
        );
        
        return redirect()->route('alumni.profile')
            ->with('success', 'Profil berhasil diperbarui');
    }
    
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);
        
        $user = Auth::user();
        
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai']);
        }
        
        $user->update([
            'password' => Hash::make($request->password)
        ]);
        
        return redirect()->route('alumni.profile')
            ->with('success', 'Password berhasil diubah');
    }
}
