<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('customer.profile', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $emailChanged = Str::lower(trim((string) $request->input('email'))) !== Str::lower($user->email);
        $needsCurrentPassword = filled($request->input('password')) || $emailChanged;

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:20', WhatsAppService::validationRule()],
            'current_password' => $needsCurrentPassword ? ['required', 'string', 'current_password'] : ['nullable', 'string'],
            'password' => 'nullable|string|min:8|max:72|confirmed',
        ], [
            'current_password.required' => 'Masukkan password saat ini untuk mengganti email atau password.',
            'current_password.current_password' => 'Password saat ini salah.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.max' => 'Password maksimal 72 karakter.',
        ]);

        $passwordChanged = ! empty($data['password']);
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->phone = WhatsAppService::normalize($data['phone']);
        if ($passwordChanged) {
            $user->password = $data['password'];
        }
        $user->save();

        if ($passwordChanged) {
            $request->session()->regenerate();
            if (config('session.driver') === 'database') {
                DB::table(config('session.table', 'sessions'))
                    ->where('user_id', $user->id)
                    ->where('id', '!=', $request->session()->getId())
                    ->delete();
            }
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
