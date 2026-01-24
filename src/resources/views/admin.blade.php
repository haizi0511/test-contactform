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
     <select class="search-form__item-select" name="category_id">
        @foreach ($categories as $category)
          <option value="{{ $category['id'] }}">{{ $category['content'] }}</option>
        @endforeach
     </select>
     <input type="date" name="from_date" value="{{ request('from_date') }}">
     <span>〜</span>
     <input type="date" name="to_date" value="{{ request('to_date') }}">
     <div class="search-form__button">
      <button class="search-form__button-submit" type="submit">検索</button>
     </div>
     <div class="search-form__button-reset">
      <button class="search-form__button-reset-submit" type="submit">リセット</button>
     </div>
   </div>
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
              <input class="update-form__item-input" type="text" name="last_name" value="{{ $contact->last_name }}"/>
              <input class="update-form__item-input" type="text" name="first_name" value="{{ $contact->first_name }}"/>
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
              <button class="update-form__button-submit" type="submit">
                詳細
              </button>
            </div>
          </form>
        </td>

        <td class="Contact-table__item">
          <form class="delete-form" action="/Contacts/delete" method="post">
            @method('DELETE') @csrf
            <div class="delete-form__button">
              <button class="delete-form__button-submit" type="submit">
                削除
              </button>
            </div>
          </form>
        </td>
      </tr>
      @endforeach
    </table>
  </div>
</div>
@endsection


