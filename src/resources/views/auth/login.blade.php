@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endsection

@section('content')
<div class="login">
    <a class="login__register-link" href="{{ route('register') }}">register</a>

    <div class="login__content">
        <h2 class="login__heading">Login</h2>

        <form class="login-form" method="POST" action="{{ route('login') }}">
            @csrf

            <div class="login-form__group">
                <label class="login-form__label" for="email">メールアドレス</label>
                <input
                    class="login-form__input"
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="例: test@example.com"
                >
                <div class="login-form__error">
                    @error('email')
                        {{ $message }}
                    @enderror
                </div>
            </div>

            <div class="login-form__group">
                <label class="login-form__label" for="password">パスワード</label>
                <input
                    class="login-form__input"
                    type="password"
                    id="password"
                    name="password"
                    placeholder="例: coachtech1106"
                >
                <div class="login-form__error">
                    @error('password')
                        {{ $message }}
                    @enderror
                </div>
            </div>

            <div class="login-form__button-wrap">
                <button class="login-form__button" type="submit">ログイン</button>
            </div>
        </form>
    </div>
</div>
@endsection