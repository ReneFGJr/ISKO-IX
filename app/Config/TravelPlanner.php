<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class TravelPlanner extends BaseConfig
{
    public string $destination = 'Universidade Federal de São Carlos (UFSCar), Campus São Carlos, Rodovia Washington Luís, km 235, São Carlos - SP, 13565-905';

    public array $venue = [
        'campus' => 'Campus São Carlos',
        'building' => null,
        'mainRoom' => null,
        'recommendedEntrance' => null,
        'coordinates' => null,
        'dropOffPoint' => null,
        'parking' => null,
        'accessibilityNotes' => null,
    ];

    public array $airports = [
        ['name' => 'Campinas — Viracopos', 'iata' => 'VCP', 'city' => 'Campinas', 'distance' => '140–160 km', 'time' => 'Cerca de 2 h, conforme a rota', 'ground' => 'Carro alugado, traslado ou conexão rodoviária'],
        ['name' => 'Ribeirão Preto — Leite Lopes', 'iata' => 'RAO', 'city' => 'Ribeirão Preto', 'distance' => '100–110 km', 'time' => 'Cerca de 1 h 30, conforme a rota', 'ground' => 'Carro alugado ou conexão rodoviária'],
        ['name' => 'São Paulo — Congonhas', 'iata' => 'CGH', 'city' => 'São Paulo', 'distance' => '230–250 km', 'time' => 'Cerca de 3 h 30, conforme o trânsito', 'ground' => 'Carro alugado ou conexão pelo Terminal Tietê'],
        ['name' => 'São Paulo — Guarulhos', 'iata' => 'GRU', 'city' => 'Guarulhos', 'distance' => '260–280 km', 'time' => 'Cerca de 4 h, conforme o trânsito', 'ground' => 'Carro alugado, traslado ou conexão pelo Terminal Tietê'],
    ];

    public array $busTerminals = [
        'Terminal Rodoviário de Campinas',
        'Terminal Rodoviário de Ribeirão Preto',
        'Terminal Rodoviário do Tietê — São Paulo',
        'Terminal Rodoviário de Araraquara',
        'Terminal Rodoviário de São Carlos',
    ];

    public array $urbanTransitReferences = [
        'Linha 01 — Pacaembu × UFSCar (Área Sul), via Bela Vista',
        'Linha 53 — Jóquei Clube × Maria Stella Fagá, via UFSCar',
        'Linha 64 — Estação Norte × UFSCar (USE)',
        'Linha 70 — Circular UFSCar',
    ];

    public array $links = [
        'flights' => ['Google Flights' => 'https://www.google.com/travel/flights', 'Azul' => 'https://www.voeazul.com.br', 'LATAM' => 'https://www.latamairlines.com', 'GOL' => 'https://www.voegol.com.br'],
        'bus' => ['ClickBus' => 'https://www.clickbus.com.br', 'Viação Cometa' => 'https://www.viacaocometa.com.br'],
        'rental' => ['Localiza' => 'https://www.localiza.com', 'Movida' => 'https://www.movida.com.br', 'Unidas' => 'https://www.unidas.com.br'],
        'maps' => ['Google Maps' => 'https://www.google.com/maps', 'Mapa oficial da UFSCar' => 'https://www.orbis.ufscar.br/pt-br/mapa-campus-sao-carlos'],
    ];
}
