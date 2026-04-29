@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('content')
<div class="admin-page">
  <div class="admin-page__topbar">
    <a class="admin-page__brand" href="/">FashionablyLate</a>
    <form action="{{ route('logout') }}" method="POST">
      @csrf
      <button class="admin-page__logout" type="submit">logout</button>
    </form>
  </div>

  <div class="admin-page__container">
    <div class="category__alert">
      @if (session('message'))
      <div class="category__alert--success">
        {{ session('message') }}
      </div>
      @endif

      @if ($errors->any())
      <div class="category__alert--danger">
        <ul>
          @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif
    </div>

    <h1 class="admin-page__title">Admin</h1>

    <form class="admin-search" action="/admin" method="get">
      <input class="admin-search__input" type="text" name="keyword" value="{{ request('keyword') }}" placeholder="名前やメールアドレスを入力してください">

      <div class="admin-search__select-wrap">
        <select class="admin-search__select" name="sort">
          <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>新しい順</option>
          <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>古い順</option>
        </select>
      </div>

      <div class="admin-search__select-wrap admin-search__select-wrap--category">
        <select class="admin-search__select" disabled>
          <option>カテゴリ {{ $categories->count() }}件</option>
        </select>
      </div>

      <input class="admin-search__date" type="date" name="date" value="{{ request('date') }}">

      <button class="admin-search__submit" type="submit">検索</button>
      <a class="admin-search__reset" href="/admin">リセット</a>
    </form>

    <div class="admin-toolbar">
      <a class="admin-toolbar__export" href="{{ route('admin.export', request()->query()) }}">エクスポート</a>

      @if ($contacts->lastPage() > 1)
      <div class="admin-pagination">
        @if ($contacts->onFirstPage())
        <span class="admin-pagination__item admin-pagination__item--disabled">&lsaquo;</span>
        @else
        <a class="admin-pagination__item" href="{{ $contacts->previousPageUrl() }}">&lsaquo;</a>
        @endif

        @for ($page = max(1, $contacts->currentPage() - 2); $page <= min($contacts->lastPage(), $contacts->currentPage() + 2); $page++)
          @if ($page === $contacts->currentPage())
          <span class="admin-pagination__item admin-pagination__item--current">{{ $page }}</span>
          @else
          <a class="admin-pagination__item" href="{{ $contacts->url($page) }}">{{ $page }}</a>
          @endif
        @endfor

        @if ($contacts->hasMorePages())
        <a class="admin-pagination__item" href="{{ $contacts->nextPageUrl() }}">&rsaquo;</a>
        @else
        <span class="admin-pagination__item admin-pagination__item--disabled">&rsaquo;</span>
        @endif
      </div>
      @endif
    </div>

    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>お名前</th>
            <th>メールアドレス</th>
            <th>電話番号</th>
            <th>お問い合わせ内容</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse ($contacts as $contact)
          @php
            $inquiryText = $contact->detail ?? $contact->content;
          @endphp
          <tr>
            <td>{{ $contact->name }}</td>
            <td>{{ $contact->email }}</td>
            <td>{{ $contact->tel }}</td>
            <td class="admin-table__content" title="{{ $inquiryText }}">{{ $inquiryText }}</td>
            <td>
                <button 
            class="btn-detail"
            data-id="{{ $contact->id }}"
            data-name="{{ $contact->name }}"
            data-gender="{{ $contact->gender }}"
            data-email="{{ $contact->email }}"
            data-tel="{{ $contact->tel }}"
            data-address="{{ $contact->address }}"
            data-building="{{ $contact->building }}"
            data-type="{{ optional($contact->category)->name }}"
            data-content="{{ $contact->detail ?? $contact->content }}"
            data-delete-url="{{ route('admin.contacts.destroy', $contact) }}"
                  >詳細</button>
            </td>
          </tr>
          @empty
          <tr>
            <td class="admin-table__empty" colspan="5">お問い合わせデータがありません</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<div id="modal" class="modal hidden">
  <div class="modal-content">
    <button id="closeModal" class="close-btn" type="button" aria-label="閉じる">×</button>

    <div class="modal-body">
      <div class="row"><span>お名前</span><span id="m_name"></span></div>
      <div class="row"><span>性別</span><span id="m_gender"></span></div>
      <div class="row"><span>メールアドレス</span><span id="m_email"></span></div>
      <div class="row"><span>電話番号</span><span id="m_tel"></span></div>
      <div class="row"><span>住所</span><span id="m_address"></span></div>
      <div class="row"><span>建物名</span><span id="m_building"></span></div>
      <div class="row"><span>お問い合わせの種類</span><span id="m_type"></span></div>
      <div class="row"><span>お問い合わせ内容</span><span id="m_content"></span></div>

      <form id="deleteForm" method="POST">
        @csrf
        @method('DELETE')
        <button class="delete-btn" type="submit">削除</button>
      </form>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('modal');
    const closeModal = document.getElementById('closeModal');
    const deleteForm = document.getElementById('deleteForm');
    const detailButtons = document.querySelectorAll('.btn-detail');

    const fields = {
      name: document.getElementById('m_name'),
      gender: document.getElementById('m_gender'),
      email: document.getElementById('m_email'),
      tel: document.getElementById('m_tel'),
      address: document.getElementById('m_address'),
      building: document.getElementById('m_building'),
      type: document.getElementById('m_type'),
      content: document.getElementById('m_content')
    };

    const formatGender = function (gender) {
      if (gender === '1' || gender === '男性') return '男性';
      if (gender === 'male') return '男性';
      if (gender === '2' || gender === '女性') return '女性';
      if (gender === 'female') return '女性';
      if (gender === '3' || gender === 'その他') return 'その他';
      if (gender === 'other') return 'その他';
      return gender || '-';
    };

    const open = function () {
      modal.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
    };

    const close = function () {
      modal.classList.add('hidden');
      document.body.style.overflow = '';
    };

    detailButtons.forEach(function (button) {
      button.addEventListener('click', function () {
        fields.name.textContent = button.dataset.name || '-';
        fields.gender.textContent = formatGender(button.dataset.gender);
        fields.email.textContent = button.dataset.email || '-';
        fields.tel.textContent = button.dataset.tel || '-';
        fields.address.textContent = button.dataset.address || '-';
        fields.building.textContent = button.dataset.building || '-';
        fields.type.textContent = button.dataset.type || '-';
        fields.content.textContent = button.dataset.content || '-';
        deleteForm.action = button.dataset.deleteUrl || '';

        open();
      });
    });

    closeModal.addEventListener('click', close);

    modal.addEventListener('click', function (event) {
      if (event.target === modal) {
        close();
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
        close();
      }
    });
  });
</script>
@endsection