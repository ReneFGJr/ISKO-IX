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
        $eventNewsItems = $this->getPublishedEventNewsByPublicationDate();

        // A ordenação estável preserva a ordem de publicação das demais notícias.
        usort($eventNewsItems, static fn (array $a, array $b): int =>
            ($b['featured'] ?? false) <=> ($a['featured'] ?? false)
        );

        $timezone = new DateTimeZone('America/Sao_Paulo');
        $carouselLimit = 3;
        foreach ($eventNewsItems as $index => $item) {
            $publishedAt = new DateTimeImmutable($item['publishedAt'], $timezone);
            $eventNewsItems[$index]['isNew'] = $index < $carouselLimit;
            $eventNewsItems[$index]['publishedDateLabel'] = $publishedAt->format('d/m/Y');
        }

        return view('welcome_message', [
            'institutionGroups' => $institutions->groups,
            'carouselNewsItems' => array_slice($eventNewsItems, 0, $carouselLimit),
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

            $sameMonth = $startDate->format('Y-m') === $endDate->format('Y-m');
            $moment['dateLabel'] = $startDate->format(isset($moment['endDate']) && $sameMonth ? 'd' : 'd/m/Y');
            $moment['endDateLabel'] = $endDate->format('d/m/Y');
            $upcomingMoments[] = $moment;
        }

        return view('programacao', [
            'upcomingMoments' => $upcomingMoments,
        ]);
    }

    public function programacaoAgenda(): string
    {
        return view('programacao_agenda');
    }

    public function submissao(): string
    {
        $submission = config('EventMilestones')->items['submission'];

        return view('submissao', [
            'submissionStart' => new DateTimeImmutable($submission['date']),
            'submissionEnd' => new DateTimeImmutable($submission['endDate']),
        ]);
    }

    public function inscricoes(): string
    {
        return view('inscricoes');
    }

    public function noticia(string $slug): string
    {
        $eventNews = config('EventNews');

        foreach ($this->getPublishedEventNewsByPublicationDate() as $item) {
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
    private function getPublishedEventNewsByPublicationDate(): array
    {
        $eventNews = config('EventNews');
        $timezone = new DateTimeZone('America/Sao_Paulo');
        $today = new DateTimeImmutable('today', $timezone);
        $items = array_filter(
            $eventNews->items,
            static fn (array $item): bool => new DateTimeImmutable($item['publishedAt'], $timezone) <= $today,
        );

        usort(
            $items,
            static fn (array $left, array $right): int => strcmp($right['publishedAt'], $left['publishedAt']),
        );

        return $items;
    }
}
