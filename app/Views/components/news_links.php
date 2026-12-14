<div class="d-flex flex-wrap gap-3">
    <?php foreach ($links as $index => $link): ?>
        <a class="btn <?= $index === 0 ? 'btn-primary' : 'btn-outline-secondary' ?> btn-lg px-4" href="<?= esc(site_url($link['path']), 'attr') ?>"><?= esc($link['label']) ?></a>
    <?php endforeach; ?>
</div>
