<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends BaseController
{
    public function index(): string
    {
        $institutions = config('Institutions');
        $eventNews = config('EventNews');

        return view('welcome_message', [
            'institutionGroups' => $institutions->groups,
            'eventNewsItems' => $eventNews->items,
            'showIntro' => $this->request->getGet('intro') === '1'
                || $this->request->getCookie('isko_intro_skip') !== '1',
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

    public function noticias(): string
    {
        $eventNews = config('EventNews');

        return view('noticias', [
            'eventNewsItems' => $eventNews->items,
        ]);
    }

    public function noticia(string $slug): string
    {
        $eventNews = config('EventNews');

        foreach ($eventNews->items as $item) {
            if ($item['slug'] === $slug) {
                return view('noticia', [
                    'item' => $item,
                ]);
            }
        }

        throw PageNotFoundException::forPageNotFound();
    }

    public function contato(): string
    {
        return view('contato');
    }
}
