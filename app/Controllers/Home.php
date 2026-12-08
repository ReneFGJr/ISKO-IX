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

    public function programacaoGeral(): string
    {
        $timezone = new DateTimeZone('America/Sao_Paulo');
        $today = new DateTimeImmutable('today', $timezone);
        $upcomingMoments = [];

        foreach (config('EventMilestones')->items as $moment) {
            $startDate = new DateTimeImmutable($moment['date'], $timezone);
            $endDate = new DateTimeImmutable($moment['endDate'] ?? $moment['date'], $timezone);

            if ($endDate < $today) {
                continue;
            }

            $moment['dateLabel'] = isset($moment['endDate'])
                ? $startDate->format('d') . '–' . $endDate->format('d/m/Y')
                : $startDate->format('d/m/Y');
            $upcomingMoments[] = $moment;
        }

        return view('programacao', [
            'upcomingMoments' => $upcomingMoments,
        ]);
    }

    public function programacaoAgenda(): string
    {
        $eventSchedule = config('EventSchedule');

        return view('programacao_agenda', [
            'scheduleActivities' => $eventSchedule->activities,
            'scheduleDays' => $eventSchedule->days,
            'scheduleRooms' => $eventSchedule->rooms,
            'eventNewsItems' => array_slice($this->getEventNewsByPublicationDate(), 0, 3),
        ]);
    }

    public function submissao(): string
    {
        return view('submissao');
    }

    public function programacaoNoticias(): \CodeIgniter\HTTP\ResponseInterface
    {
        return $this->response
            ->setHeader('Cache-Control', 'no-store')
            ->setBody(view('components/app_news_cards', [
                'eventNewsItems' => array_slice($this->getEventNewsByPublicationDate(), 0, 3),
            ]));
    }

    public function inscricoes(): string
    {
        return view('inscricoes');
    }

    public function noticias(): string
    {
        $timezone = new DateTimeZone('America/Sao_Paulo');
        $now = new DateTimeImmutable('now', $timezone);
        $eventNewsItems = $this->getEventNewsByPublicationDate();
        $newBadgeCount = 0;

        foreach ($eventNewsItems as $index => $item) {
            $publishedAt = new DateTimeImmutable($item['publishedAt'], $timezone);
            $isNew = $publishedAt <= $now && $newBadgeCount < 3;

            $eventNewsItems[$index]['isNew'] = $isNew;
            $eventNewsItems[$index]['publishedDateLabel'] = $publishedAt->format('d/m/Y');

            if ($isNew) {
                $newBadgeCount++;
            }
        }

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

    public function enviarContato(): string
    {
        $cleanString = static fn (mixed $value): string => is_string($value) ? trim($value) : '';
        $data = [
            'name' => $cleanString($this->request->getPost('name')),
            'email' => $cleanString($this->request->getPost('email')),
            'message' => $cleanString($this->request->getPost('message')),
        ];
        $rules = [
            'name' => [
                'label' => 'Nome',
                'rules' => 'required|max_length[120]',
            ],
            'email' => [
                'label' => 'E-mail',
                'rules' => 'required|valid_email|max_length[254]',
            ],
            'message' => [
                'label' => 'Mensagem',
                'rules' => 'required|max_length[5000]',
            ],
        ];
        $messages = [
            'name' => [
                'required' => 'Informe seu nome.',
                'max_length' => 'O nome deve ter no máximo 120 caracteres.',
            ],
            'email' => [
                'required' => 'Informe seu e-mail.',
                'valid_email' => 'Informe um endereço de e-mail válido.',
                'max_length' => 'O e-mail deve ter no máximo 254 caracteres.',
            ],
            'message' => [
                'required' => 'Escreva sua mensagem.',
                'max_length' => 'A mensagem deve ter no máximo 5.000 caracteres.',
            ],
        ];

        if (! $this->validateData($data, $rules, $messages)) {
            return view('contato', [
                'contactErrors' => $this->validator->getErrors(),
                'oldInput' => $data,
            ]);
        }

        $email = service('email');
        $email->setFrom('isko@isko.org.br', 'IX ISKO Brasil 2027');
        $email->setTo('isko@isko.org.br');
        $email->setReplyTo($data['email']);
        $email->setSubject('Mensagem enviada pelo formulário de contato');
        $email->setMessage(
            "Nome: {$data['name']}\nE-mail: {$data['email']}\n\nMensagem:\n{$data['message']}",
        );

        if (! $email->send()) {
            log_message('error', 'Unable to send a message submitted through the contact form.');

            return view('contato', [
                'contactError' => 'Não foi possível enviar sua mensagem. Tente novamente ou escreva para isko@isko.org.br.',
                'oldInput' => $data,
            ]);
        }

        return view('contato', [
            'contactSuccess' => 'Mensagem enviada com sucesso.',
        ]);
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
