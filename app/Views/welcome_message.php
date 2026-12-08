<?= view('components/header', ['title' => 'IX ISKO Brasil 2027']) ?>

<?php if ($showIntro ?? true): ?>
    <?= view('components/site_intro') ?>
<?php endif; ?>

<main>
    <section class="hero d-flex align-items-center" id="evento">
        <div class="container py-5">
            <div class="row align-items-center g-4 g-lg-5 py-lg-4">
                <div class="col-lg-6">
                    <span class="badge rounded-pill text-bg-warning mb-3 px-3 py-2">São Carlos · 2027</span>
                    <h1 class="display-4 fw-bold mb-2">IX ISKO Brasil</h1>
                    <div class="event-theme mb-4">
                        <h2 class="event-theme-title">Produção, Organização e Socialização do Conhecimento</h2>
                        <p class="event-theme-subtitle">em um contexto de inovação e complexidade cultural.</p>
                    </div>
                    <p class="lead text-secondary mb-4">Um espaço de encontro, reflexão e construção coletiva sobre a organização do conhecimento no Brasil.</p>
                    <div class="d-flex flex-wrap gap-3" id="inscricoes">
                        <a class="btn btn-primary btn-lg px-4" href="#submissoes">Saiba como participar</a>
                        <a class="btn btn-outline-secondary btn-lg px-4" href="<?= site_url('programacao/geral') ?>">Ver programação</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img class="img-fluid rounded-4 shadow hero-image" src="<?= base_url('assets/logo/logo.png') ?>" alt="Identidade visual do IX ISKO Brasil 2027 em São Carlos">
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light" id="programacao">
        <div class="container py-4">
            <h2 class="section-label event-news-heading mb-4 text-center" id="event-news-heading">Acompanhe as notícias</h2>
            <div class="carousel slide event-news-carousel" id="eventNewsCarousel" data-bs-ride="carousel" data-bs-interval="3000" aria-labelledby="event-news-heading">
                <div class="carousel-inner">
                    <?php foreach ($eventNewsItems as $index => $item): ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                            <a class="event-news-card-link" href="<?= site_url('noticias/' . $item['slug']) ?>">
                                <article class="event-news-card mx-auto p-4 p-md-5 text-center">
                                    <img class="event-news-card-background" src="<?= base_url($item['image']) ?>" alt="">
                                    <div class="event-news-card-content">
                                        <h3 class="h2 fw-bold mb-3"><?= esc($item['title']) ?></h3>
                                        <p class="text-secondary mb-0"><?= esc($item['summary']) ?></p>
                                    </div>
                                </article>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="event-news-control event-news-control--prev" type="button" data-bs-target="#eventNewsCarousel" data-bs-slide="prev" aria-label="Notícia anterior">
                    <span aria-hidden="true">&lsaquo;</span>
                </button>
                <button class="event-news-control event-news-control--next" type="button" data-bs-target="#eventNewsCarousel" data-bs-slide="next" aria-label="Próxima notícia">
                    <span aria-hidden="true">&rsaquo;</span>
                </button>
                <div class="carousel-indicators event-news-indicators">
                    <?php foreach ($eventNewsItems as $index => $item): ?>
                        <button type="button" data-bs-target="#eventNewsCarousel" data-bs-slide-to="<?= $index ?>" class="<?= $index === 0 ? 'active' : '' ?>" aria-label="Ir para a notícia <?= $index + 1 ?>" <?= $index === 0 ? 'aria-current="true"' : '' ?>></button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="home-app-promo py-4" aria-labelledby="home-app-promo-title">
        <div class="container">
            <div class="home-app-promo-card rounded-4 p-4 p-md-5 d-md-flex align-items-center justify-content-between gap-4">
                <div>
                    <p class="home-app-promo-kicker mb-2">Leve o IX ISKO Brasil com você</p>
                    <h2 class="home-app-promo-title h4 mb-3" id="home-app-promo-title">Veja as últimas notícias e a programação do IX ISKO Brasil em primeira mão!</h2>
                    <div class="home-app-promo-platforms align-items-center">
                        <span>Disponível para</span>
                        <span class="home-app-platform"><i class="bi bi-android" aria-hidden="true"></i><span class="visually-hidden">Android</span></span>
                        <span>e</span>
                        <span class="home-app-platform"><i class="bi bi-apple" aria-hidden="true"></i><span class="visually-hidden">iOS</span></span>
                    </div>
                </div>
                <div class="home-app-promo-action mt-4 mt-md-0">
                    <button class="btn home-pwa-install" type="button" data-pwa-install aria-describedby="home-pwa-install-help">Baixar app</button>
                    <p class="home-pwa-install-help mt-2 mb-0" id="home-pwa-install-help" data-pwa-install-help aria-live="polite">Instale em seu dispositivo móvel e tenha a IX ISKO Brasil na palma da sua mão.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" id="submissoes">
        <div class="container py-4">
            <div class="callout rounded-4 p-4 p-md-5 d-md-flex align-items-center justify-content-between gap-4">
                <div>
                    <h2 class="h3 fw-bold">Participe do IX ISKO Brasil</h2>
                    <p class="mb-md-0 text-secondary">Em breve, divulgaremos o calendário de submissões e inscrições.</p>
                </div>
                <a class="btn btn-primary flex-shrink-0 mt-3 mt-md-0" href="mailto:isko@isko.org.br">Receber informações</a>
            </div>
        </div>
    </section>

    <?= view('components/institutions', ['institutionGroups' => $institutionGroups ?? []]) ?>
</main>

<?= view('components/footer', ['showIntroLink' => true]) ?>
