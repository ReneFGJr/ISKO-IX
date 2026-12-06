<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class EventSchedule extends BaseConfig
{
    public array $activities = [
        [
            'date' => '2027-06-23',
            'timeLabel' => 'A partir das 09h',
            'title' => 'Credenciamento',
        ],
        [
            'date' => '2027-06-23',
            'timeLabel' => 'Manhã',
            'title' => 'Apresentações',
        ],
        [
            'date' => '2027-06-23',
            'timeLabel' => '12h às 14h',
            'title' => 'Almoço',
        ],
        [
            'date' => '2027-06-23',
            'timeLabel' => 'Tarde',
            'title' => 'Apresentações',
        ],
        [
            'date' => '2027-06-23',
            'timeLabel' => 'Tarde',
            'title' => 'Coffe Break',
        ],
        [
            'date' => '2027-06-23',
            'timeLabel' => 'Tarde',
            'title' => 'Apresentações',
        ],
        [
            'date' => '2027-06-23',
            'timeLabel' => 'horário a confirmar',
            'title' => 'Abertura',
        ],
        [
            'date' => '2027-06-24',
            'timeLabel' => 'Manhã',
            'title' => 'Apresentações',
        ],
        [
            'date' => '2027-06-24',
            'timeLabel' => 'Manhã',
            'title' => 'Coffe Break',
        ],
        [
            'date' => '2027-06-24',
            'timeLabel' => 'Manhã',
            'title' => 'Apresentações',
        ],
        [
            'date' => '2027-06-24',
            'timeLabel' => '12h às 14h',
            'title' => 'Almoço',
        ],
        [
            'date' => '2027-06-24',
            'timeLabel' => 'Tarde',
            'title' => 'Apresentações',
        ],
        [
            'date' => '2027-06-24',
            'timeLabel' => 'Tarde',
            'title' => 'Coffe Break',
        ],
        [
            'date' => '2027-06-24',
            'timeLabel' => 'Tarde',
            'title' => 'Apresentações',
        ],
        [
            'date' => '2027-06-24',
            'timeLabel' => 'Noite',
            'title' => 'Coquetel',
        ],
        [
            'date' => '2027-06-25',
            'timeLabel' => 'Manhã',
            'title' => 'Apresentações',
        ],
        [
            'date' => '2027-06-25',
            'timeLabel' => 'Manhã',
            'title' => 'Coffe Break',
        ],
        [
            'date' => '2027-06-25',
            'timeLabel' => 'Manhã',
            'title' => 'Apresentações',
        ],
        [
            'date' => '2027-06-25',
            'timeLabel' => '12h às 14h',
            'title' => 'Almoço',
        ],
        [
            'date' => '2027-06-25',
            'timeLabel' => 'Tarde',
            'title' => 'Apresentações',
        ],
        [
            'date' => '2027-06-25',
            'timeLabel' => 'Tarde',
            'title' => 'Coffe Break',
        ],
        [
            'date' => '2027-06-25',
            'timeLabel' => 'Tarde',
            'title' => 'Apresentações',
        ],
        [
            'date' => '2027-06-25',
            'timeLabel' => 'horário a confirmar',
            'title' => 'Encerramento',
        ],
    ];

    public array $days = [
        [
            'id' => 'june-23',
            'date' => '2027-06-23',
            'shortLabel' => '23 jun.',
            'weekday' => 'Qua.',
        ],
        [
            'id' => 'june-24',
            'date' => '2027-06-24',
            'shortLabel' => '24 jun.',
            'weekday' => 'Qui.',
        ],
        [
            'id' => 'june-25',
            'date' => '2027-06-25',
            'shortLabel' => '25 jun.',
            'weekday' => 'Sex.',
        ],
    ];

    public array $rooms = [
        [
            'id' => 'sala-1',
            'title' => 'Sala 1',
        ],
        [
            'id' => 'sala-2',
            'title' => 'Sala 2',
        ],
        [
            'id' => 'sala-3',
            'title' => 'Sala 3',
        ],
    ];
}
