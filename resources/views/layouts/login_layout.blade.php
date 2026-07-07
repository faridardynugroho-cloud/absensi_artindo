@extends('layouts.app')

@push('styles')
<style>
    .login-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .login-card {
        width: 100%;
        max-width: 400px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 14px;
        padding: 40px 32px;
    }

    .login-logo {
        font-size: 30px;
        font-weight: bold;
        color: #2ea8ff;
        text-align: center;
        margin-bottom: 8px;
    }

    .login-subtitle {
        color: #9aa4bf;
        font-size: 14px;
        text-align: center;
        margin-bottom: 28px;
    }

    .login-input {
        background: #07132b;
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: white;
        padding: 14px;
    }

    .login-input:focus {
        background: #07132b;
        color: white;
        border-color: #3bbcff;
        box-shadow: none;
    }

    .login-input::placeholder {
        color: #7d8aa5;
    }

    .btn-login {
        background: #42c8ff;
        color: #07132b;
        border: none;
        font-weight: 600;
        padding: 12px;
        border-radius: 8px;
        width: 100%;
    }

    .btn-login:hover {
        background: #2fbfff;
        color: #07132b;
    }
</style>
@endpush

@section('content')
    <div class="login-wrapper">
        @yield('page')
    </div>
@endsection