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
     * - order: ordem de exibicao dentro da categoria (opcional; padrao 0);
     * - sponsorshipLevel: modalidade oficial de patrocinio (opcional).
     *
     * A chave de cada grupo define a categoria; mantenha os grupos na ordem
     * realization, organization, support e sponsorship.
     */
    public array $groups = [
        'realization' => [
            'label' => 'Realização',
            'institutions' => [
                [
                    'name' => 'International Society for Knowledge Organization',
                    'logo' => 'assets/logo/isko-international.png',
                    'order' => 1,
                ],
            ],
        ],
        'organization' => [
            'label' => 'Organização',
            'institutions' => [],
        ],
        'support' => [
            'label' => 'Apoio institucional',
            'institutions' => [
                [
                    'name' => 'Universidade Federal do Rio Grande do Sul',
                    'logo' => 'assets/logo/ufrgs.svg',
                    'url' => 'https://www.ufrgs.br/site/',
                    'order' => 1,
                ],
                [
                    'name' => 'Universidade Federal de São Carlos',
                    'logo' => 'assets/logo/ufscar-sigla.svg',
                    'url' => 'https://www.ufscar.br/',
                    'order' => 2,
                    'logoBackground' => 'ufscar-orange',
                ],
                [
                    'name' => 'Universidade Estadual Paulista "Júlio de Mesquita Filho"',
                    'logo' => 'assets/logo/unesp.svg',
                    'url' => 'https://www2.unesp.br/',
                    'order' => 3,
                ],
                [
                    'name' => 'Prefeitura do Campus USP de Ribeirão Preto',
                    'logo' => 'assets/logo/prefeitura-campus-usp-ribeirao-preto.jpg',
                    'url' => 'https://www.prefeiturarp.usp.br/',
                    'order' => 4,
                ],
            ],
        ],
        'sponsorship' => [
            'label' => 'Patrocínio',
            'institutions' => [],
        ],
    ];
}
