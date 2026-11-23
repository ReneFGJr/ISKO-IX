<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $institutions = config('Institutions');

        return view('welcome_message', [
            'institutionGroups' => $institutions->groups,
        ]);
    }

    public function evento(): string
    {
        $travelPlanner = config('TravelPlanner');

        return view('evento', [
            'travelPlanner' => $travelPlanner,
        ]);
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
