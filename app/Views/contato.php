<?= view('components/header', ['title' => 'Contato | IX ISKO Brasil 2027']) ?>

<main>
    <section class="page-hero py-5">
        <div class="container py-4">
            <span class="section-label">Fale conosco</span>
            <h1 class="display-5 fw-bold mt-2 mb-3">Contato</h1>
            <p class="lead mb-0 content-narrow">Entre em contato com a organização do IX ISKO Brasil 2027.</p>
        </div>
    </section>

    <section class="contact-message-section py-5">
        <div class="container py-4">
            <?php
            $contactErrors = $contactErrors ?? [];
            $contactErrors = is_array($contactErrors) ? $contactErrors : [];
            $oldInput = $oldInput ?? [];
            $oldInput = is_array($oldInput) ? $oldInput : [];
            $oldName = $oldInput['name'] ?? '';
            $oldEmail = $oldInput['email'] ?? '';
            $oldMessage = $oldInput['message'] ?? '';
            ?>
            <div class="contact-card rounded-4 p-4 p-md-5 mx-auto shadow-sm">
                <div class="contact-icon mx-auto mb-4" aria-hidden="true"><i class="bi bi-envelope"></i></div>
                <h2 class="h3 fw-bold text-center">Envie uma mensagem</h2>
                <p class="text-secondary mb-4 text-center">Preencha o formulário para enviar sua dúvida ou solicitação diretamente à equipe da ISKO Brasil.</p>

                <?php if (is_string($contactSuccess ?? null) && $contactSuccess !== ''): ?>
                    <div class="alert alert-success" role="status"><?= esc($contactSuccess) ?></div>
                <?php endif; ?>

                <?php if (is_string($contactError ?? null) && $contactError !== ''): ?>
                    <div class="alert alert-danger" role="alert"><?= esc($contactError) ?></div>
                <?php endif; ?>

                <form action="<?= site_url('contato/enviar') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="contact-name">Nome</label>
                        <input class="form-control<?= isset($contactErrors['name']) ? ' is-invalid' : '' ?>" id="contact-name" name="name" type="text" maxlength="120" autocomplete="name" required value="<?= esc(is_string($oldName) ? $oldName : '') ?>">
                        <?php if (isset($contactErrors['name'])): ?>
                            <div class="invalid-feedback d-block"><?= esc($contactErrors['name']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="contact-email">E-mail</label>
                        <input class="form-control<?= isset($contactErrors['email']) ? ' is-invalid' : '' ?>" id="contact-email" name="email" type="email" maxlength="254" autocomplete="email" required value="<?= esc(is_string($oldEmail) ? $oldEmail : '') ?>">
                        <?php if (isset($contactErrors['email'])): ?>
                            <div class="invalid-feedback d-block"><?= esc($contactErrors['email']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="contact-message">Mensagem</label>
                        <textarea class="form-control<?= isset($contactErrors['message']) ? ' is-invalid' : '' ?>" id="contact-message" name="message" rows="6" maxlength="5000" required><?= esc(is_string($oldMessage) ? $oldMessage : '') ?></textarea>
                        <?php if (isset($contactErrors['message'])): ?>
                            <div class="invalid-feedback d-block"><?= esc($contactErrors['message']) ?></div>
                        <?php endif; ?>
                    </div>
                    <button class="btn btn-primary btn-lg w-100" type="submit">Enviar mensagem</button>
                </form>
            </div>
        </div>
    </section>
</main>

<?= view('components/footer') ?>
