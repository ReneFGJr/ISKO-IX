<?php
$visibleGroups = array_filter(
    $institutionGroups ?? [],
    static fn (array $group): bool => ! empty($group['institutions'])
);
?>

<?php if ($visibleGroups !== []): ?>
    <section class="institutions py-5" id="instituicoes" aria-labelledby="institutions-title">
        <div class="container py-4">
            <div class="text-center mb-5">
                <p class="section-label mb-2">Institucional</p>
                <h2 class="fw-bold mb-0" id="institutions-title">Realização, Organização, Apoio e Patrocínio</h2>
            </div>

            <?php foreach ($visibleGroups as $groupKey => $group): ?>
                <div class="institution-group institution-group--<?= esc($groupKey, 'attr') ?>">
                    <h3 class="institution-group-title"><?= esc($group['label']) ?></h3>
                    <div class="institution-grid">
                        <?php foreach ($group['institutions'] as $institution): ?>
                            <?php
                            $logo = base_url($institution['logo']);
                            $name = $institution['name'];
                            $url = $institution['url'] ?? null;
                            ?>
                            <div class="institution-item">
                                <?php if ($url !== null && $url !== ''): ?>
                                    <a class="institution-link" href="<?= esc($url, 'attr') ?>" target="_blank" rel="noopener noreferrer" aria-label="Visitar o site de <?= esc($name, 'attr') ?> (abre em nova aba)">
                                <?php else: ?>
                                    <div class="institution-logo">
                                <?php endif; ?>

                                <img src="<?= esc($logo, 'attr') ?>" alt="<?= esc($name, 'attr') ?>" loading="lazy">

                                <?php if ($url !== null && $url !== ''): ?>
                                    </a>
                                <?php else: ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (! empty($institution['sponsorshipLevel'])): ?>
                                    <span class="institution-level"><?= esc($institution['sponsorshipLevel']) ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
