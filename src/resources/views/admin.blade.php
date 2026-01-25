@extends('layouts.app') @section('css')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
@endsection @section('content')
<div class="Contact__content">
 <div class="section__title">
   <h2>Admin</h2>
 </div>
 <form class="search-form" action="/search" method="get">
   <div class="search-form__item">
     <input class="search-form__item-input" type="text" name="keyword" placeholder="名前やメールアドレスを入力してください" value="{{ request('keyword') }}"/>
     <select class="search-form__item-select" name="gender">
      <option value="">性別</option>
      <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>男性</option>
      <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>女性</option>
      <option value="other" {{ request('gender') == 'other' ? 'selected' : '' }}>その他</option>
     </select>
     <select class="search-form__item-select-category" name="category_id">
      <option value="">お問い合わせの種類</option>
        @foreach ($categories as $category)
          <option value="{{ $category->id }}"
          {{ request('category_id') == $category->id ? 'selected' : '' }}>
          {{ $category->content }}
</option>
        @endforeach
     </select>
      <input class="search-form__item-select" type="date" name="from_date" value="{{ request('from_date') }}">
      <span>〜</span>
      <input class="search-form__item-select" type="date" name="to_date" value="{{ request('to_date') }}">
     <div class="search-form__button">
      <button class="search-form__button-submit" type="submit">検索</button>
      <a href="/admin" class="search-form__button-submit-reset">リセット</a>
     </div>
   </div>
 </form>
 <div class="admin-toolbar">
  <form action="/export" method="get">
    <!-- 検索条件をそのまま送る -->
    <input type="hidden" name="keyword" value="{{ request('keyword') }}">
    <input type="hidden" name="gender" value="{{ request('gender') }}">
    <input type="hidden" name="category_id" value="{{ request('category_id') }}">
    <input type="hidden" name="from_date" value="{{ request('from_date') }}">
    <input type="hidden" name="to_date" value="{{ request('to_date') }}">

    <button class="export__button" type="submit">エクスポート</button>
  </form>
  <div class="pagination">
    {{ $contacts->links() }}
  </div>
 </div>

  <div class="Contact-table">
    <table class="Contact-table__inner">
      <thead>
        <tr class="Contact-table__row">
          <th class="Contact-table__header">お名前</th>
          <th class="Contact-table__header">性別</th>
          <th class="Contact-table__header">メールアドレス</th>
          <th class="Contact-table__header">お問い合わせの種類</th>
          <th class="Contact-table__header"></th> {{-- 詳細ボタン用 --}}
        </tr>
      </thead>

      <tbody>
        @foreach ($contacts as $contact)
        <tr class="Contact-table__row">
          <td>{{ $contact->last_name }}　{{ $contact->first_name }}</td>

          <td>
            @if($contact->gender === 'male') 男性
            @elseif($contact->gender === 'female') 女性
            @else その他
            @endif
          </td>

          <td>{{ $contact->email }}</td>

          <td>{{ $contact->category->content }}</td>

          <td>
            <button
              class="detail-btn"
              data-id="{{ $contact->id }}"
              data-name="{{ $contact->last_name }} {{ $contact->first_name }}"
              data-gender="{{ $contact->gender }}"
              data-email="{{ $contact->email }}"
              data-tel="{{ $contact->tel }}"
              data-address="{{ $contact->address }}"
              data-building="{{ $contact->building }}"
              data-category="{{ $contact->category->content }}"
              data-detail="{{ $contact->detail }}"
            >
              詳細
            </button>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
<div class="modal" id="detail-modal">

  <div class="modal-content">
    <button class="modal-close">×</button>

    <dl>
      <dt>お名前</dt><dd id="m-name"></dd>
      <dt>性別</dt><dd id="m-gender"></dd>
      <dt>メールアドレス</dt><dd id="m-email"></dd>
      <dt>電話番号</dt><dd id="m-tel"></dd>
      <dt>住所</dt><dd id="m-address"></dd>
      <dt>建物名</dt><dd id="m-building"></dd>
      <dt>お問い合わせの種類</dt><dd id="m-category"></dd>
      <dt>お問い合わせ内容</dt><dd id="m-detail"></dd>
    </dl>

    <form action="/delete" method="post">
      @method('DELETE')
      @csrf
      <input type="hidden" name="contact_id" id="m-id">
      <button class="delete-btn">削除</button>
    </form>
  </div>
</div>
<script src="{{ asset('js/admin.js') }}"></script>
@endsection


