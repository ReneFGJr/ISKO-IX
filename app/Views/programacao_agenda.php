<?= view('components/header', ['title' => 'Agenda e apresentações | IX ISKO Brasil 2027']) ?>

<?php
$scheduleDays = $scheduleDays ?? [];
$scheduleActivities = $scheduleActivities ?? [];
$scheduleRooms = $scheduleRooms ?? [];
$eventNewsItems = $eventNewsItems ?? [];
$roomTitles = array_column($scheduleRooms, 'title', 'id');
?>

<main>
    <section class="page-hero py-5">
        <div class="container py-4">
            <span class="section-label">IX ISKO Brasil · 23–25 jun. 2027</span>
            <h1 class="display-5 fw-bold mt-2 mb-3">Agenda e apresentações</h1>
            <p class="lead mb-0 content-narrow">Consulte as atividades e apresentações de trabalhos.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-3">
            <p class="mb-4"><a class="btn btn-outline-primary" href="<?= site_url('programacao/geral') ?>">Ver programação geral</a></p>

            <div class="event-schedule-app" data-event-schedule-app>
                <header class="event-schedule-app-header">
                    <div>
                        <p class="event-schedule-kicker mb-2">São Carlos / SP - 2027</p>
                        <h2 class="h2 fw-bold mb-2">IX ISKO Brasil</h2>
                        <p class="mb-0">Atividades e apresentações de trabalhos em uma agenda única.</p>
                    </div>
                    <span class="event-schedule-status"><span aria-hidden="true"></span>Programação em atualização</span>
                </header>

                <div class="event-schedule-app-content">
                    <div class="event-schedule-day-filter mb-4" role="group" aria-label="Filtrar agenda por dia">
                        <button class="event-schedule-day-button is-active" type="button" data-schedule-day="all" aria-pressed="true">Todos os dias</button>
                        <?php foreach ($scheduleDays as $day): ?>
                            <button class="event-schedule-day-button" type="button" data-schedule-day="<?= esc($day['date'], 'attr') ?>" aria-pressed="false">
                                <span><?= esc($day['shortLabel']) ?></span>
                                <small><?= esc($day['weekday']) ?></small>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <div class="event-schedule-type-filter mb-4" role="group" aria-label="Tipo de programação" data-pwa-only hidden>
                        <button class="event-schedule-type-button is-active" type="button" data-schedule-type="all" aria-pressed="true">
                            <i class="bi bi-list-check" aria-hidden="true"></i>Todas as atividades
                        </button>
                        <button class="event-schedule-type-button" type="button" data-schedule-type="presentations" aria-pressed="false">
                            <i class="bi bi-easel" aria-hidden="true"></i>Somente apresentações
                        </button>
                    </div>

                    <div class="row g-3 align-items-end event-schedule-search">
                        <div class="col-lg-7">
                            <label class="form-label fw-semibold" for="schedule-search">Buscar por autor, título ou sala</label>
                            <div class="input-group">
                                <span class="input-group-text" aria-hidden="true"><i class="bi bi-search"></i></span>
                                <input class="form-control" id="schedule-search" type="search" placeholder="Ex.: nome do autor, título ou sala" autocomplete="off" data-schedule-search>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <label class="form-label fw-semibold" for="schedule-room">Salas</label>
                            <select class="form-select" id="schedule-room" data-schedule-room>
                                <option value="all">Todas as salas</option>
                                <?php foreach ($scheduleRooms as $room): ?>
                                    <option value="<?= esc($room['id'], 'attr') ?>"><?= esc($room['title']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-lg-2">
                            <button class="btn event-schedule-reset w-100" type="button" data-schedule-reset>Limpar filtros</button>
                        </div>
                    </div>
                    <div class="event-schedule-results mt-4" id="apresentacao-trabalhos">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <h3 class="h5 fw-bold mb-0">Atividades e apresentações de trabalhos</h3>
                            <span class="event-schedule-result-count" aria-live="polite" data-schedule-summary>
                                <?= $scheduleActivities === [] ? 'Programação detalhada a divulgar' : count($scheduleActivities) . ' atividades na agenda' ?>
                            </span>
                        </div>

                        <div class="event-schedule-entry-list" data-schedule-entry-list>
                            <?php foreach ($scheduleActivities as $activityIndex => $activity): ?>
                                <?php
                                $activityRoom = $activity['room'] ?? '';
                                $activityAuthors = $activity['authors'] ?? [];
                                $activityAuthors = is_array($activityAuthors)
                                    ? implode(', ', $activityAuthors)
                                    : (is_string($activityAuthors) ? $activityAuthors : '');
                                $activityPresentations = $activity['presentations'] ?? [];
                                $activityDate = new DateTimeImmutable($activity['date']);
                                $timeLabel = $activity['timeLabel'] ?? '';
                                $startTime = $activity['startTime'] ?? '';
                                $endTime = $activity['endTime'] ?? '';
                                $isPresentationBlock = ($activity['title'] ?? '') === 'Apresentações'
                                    && ($activity['type'] ?? '') !== 'presentation';
                                $activityRooms = $isPresentationBlock
                                    ? array_column($scheduleRooms, 'id')
                                    : ($activityRoom !== '' ? [$activityRoom] : []);
                                $activityRoomNames = $isPresentationBlock
                                    ? array_column($scheduleRooms, 'title')
                                    : (isset($roomTitles[$activityRoom]) ? [$roomTitles[$activityRoom]] : []);
                                $presentationSearchParts = [];
                                foreach ($activityPresentations as $roomPresentations) {
                                    foreach ($roomPresentations as $presentation) {
                                        $presentationSearchParts[] = $presentation['title'] ?? '';
                                        $presentationAuthors = $presentation['authors'] ?? [];
                                        $presentationSearchParts[] = is_array($presentationAuthors)
                                            ? implode(', ', $presentationAuthors)
                                            : (is_string($presentationAuthors) ? $presentationAuthors : '');
                                    }
                                }
                                $presentationPanelId = 'schedule-presentation-panel-' . $activityIndex;
                                $presentationToggleId = 'schedule-presentation-toggle-' . $activityIndex;
                                $displayTime = $timeLabel !== ''
                                    ? $timeLabel
                                    : ($startTime !== '' ? $startTime : 'A divulgar');
                                $activityType = ($activity['type'] ?? '') === 'presentation'
                                    ? 'Apresentação de trabalho'
                                    : 'Atividade';
                                ?>
                                <article
                                    class="event-schedule-entry"
                                    data-schedule-entry
                                    data-date="<?= esc($activity['date'], 'attr') ?>"
                                    data-title="<?= esc($activity['title'], 'attr') ?>"
                                    data-is-presentation="<?= $isPresentationBlock || ($activity['type'] ?? '') === 'presentation' ? 'true' : 'false' ?>"
                                    data-authors="<?= esc($activityAuthors, 'attr') ?>"
                                    data-room="<?= esc($activityRoom, 'attr') ?>"
                                    data-rooms="<?= esc(implode(',', $activityRooms), 'attr') ?>"
                                    data-room-title="<?= esc($roomTitles[$activityRoom] ?? '', 'attr') ?>"
                                    data-room-titles="<?= esc(implode(', ', $activityRoomNames), 'attr') ?>"
                                    data-presentation-search="<?= esc(implode(' ', $presentationSearchParts), 'attr') ?>"
                                >
                                    <time class="event-schedule-time" datetime="<?= esc($activity['date'] . ($startTime !== '' ? 'T' . $startTime : ''), 'attr') ?>">
                                        <?= esc($displayTime) ?><?= $timeLabel === '' && $endTime !== '' ? '–' . esc($endTime) : '' ?>
                                    </time>
                                    <div class="event-schedule-entry-content">
                                        <time class="event-schedule-entry-date" datetime="<?= esc($activityDate->format('Y-m-d'), 'attr') ?>"><?= esc($activityDate->format('d/m/Y')) ?></time>
                                        <span class="event-schedule-entry-type"><?= esc($activityType) ?></span>
                                        <h4 class="h5 fw-bold mt-2 mb-1">
                                            <?php if ($isPresentationBlock): ?>
                                                <button
                                                    class="event-schedule-presentation-toggle"
                                                    type="button"
                                                    id="<?= esc($presentationToggleId, 'attr') ?>"
                                                    aria-expanded="false"
                                                    aria-controls="<?= esc($presentationPanelId, 'attr') ?>"
                                                    data-presentation-toggle
                                                >
                                                    <span><?= esc($activity['title']) ?></span>
                                                    <i class="bi bi-chevron-down" aria-hidden="true"></i>
                                                </button>
                                            <?php else: ?>
                                                <?= esc($activity['title']) ?>
                                            <?php endif; ?>
                                        </h4>
                                        <?php if ($isPresentationBlock): ?>
                                            <div
                                                class="event-schedule-presentation-panel"
                                                id="<?= esc($presentationPanelId, 'attr') ?>"
                                                role="region"
                                                aria-labelledby="<?= esc($presentationToggleId, 'attr') ?>"
                                                data-presentation-panel
                                                hidden
                                            >
                                                <div class="row g-2">
                                                    <?php foreach ($scheduleRooms as $room): ?>
                                                        <?php $roomPresentations = $activityPresentations[$room['id']] ?? []; ?>
                                                        <div class="col-md-4" data-presentation-room="<?= esc($room['id'], 'attr') ?>">
                                                            <section class="event-schedule-room-card h-100">
                                                                <h5 class="h6 fw-bold mb-2"><?= esc($room['title']) ?></h5>
                                                                <?php if ($roomPresentations !== []): ?>
                                                                    <?php foreach ($roomPresentations as $presentation): ?>
                                                                        <?php
                                                                        $presentationAuthors = $presentation['authors'] ?? [];
                                                                        $presentationAuthors = is_array($presentationAuthors)
                                                                            ? implode(', ', $presentationAuthors)
                                                                            : (is_string($presentationAuthors) ? $presentationAuthors : '');
                                                                        ?>
                                                                        <article class="event-schedule-room-presentation">
                                                                            <h6 class="small fw-semibold mb-1"><?= esc($presentation['title'] ?? '') ?></h6>
                                                                            <?php if ($presentationAuthors !== ''): ?>
                                                                                <p class="small text-secondary mb-0"><?= esc($presentationAuthors) ?></p>
                                                                            <?php endif; ?>
                                                                        </article>
                                                                    <?php endforeach; ?>
                                                                <?php else: ?>
                                                                    <p class="small text-secondary mb-0">Apresentações a divulgar.</p>
                                                                <?php endif; ?>
                                                            </section>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($activityAuthors !== ''): ?>
                                            <p class="event-schedule-authors mb-2"><?= esc($activityAuthors) ?></p>
                                        <?php endif; ?>
                                        <?php if (isset($roomTitles[$activityRoom])): ?>
                                            <span class="event-schedule-room"><?= esc($roomTitles[$activityRoom]) ?></span>
                                        <?php endif; ?>
                                        <?php if (! empty($activity['location'])): ?>
                                            <p class="text-secondary small mt-2 mb-0"><i class="bi bi-geo-alt me-1" aria-hidden="true"></i><?= esc($activity['location']) ?></p>
                                        <?php endif; ?>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>

                        <div class="event-schedule-empty" data-schedule-empty role="status" <?= $scheduleActivities === [] ? '' : 'hidden' ?>>
                            <span class="event-schedule-empty-icon" aria-hidden="true"><i class="bi bi-calendar2-week"></i></span>
                            <h4 class="h5 fw-bold mb-2" data-schedule-empty-title>A programação está sendo preparada</h4>
                            <p class="mb-0" data-schedule-empty-message>As atividades, horários, salas e apresentações com autores serão exibidos aqui assim que forem confirmados.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-4" id="agenda-app-links" aria-labelledby="agenda-app-links-heading" data-pwa-only hidden>
        <div class="container py-3">
            <h2 class="h3 fw-bold mb-3" id="agenda-app-links-heading">Acesse também</h2>
            <div class="d-flex flex-wrap gap-3">
                <a class="btn btn-outline-primary" href="https://isko.org.br/" target="_blank" rel="noopener noreferrer">
                    <i class="bi bi-box-arrow-up-right me-2" aria-hidden="true"></i>Site da ISKO Brasil
                </a>
                <a class="btn btn-outline-primary" href="<?= site_url('/') ?>">
                    <i class="bi bi-house me-2" aria-hidden="true"></i>Site do evento do IX ISKO Brasil
                </a>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light" aria-labelledby="agenda-news-heading" data-pwa-only hidden>
        <div class="container py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="section-label">Fique por dentro</span>
                    <h2 class="h2 fw-bold mt-2 mb-0" id="agenda-news-heading">Últimas notícias</h2>
                </div>
                <a class="btn btn-outline-primary" href="<?= site_url('noticias') ?>">Ver todas as notícias</a>
            </div>
            <div class="row g-4">
                <?php foreach ($eventNewsItems as $item): ?>
                    <div class="col-sm-6 col-lg-4">
                        <a class="event-news-list-link" href="<?= site_url('noticias/' . $item['slug']) ?>">
                            <article class="card event-news-list-card shadow-sm h-100">
                                <img class="card-img-top event-news-thumbnail" src="<?= base_url($item['image']) ?>" alt="">
                                <div class="card-body d-flex flex-column justify-content-center p-3">
                                    <h3 class="h4 fw-bold"><?= esc($item['title']) ?></h3>
                                    <p class="text-secondary mb-0"><?= esc($item['summary']) ?></p>
                                </div>
                            </article>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<script src="<?= base_url('assets/js/event-schedule.js') ?>" defer></script>

<?= view('components/footer') ?>
