@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection

@section('content')
<div class="register">
  <a class="register__login-link" href="{{ route('login') }}">login</a>

  <div class="register__content">
    <h2 class="register__heading">Register</h2>

    <form class="register-form" method="POST" action="{{ route('register') }}">
      @csrf

      <div class="register-form__group">
        <label class="register-form__label" for="name">お名前</label>
        <input
          class="register-form__input"
          type="text"
          id="name"
          name="name"
          value="{{ old('name') }}"
          placeholder="例: 山田 太郎"
        >
        <div class="register-form__error">
          @error('name')
            {{ $message }}
          @enderror
        </div>
      </div>

      <div class="register-form__group">
        <label class="register-form__label" for="email">メールアドレス</label>
        <input
          class="register-form__input"
          type="email"
          id="email"
          name="email"
          value="{{ old('email') }}"
          placeholder="例: test@example.com"
        >
        <div class="register-form__error">
          @error('email')
            {{ $message }}
          @enderror
        </div>
      </div>

      <div class="register-form__group">
        <label class="register-form__label" for="password">パスワード</label>
        <input
          class="register-form__input"
          type="password"
          id="password"
          name="password"
          placeholder="例: coachtech1106"
        >
        <div class="register-form__error">
          @error('password')
            {{ $message }}
          @enderror
        </div>
      </div>

      <div class="register-form__button-wrap">
        <button class="register-form__button" type="submit">登録</button>
      </div>
    </form>
  </div>
</div>
@endsection
