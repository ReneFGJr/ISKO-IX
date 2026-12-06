<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class EventMilestones extends BaseConfig
{
    public array $items = [
        [
            'date' => '2026-12-09',
            'title' => 'Abertura das submissões',
            'description' => 'Início do período para envio de trabalhos.',
        ],
        [
            'date' => '2027-03-30',
            'title' => 'Encerramento das submissões',
            'description' => 'Último dia para enviar trabalhos.',
        ],
        [
            'date' => '2027-06-23',
            'endDate' => '2027-06-25',
            'title' => 'IX ISKO Brasil',
            'description' => 'Realização do encontro na UFSCar, em São Carlos (SP).',
        ],
    ];
}
