<?= view('components/header', ['title' => 'Programação geral | IX ISKO Brasil 2027']) ?>

<main>
    <section class="page-hero py-5">
        <div class="container py-4">
            <span class="section-label">IX ISKO Brasil · 2027</span>
            <h1 class="display-5 fw-bold mt-2 mb-3">Programação geral</h1>
            <p class="lead mb-0 content-narrow">Confira as principais datas do IX ISKO Brasil 2027.</p>
        </div>
    </section>

    <section class="py-5" id="programacao-geral">
        <div class="container py-3">
            <div class="event-milestones rounded-4 p-4 p-md-5">
                <?php if ($upcomingMoments !== []): ?>
                    <div class="row g-3">
                        <?php foreach ($upcomingMoments as $moment): ?>
                            <div class="col-md-6">
                                <article class="event-milestone-card rounded-4 h-100 p-4">
                                    <span class="event-milestone-date">
                                        <time datetime="<?= esc($moment['date']) ?>"><?= esc($moment['dateLabel']) ?></time><?php if (isset($moment['endDate'])): ?>–<time datetime="<?= esc($moment['endDate']) ?>"><?= esc($moment['endDateLabel']) ?></time><?php endif; ?>
                                    </span>
                                    <h2 class="h5 fw-bold mt-3"><?= esc($moment['title']) ?></h2>
                                    <p class="text-secondary mb-0"><?= esc($moment['description']) ?></p>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-secondary mb-0">Novas datas e momentos importantes serão divulgados em breve.</p>
                <?php endif; ?>
            </div>

            <div class="text-center mt-4">
                <a class="btn btn-primary px-4" href="<?= site_url('programacao/agenda') ?>">Ver agenda e apresentações</a>
            </div>
        </div>
    </section>
</main>

<?= view('components/footer') ?>
