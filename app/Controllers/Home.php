<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }

    public function evento(): string
    {
        return view('evento');
    }

    public function programacao(): string
    {
        return view('programacao');
    }

    public function submissao(): string
    {
        return view('submissao');
    }

    public function contato(): string
    {
        return view('contato');
    }
}
