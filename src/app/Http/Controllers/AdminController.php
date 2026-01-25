<?php

namespace App\Http\Controllers;
use App\Models\Contact;
use App\Models\Category;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function admin()
    {
        $contacts = Contact::with('category')->get();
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
        ->get();

        return view('admin', compact('categories', 'contacts'));

    }

}
