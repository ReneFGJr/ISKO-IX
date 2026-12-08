    <?php foreach ($eventNewsItems as $item): ?>
        <div class="col-sm-6 col-lg-4">
            <a class="event-news-list-link" href="<?= site_url('noticias/' . $item['slug']) ?>">
                <article class="card event-news-list-card shadow-sm h-100">
                    <img class="card-img-top event-news-thumbnail" src="<?= base_url($item['image']) ?>" alt="">
                    <div class="card-body d-flex flex-column justify-content-center p-3">
                        <h3 class="h4 fw-bold"><?= esc($item['title']) ?></h3>
                        <p class="text-secondary mb-0"><?= esc($item['summary']) ?></p>
                    </div>
                </article>
            </a>
        </div>
    <?php endforeach; ?>
