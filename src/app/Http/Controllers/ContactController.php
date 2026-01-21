<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function confirm(Request $request)
{
    $contact = [
        'first_name'  => $request->first_name,
        'last_name'   => $request->last_name,
        'gender'      => $request->gender,
        'email'       => $request->email,
        'tel'         => $request->tel1 . '-' . $request->tel2 . '-' . $request->tel3,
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
    return view('thanks');
    }
}
