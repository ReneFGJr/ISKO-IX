<?= view('components/header', ['title' => 'O Evento | IX ISKO Brasil 2027']) ?>

<main>
    <section class="page-hero py-5">
        <div class="container py-4">
            <span class="section-label">IX ISKO Brasil 2027</span>
            <h1 class="display-5 fw-bold mt-2 mb-3">O Evento</h1>
            <p class="lead mb-0 content-narrow">Conheça as principais informações para participar do encontro em São Carlos.</p>
        </div>
    </section>

    <section class="py-5" id="data-evento">
        <div class="container py-3">
            <div class="row align-items-center g-4">
                <div class="col-md-4"><div class="info-icon"><i class="bi bi-calendar-event" aria-hidden="true"></i></div></div>
                <div class="col-md-8">
                    <h2 class="fw-bold">Data do evento</h2>
                    <p class="event-date mb-0"><i class="bi bi-calendar-check me-2" aria-hidden="true"></i>Data: 23-25 jun. 2027 - São Carlos, SP</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light" id="local-evento">
        <div class="container py-3">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-5">
                    <span class="section-label">Local do evento</span>
                    <h2 class="fw-bold mt-2">Universidade Federal de São Carlos — UFSCar</h2>
                    <p class="text-secondary">Campus São Carlos<br>Rodovia Washington Luís, km 235<br>São Carlos, SP</p>
                    <a class="btn btn-primary" href="https://www.google.com/maps/search/?api=1&query=Universidade+Federal+de+S%C3%A3o+Carlos+UFSCar+Campus+S%C3%A3o+Carlos" target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-map me-2" aria-hidden="true"></i>Abrir no Google Maps
                    </a>
                    <div class="mt-2 small">
                        <a class="link-secondary link-offset-2 link-underline-opacity-50 link-underline-opacity-100-hover" href="https://www.ufscar.br/" target="_blank" rel="noopener noreferrer">Conheça a UFSCar<span class="visually-hidden"> (abre em nova aba)</span></a>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="map-wrapper shadow-sm">
                        <iframe
                            src="https://www.google.com/maps?q=Universidade%20Federal%20de%20S%C3%A3o%20Carlos%20UFSCar%20Campus%20S%C3%A3o%20Carlos&amp;output=embed"
                            title="Mapa da Universidade Federal de São Carlos, campus São Carlos"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?= view('components/travel_planner', ['travelPlanner' => $travelPlanner]) ?>

    <section class="py-5" id="hospedagens">
        <div class="container py-3">
            <h2 class="fw-bold">Hospedagens</h2>
            <p class="text-secondary content-narrow mb-0">Em breve, disponibilizaremos indicações de hotéis e outras opções de hospedagem próximas ao local do evento.</p>
        </div>
    </section>
</main>

<?= view('components/footer') ?>
