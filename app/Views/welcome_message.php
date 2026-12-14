<?= view('components/header', ['title' => 'IX ISKO Brasil 2027']) ?>

<?php if ($showIntro ?? true): ?>
    <?= view('components/site_intro') ?>
<?php endif; ?>

<main>
    <section id="evento" aria-label="Destaques">
        <div class="carousel slide event-news-carousel" id="eventNewsCarousel" data-bs-ride="carousel" data-bs-interval="8000" role="group" aria-label="Notícias em destaque">
            <div class="carousel-inner">
                <?php foreach ($carouselNewsItems as $index => $item): ?>
                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                        <?php if ($item['featured'] ?? false): ?>
                            <article class="hero d-flex align-items-center">
                                <div class="container py-5">
                                    <div class="row align-items-center g-4 g-lg-5 py-lg-4">
                                        <div class="col-lg-6">
                                            <span class="badge rounded-pill text-bg-warning mb-3 px-3 py-2">São Carlos · 2027</span>
                                            <h1 class="display-4 fw-bold mb-2"><a class="text-reset text-decoration-none" href="<?= site_url('noticias/' . $item['slug']) ?>">IX ISKO Brasil</a></h1>
                                            <div class="event-theme mb-4">
                                                <h2 class="event-theme-title">Produção, Organização e Socialização do Conhecimento</h2>
                                                <p class="event-theme-subtitle">em um contexto de inovação e complexidade cultural.</p>
                                            </div>
                                            <p class="lead text-secondary mb-4"><?= esc($item['content'][0]) ?></p>
                                            <div id="inscricoes">
                                                <?= view('components/news_links', ['links' => $item['links']]) ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <img class="img-fluid rounded-4 shadow hero-image" src="<?= base_url($item['image']) ?>" alt="Identidade visual do IX ISKO Brasil 2027 em São Carlos">
                                        </div>
                                    </div>
                                </div>
                            </article>
                        <?php else: ?>
                            <a class="event-news-card-link" href="<?= site_url('noticias/' . $item['slug']) ?>">
                                <article class="event-news-card mx-auto p-4 p-md-5 text-center">
                                    <img class="event-news-card-background" src="<?= base_url($item['image']) ?>" alt="">
                                    <div class="event-news-card-content">
                                        <h3 class="h2 fw-bold mb-3"><?= esc($item['title']) ?></h3>
                                        <p class="text-secondary mb-0"><?= esc($item['summary']) ?></p>
                                    </div>
                                </article>
                            </a>
                        <?php endif; ?>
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
                <?php foreach ($carouselNewsItems as $index => $item): ?>
                    <button type="button" data-bs-target="#eventNewsCarousel" data-bs-slide-to="<?= $index ?>" class="<?= $index === 0 ? 'active' : '' ?>" aria-label="Ir para a notícia <?= $index + 1 ?>" <?= $index === 0 ? 'aria-current="true"' : '' ?>></button>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light" id="noticias" aria-labelledby="news-heading">
        <div class="container py-4">
            <div class="mb-4 text-center">
                <h2 class="h2 fw-bold mb-3" id="news-heading">Notícias</h2>
                <p class="lead mb-0 mx-auto content-narrow">Acompanhe informações sobre a IX ISKO Brasil, sua programação e atividades.</p>
            </div>
            <div class="event-news-grid">
                <?php foreach ($eventNewsItems as $item): ?>
                    <a class="event-news-list-link" href="<?= site_url('noticias/' . $item['slug']) ?>">
                        <article class="card event-news-list-card shadow-sm">
                            <?php if ($item['isNew']): ?>
                                <span class="event-news-unread">Nova</span>
                            <?php endif; ?>
                            <img class="card-img-top event-news-thumbnail" src="<?= base_url($item['image']) ?>" alt="">
                            <div class="card-body d-flex flex-column justify-content-center p-3">
                                <time class="small text-secondary mb-2" datetime="<?= esc($item['publishedAt'], 'attr') ?>"><?= esc($item['publishedDateLabel']) ?></time>
                                <h3 class="h4 fw-bold"><?= esc($item['title']) ?></h3>
                                <p class="text-secondary mb-0"><?= esc($item['summary']) ?></p>
                            </div>
                        </article>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?= view('components/institutions', ['institutionGroups' => $institutionGroups ?? []]) ?>
</main>

<?= view('components/footer', [
    'showIntroLink' => true,
    'footerOrganizer' => $institutionGroups['realization']['institutions'][0] ?? null,
]) ?>
