<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AlumniProfile;
use Illuminate\Http\Request;

class AlumniController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'alumni')->with('alumniProfile');
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhereHas('alumniProfile', function($profile) use ($request) {
                      $profile->where('nama_lengkap', 'like', '%' . $request->search . '%')
                             ->orWhere('nim', 'like', '%' . $request->search . '%');
                  });
            });
        }
        
        // Verification status filter
        if ($request->has('status') && $request->status) {
            $query->where('verification_status', $request->status);
        }
        
        // Jurusan filter
        if ($request->has('jurusan') && $request->jurusan) {
            $query->whereHas('alumniProfile', function($profile) use ($request) {
                $profile->where('jurusan', $request->jurusan);
            });
        }
        
        $alumni = $query->latest()->paginate(10);
        
        // Get unique jurusan for filter
        $jurusan_list = AlumniProfile::distinct()->pluck('jurusan')->filter()->sort();
        
        return view('admin.alumni.index', compact('alumni', 'jurusan_list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jurusans = \App\Models\Jurusan::active()->orderBy('nama_jurusan')->get();
        
        return view('admin.alumni.create', compact('jurusans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'verification_status' => 'required|in:pending,verified,rejected',
            'rejection_reason' => 'required_if:verification_status,rejected|nullable|string',
            'nama_lengkap' => 'required|string|max:255',
            'nim' => 'required|string|max:20|unique:alumni_profiles,nim',
            'jurusan' => 'required|string|max:100',
            'tahun_masuk' => 'required|integer|min:2000|max:' . date('Y'),
            'tahun_lulus' => 'required|integer|min:2000|max:' . (date('Y') + 10),
            'pekerjaan' => 'nullable|string|max:100',
            'perusahaan' => 'nullable|string|max:100',
            'gaji' => 'nullable|numeric|min:0',
            'status_alumni' => 'required|in:bekerja,kuliah,wirausaha,mencari_kerja',
            'no_telepon' => 'nullable|string|max:20',
            'email_alumni' => 'nullable|email|max:255',
            'alamat' => 'nullable|string',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
        ]);

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'alumni',
            'verification_status' => $request->verification_status,
            'rejection_reason' => $request->verification_status === 'rejected' ? $request->rejection_reason : null,
            'verified_at' => $request->verification_status === 'verified' ? now() : null,
            'verified_by' => $request->verification_status === 'verified' ? auth()->id() : null,
        ]);

        // Create alumni profile
        AlumniProfile::create([
            'user_id' => $user->id,
            'nama_lengkap' => $request->nama_lengkap,
            'nim' => $request->nim,
            'jurusan' => $request->jurusan,
            'tahun_masuk' => $request->tahun_masuk,
            'tahun_lulus' => $request->tahun_lulus,
            'pekerjaan' => $request->pekerjaan,
            'perusahaan' => $request->perusahaan,
            'gaji' => $request->gaji,
            'status_alumni' => $request->status_alumni,
            'no_telepon' => $request->no_telepon,
            'email_alumni' => $request->email_alumni,
            'alamat' => $request->alamat,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'status_verifikasi' => 'verified', // Auto verify when created by admin
        ]);

        return redirect()->route('admin.alumni.index')
                        ->with('success', 'Alumni berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $alumni = User::where('role', 'alumni')
                     ->with('alumniProfile')
                     ->findOrFail($id);
        
        return view('admin.alumni.show', compact('alumni'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $alumni = User::where('role', 'alumni')
                     ->with('alumniProfile')
                     ->findOrFail($id);
        
        $jurusans = \App\Models\Jurusan::active()->orderBy('nama_jurusan')->get();
        
        return view('admin.alumni.edit', compact('alumni', 'jurusans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::where('role', 'alumni')->findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:6',
            'nama_lengkap' => 'required|string|max:255',
            'nim' => 'required|string|max:20|unique:alumni_profiles,nim,' . ($user->alumniProfile->id ?? 0),
            'jurusan' => 'required|string|max:100',
            'tahun_masuk' => 'required|integer|min:2000|max:' . date('Y'),
            'tahun_lulus' => 'required|integer|min:2000|max:' . (date('Y') + 10),
            'pekerjaan' => 'nullable|string|max:100',
            'perusahaan' => 'nullable|string|max:100',
            'gaji' => 'nullable|numeric|min:0',
            'status_alumni' => 'required|in:bekerja,kuliah,wirausaha,mencari_kerja',
            'no_telepon' => 'nullable|string|max:20',
            'email_alumni' => 'nullable|email|max:255',
            'alamat' => 'nullable|string',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'verification_status' => 'required|in:pending,verified,rejected',
            'rejection_reason' => 'required_if:verification_status,rejected|nullable|string',
        ]);

        // Update user
        $userData = [
            'name' => $request->name,
            'email' => $request->email,
        ];
        
        if ($request->password) {
            $userData['password'] = bcrypt($request->password);
        }
        
        // Handle verification status changes
        $currentStatus = $user->verification_status;
        $newStatus = $request->verification_status;
        
        if ($currentStatus !== $newStatus) {
            $userData['verification_status'] = $newStatus;
            
            if ($newStatus === 'verified') {
                $userData['verified_at'] = now();
                $userData['verified_by'] = auth()->id();
                $userData['rejection_reason'] = null;
            } elseif ($newStatus === 'rejected') {
                $userData['rejection_reason'] = $request->rejection_reason;
                $userData['verified_at'] = null;
                $userData['verified_by'] = auth()->id();
            } else { // pending
                $userData['verified_at'] = null;
                $userData['verified_by'] = null;
                $userData['rejection_reason'] = null;
            }
        } elseif ($newStatus === 'rejected' && $request->rejection_reason !== $user->rejection_reason) {
            // Update rejection reason if status is still rejected but reason changed
            $userData['rejection_reason'] = $request->rejection_reason;
        }
        
        $user->update($userData);

        // Update or create alumni profile
        $profileData = [
            'nama_lengkap' => $request->nama_lengkap,
            'nim' => $request->nim,
            'jurusan' => $request->jurusan,
            'tahun_masuk' => $request->tahun_masuk,
            'tahun_lulus' => $request->tahun_lulus,
            'pekerjaan' => $request->pekerjaan,
            'perusahaan' => $request->perusahaan,
            'gaji' => $request->gaji,
            'status_alumni' => $request->status_alumni,
            'no_telepon' => $request->no_telepon,
            'email_alumni' => $request->email_alumni,
            'alamat' => $request->alamat,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'status_verifikasi' => $request->status_verifikasi,
        ];
        
        if ($user->alumniProfile) {
            $user->alumniProfile->update($profileData);
        } else {
            $profileData['user_id'] = $user->id;
            AlumniProfile::create($profileData);
        }

        return redirect()->route('admin.alumni.index')
                        ->with('success', 'Data alumni berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::where('role', 'alumni')->findOrFail($id);
        
        // Delete alumni profile first
        if ($user->alumniProfile) {
            $user->alumniProfile->delete();
        }
        
        // Delete user
        $user->delete();
        
        return redirect()->route('admin.alumni.index')
                        ->with('success', 'Alumni berhasil dihapus.');
    }
    
    /**
     * Quick verification status update
     */
    public function quickVerification(Request $request, string $id)
    {
        $user = User::where('role', 'alumni')->findOrFail($id);
        
        $request->validate([
            'verification_status' => 'required|in:pending,verified,rejected',
        ]);
        
        $status = $request->verification_status;
        $adminId = auth()->id();
        
        // Update verification status
        $updateData = ['verification_status' => $status];
        
        if ($status === 'verified') {
            $updateData['verified_at'] = now();
            $updateData['verified_by'] = $adminId;
            $updateData['rejection_reason'] = null;
        } elseif ($status === 'pending') {
            $updateData['verified_at'] = null;
            $updateData['verified_by'] = null;
            $updateData['rejection_reason'] = null;
        }
        
        $user->update($updateData);
        
        $message = match($status) {
            'verified' => 'Alumni berhasil diverifikasi.',
            'pending' => 'Status alumni diubah ke pending.',
            default => 'Status verifikasi berhasil diperbarui.'
        };
        
        return redirect()->route('admin.alumni.index')
                        ->with('success', $message);
    }
}
