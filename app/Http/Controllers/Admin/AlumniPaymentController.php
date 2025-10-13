<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlumniPayment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Barryvdh\DomPDF\Facade\Pdf;

class AlumniPaymentController extends Controller
{
    /**
     * Search alumni for AJAX requests
     */
    public function searchAlumni(Request $request)
    {
        $search = $request->get('q', '');
        
        // Cache search results for 5 minutes
        $cacheKey = 'alumni_search_' . md5($search);
        
        $alumni = Cache::remember($cacheKey, 300, function () use ($search) {
            return User::where('role', 'alumni')
                ->where(function($query) use ($search) {
                    $query->where('name', 'LIKE', "%{$search}%")
                          ->orWhere('email', 'LIKE', "%{$search}%")
                          ->orWhere('nim', 'LIKE', "%{$search}%");
                })
                ->select('id', 'name', 'email', 'nim')
                ->limit(10)
                ->get();
        });
            
        return response()->json([
            'results' => $alumni->map(function($alum) {
                return [
                    'id' => $alum->id,
                    'text' => $alum->name . ' - ' . $alum->email . ($alum->nim ? ' (' . $alum->nim . ')' : '')
                ];
            })
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Use cache for frequently accessed data
        $cacheKey = 'alumni_payments_index_' . md5(serialize($request->all()));
        
        $payments = Cache::remember($cacheKey, 120, function () use ($request) {
            $query = AlumniPayment::with([
                'alumni:id,name,email',
                'alumni.alumniProfile:id,user_id,nama_lengkap,jurusan',
                'processedBy:id,name'
            ]);

            // Filter berdasarkan status
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            // Filter berdasarkan tipe pembayaran
            if ($request->filled('payment_type')) {
                $query->where('payment_type', 'like', '%' . $request->payment_type . '%');
            }

            // Filter berdasarkan alumni
            if ($request->filled('alumni_id')) {
                $query->where('alumni_id', $request->alumni_id);
            }

            // Filter berdasarkan tanggal
            if ($request->filled('date_from')) {
                $query->whereDate('payment_date', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $query->whereDate('payment_date', '<=', $request->date_to);
            }

            return $query->orderBy('created_at', 'desc')->paginate(15);
        });

        return view('admin.alumni-payments.index', compact('payments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $paymentTypes = [
            'Iuran Bulanan',
            'Iuran Tahunan',
            'Donasi',
            'Event/Kegiatan',
            'Sumbangan',
            'Lainnya'
        ];

        return view('admin.alumni-payments.create', compact('paymentTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'alumni_id' => 'required|exists:users,id',
            'payment_type' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:Pending,Paid,Cancelled',
            'payment_method' => 'required|in:Cash,Transfer,E-Wallet,Credit Card',
            'reference_number' => 'nullable|string|max:255',
            'payment_date' => 'nullable|date',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $data = $request->all();
        
        // Set processed_by dan processed_at jika status adalah Paid
        if ($request->status === 'Paid') {
            $data['processed_by'] = Auth::id();
            $data['processed_at'] = now();
            $data['payment_date'] = $data['payment_date'] ?? now()->toDateString();
        }

        AlumniPayment::create($data);

        return redirect()->route('admin.alumni-payments.index')
            ->with('success', 'Pembayaran alumni berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(AlumniPayment $alumniPayment)
    {
        $alumniPayment->load(['alumni.alumniProfile', 'processedBy']);
        return view('admin.alumni-payments.show', compact('alumniPayment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AlumniPayment $alumniPayment)
    {
        $paymentTypes = [
            'Iuran Bulanan',
            'Iuran Tahunan',
            'Donasi',
            'Event/Kegiatan',
            'Sumbangan',
            'Lainnya'
        ];

        return view('admin.alumni-payments.edit', compact('alumniPayment', 'paymentTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AlumniPayment $alumniPayment)
    {
        $request->validate([
            'alumni_id' => 'required|exists:users,id',
            'payment_type' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:Pending,Paid,Cancelled',
            'payment_method' => 'required|in:Cash,Transfer,E-Wallet,Credit Card',
            'reference_number' => 'nullable|string|max:255',
            'payment_date' => 'nullable|date',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $data = $request->all();
        
        // Set processed_by dan processed_at jika status berubah menjadi Paid
        if ($request->status === 'Paid' && $alumniPayment->status !== 'Paid') {
            $data['processed_by'] = Auth::id();
            $data['processed_at'] = now();
            $data['payment_date'] = $data['payment_date'] ?? now()->toDateString();
        }

        $alumniPayment->update($data);

        return redirect()->route('admin.alumni-payments.index')
            ->with('success', 'Pembayaran alumni berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AlumniPayment $alumniPayment)
    {
        $alumniPayment->delete();

        return redirect()->route('admin.alumni-payments.index')
            ->with('success', 'Pembayaran alumni berhasil dihapus.');
    }

    /**
     * Generate PDF receipt for individual payment
     */
    public function generatePDF(AlumniPayment $alumniPayment)
    {
        $alumniPayment->load(['alumni.alumniProfile', 'processedBy']);
        
        // Generate receipt number if not exists
        if (!$alumniPayment->receipt_number) {
            $receiptNumber = AlumniPayment::generateReceiptNumber();
            $alumniPayment->update(['receipt_number' => $receiptNumber]);
        }

        $pdf = PDF::loadView('admin.alumni-payments.pdf-receipt', compact('alumniPayment'));
        
        $filename = 'kwitansi-alumni-' . $alumniPayment->id . '-' . now()->format('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }

    /**
     * Dashboard pembayaran alumni
     */
    public function dashboard()
    {
        // Cache dashboard statistics for 5 minutes
        $stats = Cache::remember('alumni_payments.dashboard.stats', 300, function () {
            return [
                'totalPayments' => AlumniPayment::count(),
                'totalPaid' => AlumniPayment::paid()->count(),
                'totalPending' => AlumniPayment::pending()->count(),
                'totalAmount' => AlumniPayment::paid()->sum('amount'),
                'totalOverdue' => AlumniPayment::where('due_date', '<', now())
                    ->where('status', '!=', 'Paid')->count(),
            ];
        });

        // Cache recent payments for 2 minutes
        $recentPayments = Cache::remember('alumni_payments.dashboard.recent', 120, function () {
            return AlumniPayment::with(['alumni.alumniProfile'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
        });

        // Cache monthly statistics for 10 minutes
        $monthlyStats = Cache::remember('alumni_payments.dashboard.monthly_' . now()->year, 600, function () {
            return AlumniPayment::paid()
                ->selectRaw('MONTH(payment_date) as month, COUNT(*) as count, SUM(amount) as total')
                ->whereYear('payment_date', now()->year)
                ->groupBy('month')
                ->orderBy('month')
                ->get();
        });

        return view('admin.alumni-payments.dashboard', array_merge($stats, [
            'recentPayments' => $recentPayments,
            'monthlyStats' => $monthlyStats
        ]));
    }
}
