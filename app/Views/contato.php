<?= view('components/header', ['title' => 'Contato | IX ISKO Brasil 2027']) ?>

<main>
    <section class="page-hero py-5">
        <div class="container py-4">
            <span class="section-label">Fale conosco</span>
            <h1 class="display-5 fw-bold mt-2 mb-3">Contato</h1>
            <p class="lead mb-0 content-narrow">Entre em contato com a organização do IX ISKO Brasil 2027.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-4">
            <div class="contact-card rounded-4 p-4 p-md-5 mx-auto text-center shadow-sm">
                <div class="contact-icon mx-auto mb-4" aria-hidden="true"><i class="bi bi-envelope"></i></div>
                <h2 class="h3 fw-bold">E-mail</h2>
                <p class="text-secondary mb-4">Envie sua dúvida ou solicitação para a equipe da ISKO.</p>
                <a class="btn btn-primary btn-lg" href="mailto:isko@isko.org.br">isko@isko.org.br</a>
            </div>
        </div>
    </section>
</main>

<?= view('components/footer') ?>
