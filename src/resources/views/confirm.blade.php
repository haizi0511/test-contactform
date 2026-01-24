@extends('layouts.app')

@section('css')
  <link rel="stylesheet" href="{{ asset('css/confirm.css') }}" />
</head>
@endsection

@section('content')
    <div class="confirm__content">
      <div class="confirm__heading">
        <h2>confirm</h2>
      </div>
      <form class="form" action="/thanks" method="post">
        @csrf
        <div class="confirm-table">
          <table class="confirm-table__inner">
            <tr class="confirm-table__row">
              <th class="confirm-table__header">お名前</th>
              <td class="confirm-table__text">
                <input type="text" name="last_name" placeholder="例: 山田" value="{{ $contact['last_name'] }}">
                <input type="text" name="first_name" placeholder="例: 太郎" value="{{ $contact['first_name'] }}">
              </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">性別</th>
              <td class="confirm-table__text">
                <input type="text" name="gender" value="{{ $contact['gender'] }}">
              </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">メールアドレス</th>
              <td class="confirm-table__text">
                <input type="email" name="email" value="{{ $contact['email'] }}" />
              </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">電話番号</th>
              <td class="confirm-table__text">
                <input type="text" name="tel" placeholder="090" value="{{ $contact['tel'] }}">
              </td>
            </tr>
            <tr class="confirm-table__row">
             <th class="confirm-table__header">住所</th>
             <td class="confirm-table__text">
               <input type="text" name="address" value="{{ $contact['address'] }}">
            　</td>
            </tr>
            <tr class="confirm-table__row">
            　<th class="confirm-table__header">建物名</th>
            　<td class="confirm-table__text">
                 <input type="text" name="building" value="{{ $contact['building'] }}">
　            </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">お問い合わせの種類</th>
              <td class="confirm-table__text">
                <input type="text" name="category_id" value="{{ $contact['category_id'] }}">
              </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">お問い合わせ内容</th>
              <td class="confirm-table__text">
                <input type="text" name="detail" value="{{ $contact['detail'] }}">
              </td>
            </tr>
          </table>
        </div>
        <div class="form__button">
          <button class="form__button-submit" type="submit">送信</button>
        </div>
      </form>
      <div class="edit__button">
        <a class="header-nav__button" href="/">
          修正
        </a>
      </div>
  </main>
</body>

</html>
