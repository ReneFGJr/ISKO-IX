<?= view('components/header', ['title' => 'Programação | IX ISKO Brasil 2027']) ?>

<main>
    <section class="page-hero py-5">
        <div class="container py-4">
            <span class="section-label">Conteúdo e atividades</span>
            <h1 class="display-5 fw-bold mt-2 mb-3">Programação</h1>
            <p class="lead mb-0 content-narrow">Confira a estrutura prevista para os encontros, debates e apresentações.</p>
        </div>
    </section>

    <section class="py-5" id="programacao-geral">
        <div class="container py-3">
            <h2 class="fw-bold">Programação geral</h2>
            <div class="notice-card rounded-4 p-4 mt-4"><i class="bi bi-clock me-2" aria-hidden="true"></i>A programação detalhada será publicada em breve.</div>
        </div>
    </section>

    <section class="py-5 bg-light" id="apresentacao-trabalhos">
        <div class="container py-3">
            <h2 class="fw-bold">Apresentação de trabalhos</h2>
            <p class="text-secondary content-narrow mb-0">Horários, salas e orientações para as apresentações serão disponibilizados após a conclusão do processo de avaliação.</p>
        </div>
    </section>
</main>

<?= view('components/footer') ?>
