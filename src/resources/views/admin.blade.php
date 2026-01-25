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
     <select class="search-form__item-select" name="category_id">
      <option value="">お問い合わせの種類</option>
        @foreach ($categories as $category)
          <option value="{{ $category->id }}"
          {{ request('category_id') == $category->id ? 'selected' : '' }}>
          {{ $category->content }}
</option>
        @endforeach
     </select>
     <input type="date" name="from_date" value="{{ request('from_date') }}">
     <span>〜</span>
     <input type="date" name="to_date" value="{{ request('to_date') }}">
     <div class="search-form__button">
      <button class="search-form__button-submit" type="submit">検索</button>
     </div>
     <div class="search-form__button-reset">
      <button class="search-form__button-reset-submit" type="reset">リセット</button>
     </div>
   </div>
 </form>
 <form action="/export" method="get">
  <!-- 検索条件をそのまま送る -->
  <input type="hidden" name="keyword" value="{{ request('keyword') }}">
  <input type="hidden" name="gender" value="{{ request('gender') }}">
  <input type="hidden" name="category_id" value="{{ request('category_id') }}">
  <input type="hidden" name="from_date" value="{{ request('from_date') }}">
  <input type="hidden" name="to_date" value="{{ request('to_date') }}">

  <button type="submit">エクスポート</button>
</form>

  <div class="Contact-table">
    <table class="Contact-table__inner">
      <tr class="Contact-table__row">
      <th class="Contact-table__header">
         <span class="Contact-table__header-span">お名前</span>
         <span class="Contact-table__header-span">性別</span>
         <span class="Contact-table__header-span">メールアドレス</span>
         <span class="Contact-table__header-span">お問い合わせの種類</span>
       </th>
      </tr>
      @foreach ($contacts as $contact)
      <tr class="Contact-table__row">
        <td class="Contact-table__item">
          <form class="update-form" >
            <div class="update-form__item">
              <input class="update-form__item-input" type="text" name="last_name" value="{{ $contact->last_name }}{{ $contact->first_name }}"/>
            </div>
            <div class="update-form__item">
              <input class="update-form__item-input" type="text" name="gender" value="{{ $contact->gender }}"/>
            </div>
            <div class="update-form__item">
              <input class="update-form__item-input" type="email" name="email" value="{{ $contact->email }}"/>
            </div>
            <div class="update-form__item">
              <input class="update-form__item-input" type="text" name="category_id" value="{{ $contact->category_id }}"/>
            </div>
            <div class="update-form__item">
              <input class="update-form__item-input" type="text" name="detail" value="{{ $contact->detail }}"/>
            </div>
            <div class="update-form__button">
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
            </div>
          </form>
        </td>
      </tr>
      @endforeach
    </table>
  </div>
</div>
<div class="modal" id="detail-modal">
  <div class="modal-bg"></div>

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

    <form method="post" action="/delete">
      @csrf
      <input type="hidden" name="contact_id" id="m-id">
      <button class="delete-btn">削除</button>
    </form>
  </div>
</div>
<script src="{{ asset('js/admin.js') }}"></script>
@endsection


