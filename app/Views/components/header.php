<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="IX ISKO Brasil 2027, em São Carlos, SP.">
    <meta name="theme-color" content="#155e59">
    <title><?= esc($title ?? 'IX ISKO Brasil 2027') ?></title>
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
<header class="site-header">
    <div class="event-header-date">
        <time datetime="2027-06-23">23-25 jun. 2027</time>
        <small class="event-countdown<?= $eventStarted ? ' event-countdown--started' : '' ?>" aria-live="polite"><?= $eventStarted ? 'Começou!' : ($daysUntilEvent === 1 ? 'Falta 1 dia' : 'Faltam ' . $daysUntilEvent . ' dias') ?></small>
    </div>
    <img class="site-org-logo d-none d-lg-block" src="<?= base_url('assets/logo/isko-international.png') ?>" width="350" alt="International Society for Knowledge Organization, realizadora do evento">
</header>

<?= view('components/navbar') ?>
