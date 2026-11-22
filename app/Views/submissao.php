<?= view('components/header', ['title' => 'Submissão | IX ISKO Brasil 2027']) ?>

<main>
    <section class="page-hero py-5">
        <div class="container py-4">
            <span class="section-label">Compartilhe sua pesquisa</span>
            <h1 class="display-5 fw-bold mt-2 mb-3">Submissão</h1>
            <p class="lead mb-0 content-narrow">Encontre prazos, acesso ao sistema e materiais para preparar seu trabalho.</p>
        </div>
    </section>

    <section class="py-5" id="datas-importantes"><div class="container py-3"><h2 class="fw-bold">Datas importantes</h2><p class="text-secondary mb-0">O calendário de submissão, avaliação e envio da versão final será divulgado em breve.</p></div></section>
    <section class="py-5 bg-light" id="sistema-submissao"><div class="container py-3"><h2 class="fw-bold">Sistema de Submissão</h2><p class="text-secondary mb-4">O acesso ao sistema estará disponível durante o período de submissões.</p><a class="btn btn-primary" href="https://isko.org.br/ojs" target="_blank" rel="noopener noreferrer"><i class="bi bi-box-arrow-up-right me-2" aria-hidden="true"></i>Acessar o Sistema de Submissão</a></div></section>
    <section class="py-5" id="template-submissao"><div class="container py-3"><h2 class="fw-bold">Template da Submissão</h2><p class="text-secondary mb-0">O modelo oficial para elaboração dos trabalhos será disponibilizado nesta seção.</p></div></section>
    <section class="py-5 bg-light" id="template-apresentacao"><div class="container py-3"><h2 class="fw-bold">Template da Apresentação</h2><p class="text-secondary mb-0">O modelo para as apresentações aprovadas será publicado após a divulgação dos resultados.</p></div></section>
</main>

<?= view('components/footer') ?>
