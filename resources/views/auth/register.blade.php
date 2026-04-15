@extends('layouts.auth')

@section('content')
<div class="auth-header">
    <h1>Daftar</h1>
    <p>Buat akun baru</p>
</div>

@if($errors->any())
    <div class="error-message">
        @if($errors->has('name'))
            {{ $errors->first('name') }}
        @elseif($errors->has('email'))
            {{ $errors->first('email') }}
        @elseif($errors->has('password'))
            {{ $errors->first('password') }}
        @else
            Pendaftaran gagal. Periksa kembali data Anda.
        @endif
    </div>
@endif

<form method="POST" action="{{ route('register.handle') }}">
    @csrf
    
    <div class="form-group">
        <label for="name">Nama Lengkap</label>
        <input 
            type="text" 
            id="name" 
            name="name" 
            value="{{ old('name') }}" 
            placeholder="Nama Anda"
            required
        >
        @error('name')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input 
            type="email" 
            id="email" 
            name="email" 
            value="{{ old('email') }}" 
            placeholder="nama@example.com"
            required
        >
        @error('email')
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

    <div class="form-group">
        <label for="password_confirmation">Konfirmasi Password</label>
        <input 
            type="password" 
            id="password_confirmation" 
            name="password_confirmation" 
            placeholder="••••••••"
            required
        >
        @error('password_confirmation')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn">Daftar</button>
</form>

<div class="auth-footer">
    <p>Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
</div>
@endsection
