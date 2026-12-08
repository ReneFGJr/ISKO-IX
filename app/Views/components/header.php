<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="IX ISKO Brasil 2027, em São Carlos, SP.">
    <meta name="theme-color" content="#155e59">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="IX ISKO 2027">
    <title><?= esc($title ?? 'IX ISKO Brasil 2027') ?></title>
    <link rel="manifest" href="<?= base_url('manifest.webmanifest') ?>">
    <link rel="apple-touch-icon" href="<?= base_url('assets/pwa/icon-180.png') ?>">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/site.css') ?>">
</head>
<body class="d-flex flex-column min-vh-100">
<?php
$eventTimezone = new DateTimeZone('America/Sao_Paulo');
$eventStartDate = new DateTimeImmutable('2027-06-23', $eventTimezone);
$today = new DateTimeImmutable('today', $eventTimezone);
$eventStarted = $today >= $eventStartDate;
$daysUntilEvent = $today->diff($eventStartDate)->days;
?>
<header class="site-header border-bottom">
    <div class="container pt-3 pt-lg-4 pb-3 pb-lg-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-5">
                <a class="d-flex align-items-center gap-3 text-decoration-none site-header-brand" href="<?= site_url('/') ?>" aria-label="Página inicial do IX ISKO Brasil 2027">
                    <span class="site-header-logos">
                        <img class="site-header-logo" src="<?= base_url('assets/logo/header-2027.png') ?>" alt="IX ISKO Brasil 2027, São Carlos">
                        <img class="event-kicker-logo pwa-header-logo" src="<?= base_url('assets/logo/isko-brasil-mark.png') ?>" alt="Logo da ISKO Brasil">
                    </span>
                    <span class="d-flex flex-column">
                        <small class="event-header-date"><i class="bi bi-calendar3 me-1" aria-hidden="true"></i>23-25 jun. 2027</small>
                        <small class="event-countdown<?= $eventStarted ? ' event-countdown--started' : '' ?>" aria-live="polite"><?= $eventStarted ? 'Começou!' : ($daysUntilEvent === 1 ? 'Falta 1 dia' : 'Faltam ' . $daysUntilEvent . ' dias') ?></small>
                    </span>
                </a>
            </div>
            <div class="col-lg-2 d-flex justify-content-center">
                <img class="event-kicker-logo" src="<?= base_url('assets/logo/isko-brasil-mark.png') ?>" alt="Logo da ISKO Brasil">
            </div>
            <div class="col-lg-5 d-none d-lg-block text-lg-end">
                <span class="event-kicker">ISKO Brasil - 20 anos de história</span>
            </div>
        </div>
    </div>
</header>

<?= view('components/navbar') ?>
