<footer class="site-footer mt-auto" id="contato">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-5">
                <h2 class="h5 text-white">IX ISKO Brasil 2027</h2>
                <p class="mb-0 text-white-50">Encontro dedicado à pesquisa, às práticas e aos novos caminhos da organização do conhecimento.</p>
            </div>
            <div class="col-6 col-lg-3">
                <h2 class="h6 text-uppercase text-white">Navegue</h2>
                <ul class="list-unstyled mb-0 footer-links">
                    <li><a href="<?= site_url('evento') ?>">O evento</a></li>
                    <li><a href="<?= site_url('programacao/geral') ?>">Programação geral</a></li>
                    <li><a href="<?= site_url('programacao/agenda') ?>">Agenda e apresentações</a></li>
                    <li><a href="<?= site_url('submissao') ?>">Submissões</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-4">
                <h2 class="h6 text-uppercase text-white">Local</h2>
                <p class="mb-2 text-white-50"><i class="bi bi-geo-alt me-2" aria-hidden="true"></i>São Carlos, SP · Brasil</p>
                <a class="footer-contact" href="mailto:isko@isko.org.br"><i class="bi bi-envelope me-2" aria-hidden="true"></i>isko@isko.org.br</a>
            </div>
        </div>
        <div class="footer-logo-stage">
            <?php if (! empty($footerOrganizer)): ?>
                <img class="footer-organizer-logo" src="<?= esc(base_url($footerOrganizer['logo']), 'attr') ?>" alt="<?= esc($footerOrganizer['name'], 'attr') ?>">
            <?php else: ?>
                <img class="footer-logo-3d" src="<?= base_url('assets/logo/isko-brasil-mark.png') ?>" alt="Logo da ISKO Brasil em perspectiva">
            <?php endif; ?>
        </div>
    </div>
    <div class="footer-bottom py-3">
        <div class="container footer-bottom-content small">
            <div class="footer-bottom-info">
                <span>&copy; <?= date('Y') ?> ISKO Brasil. Todos os direitos reservados.</span>
                <?php if (! empty($showIntroLink)): ?>
                    <a class="footer-intro-link" href="<?= site_url('/?intro=1') ?>">Bem-vindo ao IX ISKO Brasil</a>
                <?php endif; ?>
            </div>
            <span>IX ISKO Brasil · São Carlos 2027</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
