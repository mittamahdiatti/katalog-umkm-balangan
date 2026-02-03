<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {

        $request->validate([
            'nama'       => 'required|string|max:255',
            'email'      => 'required|string|email|max:255|unique:users',
            'role'       => 'required',
            'password'   => 'required|string|min:8',
            'admin_code' => $request->role == 'pengelola' ? 'required' : 'nullable',
        ], [
            'password.min' => 'Password harus memiliki 8 karakter.',
            'password.required' => 'Password wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar.',
           
        ]);

        if (strtolower($request->role) === 'pengelola') {
            $kodeRahasia = 'BALANGAN2026';
            
            if ($request->admin_code !== $kodeRahasia) {
                return back()->withErrors(['admin_code' => 'kode verifikasi admin tidak valid!'])->withInput();
            }
        }

        
        User::create([
            'name'     => $request->nama, 
            'email'    => $request->email,
            'role'     => strtolower($request->role),
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil! Silakan masuk');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $userRole = strtolower(Auth::user()->role);

            if ($userRole === 'superadmin') {
                return redirect()->intended('/admin/list-admin');
            }

            if ($userRole === 'pengelola') {
                return redirect()->intended('/admin/dashboard');
            }

            return redirect()->intended('/user/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

   public function listAdmin()
{
    $users = User::where('role', 'pengelola')->get();
    return view('admin.list-admin', compact('users'));
}


    public function listUser()
{
    $users = User::where('role', 'pelanggan')->get();
    return view('admin.list-user', compact('users'));
}


    public function destroyAdmin($id)
    {
        $admin = User::findOrFail($id);
        $admin->delete();
        return back()->with('success', 'Admin berhasil dihapus.');
    }
    

   public function dashboard(Request $request)
{
    $query = Product::query();

    if ($request->has('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    $products = $query->get();
    $totalBarang = $products->count();

    return view('admin.dashboard', compact('products', 'totalBarang'));
}

public function profile()
{
    
    $user = auth()->user();
    return view('admin.profile', compact('user'));
}


}