<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class EventMilestones extends BaseConfig
{
    public array $items = [
        'submission' => [
            'date' => '2026-12-14',
            'endDate' => '2027-03-30',
            'title' => 'Período de submissão',
            'description' => 'As submissões abrem em 14 de dezembro de 2026. O último dia para enviar trabalhos é 30 de março de 2027.',
        ],
        [
            'date' => '2027-06-23',
            'endDate' => '2027-06-25',
            'title' => 'IX ISKO Brasil',
            'description' => 'Realização do encontro na UFSCar, em São Carlos (SP).',
        ],
    ];
}
