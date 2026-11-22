<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Institutions extends BaseConfig
{
    /**
     * Cadastre somente instituicoes e categorias oficialmente confirmadas.
     *
     * Cada item aceita:
     * - name: nome completo da instituicao (obrigatorio);
     * - logo: caminho relativo dentro de public/ (obrigatorio);
     * - url: site oficial; deixe null quando nao houver URL confirmada;
     * - sponsorshipLevel: modalidade oficial de patrocinio (opcional).
     */
    public array $groups = [
        'realization' => [
            'label' => 'Realização',
            'institutions' => [],
        ],
        'organization' => [
            'label' => 'Organização',
            'institutions' => [],
        ],
        'support' => [
            'label' => 'Apoio institucional',
            'institutions' => [],
        ],
        'sponsorship' => [
            'label' => 'Patrocínio',
            'institutions' => [],
        ],
    ];
}
