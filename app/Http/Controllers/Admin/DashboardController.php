<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_portfolios' => Portfolio::count(),
            'published_portfolios' => Portfolio::where('status', 'published')->count(),
            'total_services' => Service::count(),
            'total_categories' => Category::count(),
            'unread_inquiries' => Inquiry::where('is_read', false)->count(),
        ];

        $recentInquiries = Inquiry::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentInquiries'));
    }

    /**
     * Menampilkan halaman profil dan form ganti password admin
     */
    public function editProfile(): View
    {
        return view('admin.profile');
    }

    /**
     * Memproses penggantian password admin dengan verifikasi Hash::check()
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password baru minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

       $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password lama yang Anda masukkan salah.',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);
        return back()->with('success', 'Password Administrator berhasil diperbarui!');
    }
}