<?= view('components/header', ['title' => 'Notícias | IX ISKO Brasil 2027']) ?>

<main>
    <section class="page-hero py-5">
        <div class="container py-4">
            <span class="section-label">Atualizações do evento</span>
            <h1 class="display-5 fw-bold mt-2 mb-3">Notícias</h1>
            <p class="lead mb-0 content-narrow">Acompanhe informações sobre a IX ISKO Brasil, sua programação e atividades.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-3">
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
                                <h2 class="h4 fw-bold"><?= esc($item['title']) ?></h2>
                                <p class="text-secondary mb-0"><?= esc($item['summary']) ?></p>
                            </div>
                        </article>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?= view('components/footer') ?>
