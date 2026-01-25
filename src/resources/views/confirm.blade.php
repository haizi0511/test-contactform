@extends('layouts.app')

@section('css')
  <link rel="stylesheet" href="{{ asset('css/confirm.css') }}" />
@endsection

@section('content')
    <div class="confirm__content">
      <div class="confirm__heading">
        <h2>confirm</h2>
      </div>
        <div class="confirm-table">
          <form class="form" action="/thanks" method="post">
          @csrf
          <table class="confirm-table__inner">
            <tr class="confirm-table__row">
              <th class="confirm-table__header">お名前</th>
              <td class="confirm-table__text">
                <input type="text" name="last_name" placeholder="例: 山田" value="{{ $contact['last_name'] }}"readonly>
                <input type="text" name="first_name" placeholder="例: 太郎" value="{{ $contact['first_name'] }}"readonly>
              </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">性別</th>
              <td class="confirm-table__text">
                <input type="text" name="gender" value="@if($contact['gender'] === 'male')男性@elseif($contact['gender'] === 'female')女性@elseif($contact['gender'] === 'other')その他
                  @endif "readonly >
              </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">メールアドレス</th>
              <td class="confirm-table__text">
                <input type="email" name="email" value="{{ $contact['email'] }}"readonly/>
              </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">電話番号</th>
              <td class="confirm-table__text">
                <input type="text" name="tel1" placeholder="090" value="{{ $contact['tel1'] }}"readonly>
                <input type="text" name="tel2" placeholder="090" value="{{ $contact['tel2'] }}"readonly>
                <input type="text" name="tel3" placeholder="090" value="{{ $contact['tel3'] }}"readonly>
              </td>
            </tr>
            <tr class="confirm-table__row">
            <th class="confirm-table__header">住所</th>
            <td class="confirm-table__text">
              <input type="text" name="address" value="{{ $contact['address'] }}"readonly>
            </td>
            </tr>
            <tr class="confirm-table__row">
            <th class="confirm-table__header">建物名</th>
            <td class="confirm-table__text">
                <input type="text" name="building" value="{{ $contact['building'] }}"readonly>
            </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">お問い合わせの種類</th>
              <td class="confirm-table__text">
                <input type="text" name="category_id" value="{{ $contact['category_id'] }}"readonly>
              </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">お問い合わせ内容</th>
              <td class="confirm-table__text">
                <input type="text" name="detail" value="{{ $contact['detail'] }}"readonly>
              </td>
            </tr>
          </table>
        </div>
      <div class="button-group">
          <div class="form__button">
            <button class="form__button-submit" type="submit">送信</button>
          </div>
        </form>
        <form class="edit-form" action="/back" method="post" >
          @csrf

          <input type="hidden" name="last_name" value="{{ $contact['last_name'] }}">
          <input type="hidden" name="first_name" value="{{ $contact['first_name'] }}">
          <input type="hidden" name="gender" value="{{ $contact['gender'] }}">
          <input type="hidden" name="email" value="{{ $contact['email'] }}">
          <input type="hidden" name="tel1" value="{{ $contact['tel1'] }}">
          <input type="hidden" name="tel2" value="{{ $contact['tel2'] }}">
          <input type="hidden" name="tel3" value="{{ $contact['tel3'] }}">
          <input type="hidden" name="address" value="{{ $contact['address'] }}">
          <input type="hidden" name="building" value="{{ $contact['building'] }}">
          <input type="hidden" name="category_id" value="{{ $contact['category_id'] }}">
          <input type="hidden" name="detail" value="{{ $contact['detail'] }}">

          <button type="submit" class="edit-link">修正</button>
        </form>
      </div>
@endsection
