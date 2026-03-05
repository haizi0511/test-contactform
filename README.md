# アプリケーション名
お問い合わせ管理アプリ<br>
Laravelを用いて作成したお問い合わせフォームアプリです。<br>
ユーザー登録・ログイン機能を実装し、送信された問い合わせ内容をデータベースへ保存できるようにしています。<br>

## 実装機能
・ユーザー登録<br>
・ログイン認証<br>
・お問い合わせ投稿<br>
・バリデーション<br>
・DB保存<br>

## 作成目的
LaravelのMVC構造を理解することを目的として、
お問い合わせフォームアプリを作成しました。<br>
ユーザー入力のバリデーション処理やログイン認証など
基本的なWebアプリケーションの機能を実装しています。<br>

## 環境構築
Dockerビルド<br>
・git clone git@github.com:haizi0511/test-contactform.git<br>
・docker-compose up -d --build<br>

### Laravel環境構築
・docker-compose exec php bash<br>
・composer install<br>
・cp .env.example .env、環境変数を適宜変更<br>
・php artisan key:generate<br>
・php artisan migrate<br>
・php artisan db:seed<br>

### 開発環境
・お問い合わせ画面：http://localhost/<br>
・ユーザー登録：http://localhost/register<br>
・phpMyAdmin：http://localhost:8080/<br>

## 使用技術(実行環境)
・PHP:8.1.34<br>
・Laravel 8.83.29<br>
・MySQL 8.0.26<br>
・nginx 1.21.1<br>
・JavaScript<br>

## ER図
<img width="682" height="584" alt="ER図" src="https://github.com/user-attachments/assets/e249f049-0fc8-43d5-ad2e-223f5ac9574e" />

## URL
・お問い合わせ画面（開発環境）：http://localhost/<br>
・ユーザー登録（開発環境）：http://localhost/register<br>
・ログイン（開発環境）：http://localhost/login<br>

