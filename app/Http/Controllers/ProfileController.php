<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // Pastikan Model User ada

class ProfileController extends Controller
{
    public function index()
    {
        // Ambil user yang sedang login
        $user = Auth::user();

        // JIKA BELUM LOGIN (Hanya untuk testing tampilan), kita pakai data palsu
        if (!$user) {
            $user = (object) [
                'id' => 1,
                'name' => 'pras',
                'email' => 'pras@student.smansa.ac.id',
                'phone' => '08123456789',
                'kelas' => 'XII IPS 1' // Contoh tambahan field
            ];
        }

        return view('kantin.profile', compact('user'));
    }

    public function update(Request $request)
    {
        // Logika Update Data (CRUD: Update)
        $user = User::find(Auth::id());
        
        if ($user) {
            $user->name = $request->name;
            $user->email = $request->email;
            // $user->phone = $request->phone; // Jika ada kolom phone di DB
            $user->save();
            return back()->with('success', 'Profil berhasil diperbarui!');
        }

        return back()->with('error', 'Gagal update (Mode Demo)');
    }

    public function destroy()
    {
        // Logika Hapus Akun (CRUD: Delete)
        $user = User::find(Auth::id());

        if ($user) {
            $user->delete();
            Auth::logout();
            return redirect()->route('login')->with('success', 'Akun berhasil dihapus.');
        }

        return back()->with('error', 'Gagal hapus (Mode Demo)');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}