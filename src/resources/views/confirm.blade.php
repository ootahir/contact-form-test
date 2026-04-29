@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
@endsection

@section('content')
  <div class="confirm__content">
    <div class="confirm__heading">
      <h2>Confirm</h2>
    </div>

    <form class="form" action="/contacts" method="post">
      @csrf
      <div class="confirm-table">
        <table class="confirm-table__inner">
          <tbody>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">お名前</th>
              <td class="confirm-table__text">
                <p class="confirm-table__value">{{ $contact['name'] }}</p>
                <input type="hidden" name="last_name" value="{{ $contact['last_name'] }}" />
                <input type="hidden" name="first_name" value="{{ $contact['first_name'] }}" />
              </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">性別</th>
              <td class="confirm-table__text">
                <p class="confirm-table__value">{{ $contact['gender_label'] }}</p>
                <input type="hidden" name="gender" value="{{ $contact['gender'] }}" />
              </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">メールアドレス</th>
              <td class="confirm-table__text">
                <p class="confirm-table__value">{{ $contact['email'] }}</p>
                <input type="hidden" name="email" value="{{ $contact['email'] }}" />
              </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">電話番号</th>
              <td class="confirm-table__text">
                <p class="confirm-table__value">{{ $contact['tel1'] }}-{{ $contact['tel2'] }}-{{ $contact['tel3'] }}</p>
                <input type="hidden" name="tel1" value="{{ $contact['tel1'] }}" />
                <input type="hidden" name="tel2" value="{{ $contact['tel2'] }}" />
                <input type="hidden" name="tel3" value="{{ $contact['tel3'] }}" />
              </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">住所</th>
              <td class="confirm-table__text">
                <p class="confirm-table__value">{{ $contact['address'] }}</p>
                <input type="hidden" name="address" value="{{ $contact['address'] }}" />
              </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">建物名</th>
              <td class="confirm-table__text">
                <p class="confirm-table__value">{{ $contact['building'] !== '' ? $contact['building'] : '（未入力）' }}</p>
                <input type="hidden" name="building" value="{{ $contact['building'] }}" />
              </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">お問い合わせの種類</th>
              <td class="confirm-table__text">
                <p class="confirm-table__value">{{ $contact['category_name'] }}</p>
                <input type="hidden" name="category_id" value="{{ $contact['category_id'] }}" />
              </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">お問い合わせ内容</th>
              <td class="confirm-table__text">
                <p class="confirm-table__value confirm-table__value--multiline">{!! nl2br(e($contact['detail'])) !!}</p>
                <input type="hidden" name="detail" value="{{ $contact['detail'] }}" />
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="form__button">
        <button class="form__button-submit" type="submit">送信</button>
        <button class="form__button-back" type="button" onclick="history.back()">修正</button>
      </div>
    </form>
  </div>
@endsection