<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class EventNews extends BaseConfig
{
    public array $items = [
        [
            'slug' => 'e-amanha',
            'title' => 'Estão abertas as submissões!',
            'publishedAt' => '2026-12-09',
            'summary' => 'As submissões para o IX ISKO Brasil estão abertas! Os trabalhos podem ser enviados até 30.03.2027.',
            'image' => 'assets/news/e-amanha.webp',
            'imageAlt' => 'Calendário de mesa com um dia circulado em dourado, ao lado de um manuscrito impresso.',
            'content' => [
                'Estão abertas as submissões para o IX ISKO Brasil! Os trabalhos deverão ser enviados até 30.03.2027. Confira e baixe o template no site.',
            ],
            'link' => [
                'path' => 'submissao#template-submissao',
                'label' => 'Template da Submissão',
            ],
        ],
        [
            'slug' => 'submissoes-em-breve',
            'title' => 'Submissões em breve!',
            'publishedAt' => '2026-12-04',
            'summary' => 'As submissões ocorrerão de 09.12.2026 a 30.03.2027. Esteja pronto para participar!',
            'image' => 'assets/news/submissions.svg',
            'imageAlt' => 'Ilustração de um calendário para o período de submissões.',
            'content' => [
                'Esteja pronto para as submissões. Elas ocorrerão entre os dias 09.12.2026 até 30.03.2027. Participe!',
            ],
        ],
        [
            'slug' => 'ix-isko-brasil-em-sao-carlos',
            'title' => 'IX ISKO Brasil 2027 será realizado em São Carlos',
            'publishedAt' => '2026-12-04',
            'summary' => 'O encontro acontecerá de 23 a 25 de junho de 2027, em São Carlos, com foco na produção, organização e socialização do conhecimento.',
            'image' => 'assets/logo/logo.png',
            'imageAlt' => 'Identidade visual da IX ISKO Brasil 2027 com hexágonos e a marca de São Carlos.',
            'content' => [
                'A IX ISKO Brasil será realizada de 23 a 25 de junho de 2027, em São Carlos, SP.',
                'Com o tema “Produção, Organização e Socialização do Conhecimento em um contexto de inovação e complexidade cultural”, o encontro reunirá palestras, mesas de debate e apresentações de trabalhos.',
            ],
        ],
        [
            'slug' => 'programacao-para-conectar',
            'title' => 'Uma programação feita para conectar',
            'publishedAt' => '2026-12-04',
            'summary' => 'Palestras, mesas de debate e apresentações de trabalhos reunirão pesquisadores, estudantes e profissionais de todo o país.',
            'image' => 'assets/news/knowledge-network.svg',
            'imageAlt' => 'Ilustração de pontos conectados representando o diálogo entre participantes.',
            'content' => [
                'A programação da IX ISKO Brasil contará com palestras, mesas de debate e apresentações de trabalhos.',
                'As atividades aproximarão pesquisadores, estudantes e profissionais interessados na organização do conhecimento. Informações detalhadas sobre atividades e horários serão divulgadas em breve.',
            ],
        ],
    ];
}
