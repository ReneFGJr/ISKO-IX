<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="IX ISKO Brasil 2027, em São Carlos, SP.">
    <title><?= esc($title ?? 'IX ISKO Brasil 2027') ?></title>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/site.css') ?>">
</head>
<body class="d-flex flex-column min-vh-100">
<header class="site-header border-bottom">
    <div class="container py-3 py-lg-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-7">
                <a class="d-inline-flex align-items-center gap-3 text-decoration-none" href="<?= site_url('/') ?>" aria-label="Página inicial do IX ISKO Brasil 2027">
                    <span class="brand-mark" aria-hidden="true">IX</span>
                    <span>
                        <strong class="d-block fs-4 lh-1 text-dark">ISKO Brasil 2027</strong>
                        <small class="text-secondary">São Carlos · São Paulo</small>
                        <small class="event-header-date d-block mt-1"><i class="bi bi-calendar3 me-1" aria-hidden="true"></i>23-25 jun. 2027</small>
                    </span>
                </a>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-lg-end">
                <span class="event-kicker"><i class="bi bi-calendar3 me-2" aria-hidden="true"></i>Organização do conhecimento em diálogo</span>
            </div>
        </div>
    </div>
</header>

<?= view('components/navbar') ?>
