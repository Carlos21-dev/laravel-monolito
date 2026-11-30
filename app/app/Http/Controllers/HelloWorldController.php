<?php

namespace App\Http\Controllers;

class HelloWorldController extends Controller
{
    public function index()
    {
        $mensagem = "Hello World!";

        return view('hello-world', [
            'mensagem' => $mensagem
        ]);
    }
}