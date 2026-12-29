@extends('layouts.app')

@section('title', 'Profil')
@section('heading', 'Profil')
@section('subheading', 'Data ini terisi otomatis saat kamu booking.')

@section('content')
<form method="POST" action="{{ route('customer.profile.update') }}" class="card grid max-w-2xl gap-4" novalidate>
    @csrf @method('PUT')
    @foreach ([['name', 'Nama', 'text', 'name', $user->name, 100], ['email', 'Email', 'email', 'email', $user->email, 150], ['phone', 'Nomor WhatsApp', 'tel', 'tel', $user->phone, 20]] as [$name, $label, $type, $auto, $value, $max])
        <div class="field">
            <label class="label" for="{{ $name }}">{{ $label }}</label>
            <input class="input" id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" maxlength="{{ $max }}" autocomplete="{{ $auto }}" value="{{ old($name, $value) }}" required @if ($name === 'phone') pattern="[0-9+\-\s\(\)]{9,20}" title="Nomor WhatsApp valid, contoh: 081234567890" @endif @error($name) aria-invalid="true" @enderror>
            @error($name)<span class="error">{{ $message }}</span>@enderror
        </div>
    @endforeach
    <div class="field">
        <label class="label" for="current_password">Password saat ini</label>
        <input class="input" id="current_password" name="current_password" type="password" maxlength="255" autocomplete="current-password" @error('current_password') aria-invalid="true" @enderror>
        @error('current_password')<span class="error">{{ $message }}</span>@else<span class="help">Wajib diisi jika kamu mengganti email atau password baru.</span>@enderror
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div class="field">
            <label class="label" for="password">Password baru</label>
            <input class="input" id="password" name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password" @error('password') aria-invalid="true" @enderror>
            @error('password')<span class="error">{{ $message }}</span>@else<span class="help">Minimal 8 karakter. Kosongkan kalau tidak diganti.</span>@enderror
        </div>
        <div class="field">
            <label class="label" for="password_confirmation">Ulangi password baru</label>
            <input class="input" id="password_confirmation" name="password_confirmation" type="password" minlength="8" maxlength="72" autocomplete="new-password">
        </div>
    </div>
    <p><button class="btn" type="submit">Simpan profil</button></p>
</form>
@endsection
