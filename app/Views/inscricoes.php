<?= view('components/header', ['title' => 'Inscrições | IX ISKO Brasil 2027']) ?>

<main>
    <section class="page-hero py-5">
        <div class="container py-4">
            <span class="section-label">Participe do IX ISKO Brasil</span>
            <h1 class="display-5 fw-bold mt-2 mb-3">Inscrições</h1>
            <p class="lead mb-0 content-narrow">Escolha uma das opções para participar do evento ou associar-se à ISKO Brasil.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-3">
            <div class="row g-4">
                <div class="col-lg-6">
                    <article class="card registration-option-card shadow-sm border-0 h-100">
                        <div class="card-body d-flex flex-column p-4 p-md-5">
                            <h2 class="h3 fw-bold">Inscrição para o evento</h2>
                            <p class="text-secondary">As inscrições para o IX ISKO Brasil 2027 serão abertas em breve. O acesso ao formulário estará disponível nesta página.</p>
                            <button class="btn btn-outline-secondary mt-auto align-self-start" type="button" disabled>Disponível em breve</button>
                        </div>
                    </article>
                </div>
                <div class="col-lg-6">
                    <article class="card registration-option-card shadow-sm border-0 h-100">
                        <div class="card-body d-flex flex-column p-4 p-md-5">
                            <h2 class="h3 fw-bold">Associe-se à ISKO Brasil</h2>
                            <p class="text-secondary">Acesse o sistema de Associações da ISKO Brasil para realizar ou gerenciar sua associação.</p>
                            <a class="btn btn-primary mt-auto align-self-start" href="https://isko.org.br/sysisko/" target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-box-arrow-up-right me-2" aria-hidden="true"></i>Associe-se à ISKO Brasil
                            </a>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>
</main>

<?= view('components/footer') ?>
