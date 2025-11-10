<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules;

class RegisterController extends Controller
{
    /**
     * Menampilkan form registrasi
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Memproses registrasi user baru
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', 'in:bendahara,pegawai,sekretariat'],
            'nip' => ['nullable', 'string', 'max:20'],
            'jabatan' => ['required', 'string', 'max:100'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'nip' => $request->nip,
            'jabatan' => $request->jabatan,
        ]);

        // Auto login setelah registrasi (opsional)
        auth()->login($user);

        return redirect()->route($this->getRedirectRoute($user->role))
            ->with('success', 'Registrasi berhasil! Selamat datang di sistem.');
    }

    /**
     * Mendapatkan route redirect berdasarkan role
     */
    protected function getRedirectRoute($role)
    {
        return match($role) {
            'bendahara' => 'bendahara.dashboard',
            'pegawai' => 'pegawai.dashboard', 
            'sekretariat' => 'sekretariat.dashboard',
            default => 'login'
        };
    }
}