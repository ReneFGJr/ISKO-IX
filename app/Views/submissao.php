<?= view('components/header', ['title' => 'Submissão | IX ISKO Brasil 2027']) ?>

<main>
    <section class="page-hero py-5">
        <div class="container py-4">
            <span class="section-label">Compartilhe sua pesquisa</span>
            <h1 class="display-5 fw-bold mt-2 mb-3">Submissão</h1>
            <p class="lead mb-0 content-narrow">Encontre prazos, acesso ao sistema e materiais para preparar seu trabalho.</p>
        </div>
    </section>

    <section class="py-5" id="datas-importantes">
        <div class="container py-3">
            <h2 class="fw-bold mb-3">Datas importantes</h2>
            <ul class="text-secondary mb-0">
                <li>
                    <strong>Submissão de trabalhos</strong> — de
                    <time datetime="<?= esc($submissionStart->format('Y-m-d')) ?>"><?= esc($submissionStart->format('d/m/Y')) ?></time> a
                    <time datetime="<?= esc($submissionEnd->format('Y-m-d')) ?>"><?= esc($submissionEnd->format('d/m/Y')) ?></time>.
                </li>
                <li><strong>Divulgação dos resultados das avaliações</strong> — data a divulgar.</li>
                <li><strong>Prazo para envio da versão final dos trabalhos</strong> — data a divulgar.</li>
                <li><strong>Período de inscrições</strong> — datas a divulgar.</li>
                <li><strong>Divulgação da programação</strong> — data a divulgar.</li>
            </ul>
        </div>
    </section>
    <section class="py-5 bg-light" id="sistema-submissao"><div class="container py-3"><h2 class="fw-bold">Sistema de Submissão</h2><p class="text-secondary mb-4">O acesso ao sistema estará disponível durante o período de submissões.</p><a class="btn btn-primary" href="https://isko.org.br/ojs" target="_blank" rel="noopener noreferrer"><i class="bi bi-box-arrow-up-right me-2" aria-hidden="true"></i>Acessar o Sistema de Submissão</a></div></section>
    <section class="py-5" id="template-submissao">
        <div class="container py-3">
            <h2 class="fw-bold">Template da Submissão</h2>
            <p class="text-secondary">Use o modelo oficial do IX ISKO Brasil para preparar seu trabalho.</p>
            <a class="btn btn-primary" href="<?= base_url('downloads/Template%20ISKOBR27.docx') ?>" download="Template ISKOBR27.docx">Baixar Template ISKOBR27 (DOCX)</a>
        </div>
    </section>
    <section class="py-5 bg-light" id="template-apresentacao"><div class="container py-3"><h2 class="fw-bold">Template da Apresentação</h2><p class="text-secondary mb-0">O modelo para as apresentações aprovadas será publicado após a divulgação dos resultados.</p></div></section>
</main>

<?= view('components/footer') ?>
