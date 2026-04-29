@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/thanks.css') }}">
@endsection

@section('content')
  <div class="thanks">
    <p class="thanks__background" aria-hidden="true">Thank you</p>

    <div class="thanks__content">
      <h2 class="thanks__heading">お問い合わせありがとうございました</h2>
      <a class="thanks__button" href="/">HOME</a>
    </div>
  </div>
@endsection