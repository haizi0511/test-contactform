<?php

namespace App\Http\Controllers;
use App\Models\Contact;
use App\Models\Category;
use Symfony\Component\HttpFoundation\StreamedResponse;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function admin()
    {
        $contacts = Contact::with('category')->paginate(7);
        $categories = Category::all();

        return view('admin', compact('contacts','categories'));
    }

    public function search(Request $request)
    {
        $categories = Category::all();

        $contacts = Contact::with('category')
        ->categorySearch($request->category_id)
        ->keywordSearch($request->keyword)
        ->genderSearch($request->gender)
        ->dateSearch($request->from_date, $request->to_date)
        ->paginate(7)
        ->withQueryString();

        return view('admin', compact('categories', 'contacts'));

    }

    public function export(Request $request)
    {
    $contacts = Contact::categorySearch($request->category_id)
        ->keywordSearch($request->keyword)
        ->genderSearch($request->gender)
        ->dateSearch($request->from_date, $request->to_date)
        ->get();

    return response()->streamDownload(function () use ($contacts) {
        $stream = fopen('php://output', 'w');

        // CSVの1行目（ヘッダー）
        fputcsv($stream, [
            mb_convert_encoding('お名前', 'SJIS-win', 'UTF-8'),
            mb_convert_encoding('性別', 'SJIS-win', 'UTF-8'),
            mb_convert_encoding('メールアドレス', 'SJIS-win', 'UTF-8'),
            mb_convert_encoding('お問い合わせ種別', 'SJIS-win', 'UTF-8'),
        ]);

        // データ部分
        foreach ($contacts as $contact) {
            fputcsv($stream, [
                mb_convert_encoding($contact->last_name . $contact->first_name, 'SJIS-win', 'UTF-8'),
                mb_convert_encoding($contact->gender,'SJIS-win', 'UTF-8'),
                mb_convert_encoding($contact->email,'SJIS-win', 'UTF-8'),
                mb_convert_encoding($contact->category->content,'SJIS-win', 'UTF-8'),
            ]);
        }

        fclose($stream);
    }, 'contacts.csv', [
        'Content-Type' => 'text/csv; charset=Shift-JIS',
    ]);
    }

    public function destroy(Request $request)
    {
        Contact::find($request->contact_id)->delete();

        return redirect('/admin');
    }
}