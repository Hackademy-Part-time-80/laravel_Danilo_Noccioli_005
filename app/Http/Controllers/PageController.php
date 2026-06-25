<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\InfoMail;

class PageController extends Controller
{
    public function homepage()
    {
        return view('welcome');
    }

    public function about()
    {
        return view('chi-siamo');
    }

    public function contact()
    {
        return view('contatti');
    }

    public function submit(Request $request)
    {

        $request->validate([
            'name' => ['required'],
            'email' => ['required', 'email'],
            'telefono' => ['required', 'numeric',],
            'message' => ['required', 'min:5']
        ]);
        $data = [
            "name" => ucfirst(strtolower($request->input('name'))),
            "email" => ucfirst(strtolower($request->input('email'))),
            "telefono" => $request->input('telefono'),
            "message" => $request->input('message'),
            "radioDefault" => "on"
        ];


        Mail::to('admin@aulab.it')->send(new InfoMail($data));
        return redirect()->route('contact')->with('success', 'Email Inviata');
    }
}
