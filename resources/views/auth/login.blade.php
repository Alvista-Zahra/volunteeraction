@extends('layouts.blank')

@section('title', 'Masuk')

@section('additional-css')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #6BA3E5 0%, #A8D0F0 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 25px 45px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        width: 100%;
        max-width: 400px;
        animation: slideUp 0.6s ease-out;
    }
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .form-container {
        padding: 40px 30px;
    }
    .form-header {
        text-align: center;
        margin-bottom: 30px;
    }
    .form-header h2 {
        color: #333;
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 10px;
    }
    .form-header p {
        color: #666;
        font-size: 14px;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #333;
        font-weight: 500;
        font-size: 14px;
    }
    .form-group input {
        width: 100%;
        padding: 15px;
        border: 2px solid #e1e5e9;
        border-radius: 12px;
        font-size: 16px;
        background: #f8f9fa;
        transition: all 0.3s ease;
        outline: none;
    }
    .form-group input:focus {
        border-color: #A8D0F0;
        background: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    .form-group input::placeholder {
        color: #999;
    }
    .btn {
        width: 100%;
        padding: 15px;
        background: linear-gradient(135deg, #A8D0F0 0%, #6BA3E5 100%);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 10px;
    }
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
    }
    .btn:active {
        transform: translateY(0);
    }
    .toggle-form {
        text-align: center;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #e1e5e9;
    }
    .toggle-form p {
        color: #666;
        font-size: 14px;
        margin-bottom: 10px;
    }
    .toggle-link {
        color: #6BA3E5;
        text-decoration: none;
        font-weight: 600;
        cursor: pointer;
        transition: color 0.3s ease;
    }
    .toggle-link:hover {
        color: #4A7AA7;
        text-decoration: underline;
    }
    .notice {
        font-size: 14px;
        margin-bottom: 20px;
    }
    .notice-success { color: #2F855A; }
    .notice-error { color: #C53030; }
    .remember {
        display: flex;
        gap: 8px;
        align-items: center;
        font-size: 14px;
        color: #555;
        margin-bottom: 10px;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="form-container">
        <div class="form-header">
            <h2>Masuk</h2>
            <p>Silakan masuk ke akun Anda</p>
        </div>
        @if(session('success'))
            <div class="notice notice-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="notice notice-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <label class="remember"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
            <button type="submit" class="btn">Masuk</button>
        </form>
        <div class="toggle-form">
            <p>Belum punya akun? <a class="toggle-link" href="{{ route('register') }}">Daftar</a></p>
            <a class="toggle-link" href="{{ route('home') }}">Kembali ke beranda</a>
        </div>
    </div>
</div>
@endsection