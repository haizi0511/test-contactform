<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Category;
use App\Http\Requests\ContactRequest;

class ContactController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        
        return view('index', compact('categories'));
    }

    public function confirm(ContactRequest $request)
{
    $contact = [
        'first_name'  => $request->first_name,
        'last_name'   => $request->last_name,
        'gender'      => $request->gender,
        'email'       => $request->email,
        'tel1'        => $request->tel1,
        'tel2'        => $request->tel2,
        'tel3'        => $request->tel3,
        'address'     => $request->address,
        'building'    => $request->building,
        'category_id'  => $request->category_id,
        'detail'      => $request->detail,
    ];

    return view('confirm', compact('contact'));
}


    public function store(Request $request)
    {
    $tel = $request->tel1 . '-' . $request->tel2 . '-' . $request->tel3;

    $contact = [
        'first_name' => $request->first_name,
        'last_name'  => $request->last_name,
        'gender'     => $request->gender,
        'email'      => $request->email,
        'tel'        => $request->tel1 . '-' . $request->tel2 . '-' . $request->tel3,
        'address'    => $request->address,
        'building'   => $request->building,
        'category_id' => $request->category_id,
        'detail'     => $request->detail,
    ];

    Contact::create($contact);

    return view('thanks');
    }


    public function back(Request $request)
    {
        return redirect('/')->withInput($request->all());
    }
}
