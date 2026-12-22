<nav class="navbar navbar-expand-lg navbar-light sticky-top" aria-label="Navegação principal">
    <div class="container-fluid px-0">
        <a class="site-header-brand" href="<?= site_url('/') ?>" aria-label="Página inicial do IX ISKO Brasil 2027">
            <img class="site-header-logo" src="<?= base_url('assets/logo/header-2027.png') ?>" alt="IX ISKO Brasil 2027, São Carlos">
        </a>
        <a class="d-lg-none" href="https://isko.org.br/" target="_blank" rel="noopener noreferrer" aria-label="Site da ISKO Brasil (abre em nova aba)">
            <img class="site-org-logo" src="<?= base_url('assets/logo/isko-international.png') ?>" width="350" alt="International Society for Knowledge Organization, realizadora do evento">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Abrir menu de navegação">
            <span class="navbar-toggler-icon"></span> Menu
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link active" aria-current="page" href="<?= site_url('/') ?>">Início</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="<?= site_url('evento') ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">O evento</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= site_url('evento#data-evento') ?>">Data do evento</a></li>
                        <li><a class="dropdown-item" href="<?= site_url('evento#local-evento') ?>">Local do evento</a></li>
                        <li><a class="dropdown-item" href="<?= site_url('evento#como-chegar') ?>">Como chegar</a></li>
                        <li><a class="dropdown-item" href="<?= site_url('evento#hospedagens') ?>">Hospedagens</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="<?= site_url('programacao') ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">Programação</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= site_url('programacao/geral') ?>">Programação geral</a></li>
                        <li><a class="dropdown-item" href="<?= site_url('programacao/agenda') ?>">Agenda e apresentações</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="<?= site_url('submissao') ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">Submissões</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= site_url('submissao#datas-importantes') ?>">Datas importantes</a></li>
                        <li><a class="dropdown-item" href="<?= site_url('submissao#sistema-submissao') ?>">Sistema de Submissão</a></li>
                        <li><a class="dropdown-item" href="<?= site_url('submissao#template-submissao') ?>">Template da Submissão</a></li>
                        <li><a class="dropdown-item" href="<?= site_url('submissao#template-apresentacao') ?>">Template da Apresentação</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('inscricoes') ?>">Inscrições</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('contato') ?>">Contato</a></li>
            </ul>
        </div>
    </div>
</nav>
