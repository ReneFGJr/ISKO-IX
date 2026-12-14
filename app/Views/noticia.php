<?= view('components/header', ['title' => $item['title'] . ' | IX ISKO Brasil 2027']) ?>

<main>
    <section class="page-hero py-5">
        <div class="container py-4">
            <a class="d-inline-block text-white mb-3" href="<?= site_url('/') . '#noticias' ?>">&larr; Todas as notícias</a>
            <span class="section-label d-block">Notícia</span>
            <h1 class="display-5 fw-bold mt-2 mb-3"><?= esc($item['title']) ?></h1>
            <p class="lead mb-0 content-narrow"><?= esc($item['summary']) ?></p>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-3">
            <img class="img-fluid rounded-4 shadow-sm event-news-detail-image mb-4" src="<?= base_url($item['image']) ?>" alt="<?= esc($item['imageAlt']) ?>">
            <article class="content-narrow event-news-detail-content">
                <?php foreach ($item['content'] as $paragraph): ?>
                    <p class="fs-5 text-secondary"><?= esc($paragraph) ?></p>
                <?php endforeach; ?>
                <?php if (isset($item['link'])): ?>
                    <p class="fs-5"><a href="<?= esc(site_url($item['link']['path']), 'attr') ?>"><?= esc($item['link']['label']) ?></a></p>
                <?php endif; ?>
                <?php if (isset($item['externalLink'])): ?>
                    <p class="fs-5"><a href="<?= esc($item['externalLink']['url'], 'attr') ?>" target="_blank" rel="noopener noreferrer"><?= esc($item['externalLink']['label']) ?></a></p>
                <?php endif; ?>
                <?php if (! empty($item['links'])): ?>
                    <?= view('components/news_links', ['links' => $item['links']]) ?>
                <?php endif; ?>
            </article>
            <a class="btn btn-outline-primary mt-3" href="<?= site_url('/') . '#noticias' ?>">Ver todas as notícias</a>
        </div>
    </section>
</main>

<?= view('components/footer') ?>
