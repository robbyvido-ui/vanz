@extends('layouts.auth')

@section('content')
<div class="auth-header">
    <h1>Login</h1>
    <p>Masuk ke Sistem Sekolah</p>
</div>

@if($errors->any())
    <div class="error-message">
        @if($errors->has('role'))
            {{ $errors->first('role') }}
        @elseif($errors->has('username'))
            {{ $errors->first('username') }}
        @elseif($errors->has('password'))
            {{ $errors->first('password') }}
        @else
            Login gagal. Periksa kembali username/email dan password Anda.
        @endif
    </div>
@endif

<form method="POST" action="{{ route('login.handle') }}">
    @csrf

    <div class="form-group">
        <label for="role">Role</label>
        <select id="role" name="role" class="form-control" required>
            <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>Siswa</option>
            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
        </select>
        @error('role')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="username">Username atau Email</label>
        <input 
            type="text" 
            id="username" 
            name="username" 
            value="{{ old('username') }}" 
            placeholder="Masukkan username atau email"
            required
        >
        @error('username')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <input 
            type="password" 
            id="password" 
            name="password" 
            placeholder="••••••••"
            required
        >
        @error('password')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn">Masuk</button>
</form>

<div class="auth-footer">
    <p>Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
</div>
@endsection

