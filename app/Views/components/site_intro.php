<div class="site-intro" data-site-intro role="dialog" aria-modal="true" aria-labelledby="site-intro-title" tabindex="-1">
    <svg class="site-intro__hexagons" viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
        <polygon class="site-intro__hexagon" points="-70,143 -15,70 95,70 150,143 95,216 -15,216" stroke="#efa914" opacity=".14"/>
        <polygon class="site-intro__hexagon" points="-70,143 -15,70 95,70 150,143 95,216 -15,216" stroke="#52bda5" opacity=".12"/>
        <polygon class="site-intro__hexagon" points="-70,143 -15,70 95,70 150,143 95,216 -15,216" stroke="#faeac8" opacity=".14"/>
        <polygon class="site-intro__hexagon" points="-70,143 -15,70 95,70 150,143 95,216 -15,216" stroke="#f6d590" opacity=".12"/>
        <polygon class="site-intro__hexagon" points="-70,143 -15,70 95,70 150,143 95,216 -15,216" stroke="#d5eee8" opacity=".14"/>
        <polygon class="site-intro__hexagon" points="-70,143 -15,70 95,70 150,143 95,216 -15,216" stroke="#efa914" opacity=".12"/>
        <polygon class="site-intro__hexagon" points="-70,143 -15,70 95,70 150,143 95,216 -15,216" stroke="#52bda5" opacity=".14"/>
        <polygon class="site-intro__hexagon" points="-70,143 -15,70 95,70 150,143 95,216 -15,216" stroke="#faeac8" opacity=".12"/>
        <polygon class="site-intro__hexagon" points="-70,143 -15,70 95,70 150,143 95,216 -15,216" stroke="#f6d590" opacity=".14"/>
        <polygon class="site-intro__hexagon" points="-70,143 -15,70 95,70 150,143 95,216 -15,216" stroke="#d5eee8" opacity=".12"/>
        <polygon class="site-intro__hexagon" points="-70,143 -15,70 95,70 150,143 95,216 -15,216" stroke="#efa914" opacity=".14"/>
        <polygon class="site-intro__hexagon" points="-70,143 -15,70 95,70 150,143 95,216 -15,216" stroke="#52bda5" opacity=".12"/>
        <polygon class="site-intro__hexagon" points="-70,143 -15,70 95,70 150,143 95,216 -15,216" stroke="#faeac8" opacity=".14"/>
        <polygon class="site-intro__hexagon" points="-70,143 -15,70 95,70 150,143 95,216 -15,216" stroke="#f6d590" opacity=".12"/>
        <polygon class="site-intro__hexagon" points="-70,143 -15,70 95,70 150,143 95,216 -15,216" stroke="#d5eee8" opacity=".14"/>
        <polygon class="site-intro__hexagon" points="-70,143 -15,70 95,70 150,143 95,216 -15,216" stroke="#efa914" opacity=".12"/>
    </svg>

    <audio data-intro-audio preload="none" loop aria-hidden="true" tabindex="-1">
        <source src="<?= base_url('assets/audio/amazonas-forest-birdsong.mp3') ?>" type="audio/mpeg">
    </audio>

    <button class="site-intro__sound-button" type="button" data-intro-sound aria-pressed="false">
        <i class="bi bi-volume-up-fill" aria-hidden="true"></i>
        <span data-intro-sound-label>Ouvir som da floresta</span>
    </button>
    <p class="site-intro__audio-credit">
        <a href="https://commons.wikimedia.org/wiki/File:Microcerculus_marginatus_-_Scaly-brested_Wren_song;_Careiro,_Amazonas,_Brazil.mp3" target="_blank" rel="noopener noreferrer">Canto de Microcerculus marginatus, gravado no Amazonas por Hector Bottai</a>
        · <a href="https://creativecommons.org/licenses/by-sa/4.0/" target="_blank" rel="noopener noreferrer">CC BY-SA 4.0</a>
    </p>
    <span class="visually-hidden" data-intro-sound-status aria-live="polite"></span>

    <div class="site-intro__content">
        <h1 id="site-intro-title">Bem-vindo ao IX ISKO Brasil!</h1>
        <button class="site-intro__enter" type="button" data-intro-enter>CLIQUE AQUI</button>
    </div>

    <label class="site-intro__skip">
        <input type="checkbox" data-intro-skip>
        <span>não aparecer novamente ao entrar no site</span>
    </label>
</div>
<script src="<?= base_url('assets/js/site-intro.js') ?>" defer></script>
