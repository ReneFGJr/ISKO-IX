<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;
use DateTimeImmutable;
use DateTimeZone;

class Home extends BaseController
{
    public function index(): string
    {
        $institutions = config('Institutions');
        $eventNewsItems = array_slice($this->getEventNewsByPublicationDate(), 0, 3);

        return view('welcome_message', [
            'institutionGroups' => $institutions->groups,
            'eventNewsItems' => $eventNewsItems,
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
        $timezone = new DateTimeZone('America/Sao_Paulo');
        $now = new DateTimeImmutable('now', $timezone);
        $eventNewsItems = array_map(static function (array $item) use ($now, $timezone): array {
            $publishedAt = new DateTimeImmutable($item['publishedAt'], $timezone);
            $item['isNew'] = $now >= $publishedAt && $now < $publishedAt->modify('+10 days');

            return $item;
        }, $this->getEventNewsByPublicationDate());

        return view('noticias', [
            'eventNewsItems' => $eventNewsItems,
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

    /**
     * @return list<array<string, mixed>>
     */
    private function getEventNewsByPublicationDate(): array
    {
        $eventNews = config('EventNews');
        $items = $eventNews->items;

        usort(
            $items,
            static fn (array $left, array $right): int => strcmp($right['publishedAt'], $left['publishedAt']),
        );

        return $items;
    }
}
