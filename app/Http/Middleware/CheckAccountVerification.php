<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAccountVerification
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        
        // Skip verification check for admin users
        if (!$user || $user->isAdmin()) {
            return $next($request);
        }
        
        // Check if alumni account is verified
        if ($user->isAlumni() && !$user->canLogin()) {
            Auth::logout();
            
            $message = match($user->verification_status) {
                'pending' => 'Akun Anda masih menunggu verifikasi dari admin. Silakan hubungi admin untuk informasi lebih lanjut.',
                'rejected' => 'Akun Anda telah ditolak oleh admin. Alasan: ' . ($user->rejection_reason ?? 'Tidak ada alasan yang diberikan.'),
                default => 'Akun Anda belum terverifikasi. Silakan hubungi admin.'
            };
            
            return redirect()->route('login')->withErrors([
                'verification' => $message
            ])->with('verification_status', $user->verification_status);
        }
        
        return $next($request);
    }
}
