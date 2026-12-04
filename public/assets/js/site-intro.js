(() => {
    const intro = document.querySelector('[data-site-intro]');

    if (!intro) {
        return;
    }

    const currentUrl = new URL(window.location.href);

    if (currentUrl.searchParams.get('intro') === '1') {
        const secure = window.location.protocol === 'https:' ? '; Secure' : '';

        document.cookie = `isko_intro_skip=; Max-Age=0; Path=/; SameSite=Lax${secure}`;
        currentUrl.searchParams.delete('intro');
        window.history.replaceState({}, '', `${currentUrl.pathname}${currentUrl.search}${currentUrl.hash}`);
    }

    const enterButton = intro.querySelector('[data-intro-enter]');
    const skipCheckbox = intro.querySelector('[data-intro-skip]');
    const soundButton = intro.querySelector('[data-intro-sound]');
    const soundLabel = intro.querySelector('[data-intro-sound-label]');
    const soundStatus = intro.querySelector('[data-intro-sound-status]');
    const forestAudio = intro.querySelector('[data-intro-audio]');
    const cookieName = 'isko_intro_skip';
    let soundTransitionPending = false;

    if (!enterButton || !skipCheckbox || !soundButton || !soundLabel || !soundStatus || !forestAudio) {
        console.error('A introdução do site está sem um de seus controles necessários.');
        return;
    }

    forestAudio.volume = .35;

    const backgroundElements = Array.from(document.body.children)
        .filter((element) => element !== intro && element.tagName !== 'SCRIPT')
        .map((element) => ({ element, wasInert: element.inert }));

    backgroundElements.forEach(({ element }) => {
        element.inert = true;
    });

    document.body.classList.add('site-intro-open');
    intro.focus({ preventScroll: true });

    const focusableElements = Array.from(intro.querySelectorAll('button:not(:disabled), input:not(:disabled), a[href]'));

    intro.addEventListener('keydown', (event) => {
        if (event.key !== 'Tab' || focusableElements.length === 0) {
            return;
        }

        const firstElement = focusableElements[0];
        const lastElement = focusableElements[focusableElements.length - 1];

        if (event.shiftKey && document.activeElement === firstElement) {
            event.preventDefault();
            lastElement.focus();
        } else if (!event.shiftKey && document.activeElement === lastElement) {
            event.preventDefault();
            firstElement.focus();
        }
    });

    function saveSkipPreference(shouldSkip) {
        const maxAge = shouldSkip ? 315360000 : 0;
        const secure = window.location.protocol === 'https:' ? '; Secure' : '';

        document.cookie = `${cookieName}=${shouldSkip ? '1' : ''}; Max-Age=${maxAge}; Path=/; SameSite=Lax${secure}`;

        return !shouldSkip || document.cookie.split(';').some((cookie) => cookie.trim() === `${cookieName}=1`);
    }

    skipCheckbox.addEventListener('change', () => {
        if (!saveSkipPreference(skipCheckbox.checked)) {
            soundStatus.textContent = 'Não foi possível salvar essa preferência neste navegador.';
        }
    });

    function setSoundState(isPlaying) {
        soundButton.setAttribute('aria-pressed', String(isPlaying));
        soundButton.setAttribute('aria-label', isPlaying ? 'Pausar som ambiente' : 'Ativar gravação de sons da mata amazônica');
        soundLabel.textContent = isPlaying ? 'Pausar som ambiente' : 'Ouvir som da floresta';
    }

    function reportAudioError(error) {
        soundTransitionPending = false;
        soundButton.disabled = Boolean(forestAudio.error);
        setSoundState(false);
        soundStatus.textContent = 'Não foi possível reproduzir a gravação neste navegador.';
        console.error('Não foi possível reproduzir a gravação da mata.', error);
    }

    function playForestSound() {
        if (soundTransitionPending) {
            return;
        }

        soundTransitionPending = true;
        soundButton.disabled = true;

        let playback;

        try {
            playback = forestAudio.play();
        } catch (error) {
            reportAudioError(error);
            return;
        }

        Promise.resolve(playback)
            .then(() => {
                soundTransitionPending = false;
                soundButton.disabled = false;
                setSoundState(true);
                soundStatus.textContent = 'Gravação da mata amazônica ativada.';
            })
            .catch((error) => {
                soundTransitionPending = false;
                soundButton.disabled = false;
                setSoundState(false);

                if (error.name === 'NotAllowedError') {
                    soundStatus.textContent = 'A reprodução automática foi bloqueada. Use o botão para ouvir a gravação.';
                    return;
                }

                reportAudioError(error);
            });
    }

    forestAudio.addEventListener('error', () => {
        reportAudioError(forestAudio.error || new Error('Falha ao carregar o arquivo de áudio.'));
    });
    forestAudio.addEventListener('pause', () => setSoundState(false));

    soundButton.addEventListener('click', () => {
        if (forestAudio.paused) {
            playForestSound();
            return;
        }

        forestAudio.pause();
        setSoundState(false);
        soundStatus.textContent = 'Gravação da mata amazônica pausada.';
    });

    playForestSound();

    const hexagonSvg = intro.querySelector('.site-intro__hexagons');
    const hexagons = Array.from(intro.querySelectorAll('.site-intro__hexagon'));
    const reducedMotionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');
    const hexagonAnimations = new Map();
    let resizeFrame;

    function randomBetween(minimum, maximum) {
        return minimum + Math.random() * (maximum - minimum);
    }

    function randomPoint(angle, halfWidth, halfHeight) {
        const radiusX = halfWidth + randomBetween(-window.innerWidth / 2, window.innerWidth / 2);
        const radiusY = halfHeight + randomBetween(-window.innerHeight / 2, window.innerHeight / 2);

        return {
            x: window.innerWidth / 2 + Math.cos(angle) * radiusX,
            y: window.innerHeight / 2 + Math.sin(angle) * radiusY,
        };
    }

    function transformAt(point, centerX, centerY, scale, rotation) {
        const offsetX = (point.x - centerX) / scale;
        const offsetY = (point.y - centerY) / scale;

        return `translate3d(${offsetX}px, ${offsetY}px, 0) rotate(${rotation}deg) scale(12.5)`;
    }

    function positionGiantHexagons() {
        const viewBox = hexagonSvg.viewBox.baseVal;
        const scale = Math.max(window.innerWidth / viewBox.width, window.innerHeight / viewBox.height);
        const svgOffsetX = (window.innerWidth - viewBox.width * scale) / 2;
        const svgOffsetY = (window.innerHeight - viewBox.height * scale) / 2;

        hexagonAnimations.forEach((animation) => animation.cancel());
        hexagonAnimations.clear();

        hexagons.forEach((hexagon, index) => {
            const bounds = hexagon.getBBox();
            const centerX = svgOffsetX + (bounds.x + bounds.width / 2) * scale;
            const centerY = svgOffsetY + (bounds.y + bounds.height / 2) * scale;
            const halfWidth = bounds.width * scale * 6.25;
            const halfHeight = bounds.height * scale * 6.25;
            const startAngle = (Math.PI * 2 * index) / hexagons.length + randomBetween(-.25, .25);
            const direction = Math.random() < .5 ? -1 : 1;
            const path = [randomPoint(startAngle, halfWidth, halfHeight)];

            for (let step = 1; step <= 3; step += 1) {
                const angle = startAngle + direction * (step * Math.PI / 2 + randomBetween(-.45, .45));
                path.push(randomPoint(angle, halfWidth, halfHeight));
            }

            path.push(path[0]);
            const rotations = path.map((_, pathIndex) => (
                pathIndex === 0 || pathIndex === path.length - 1
                    ? randomBetween(-4, 4)
                    : randomBetween(-10, 10)
            ));

            hexagon.style.setProperty('--hex-offset-x', `${(path[0].x - centerX) / scale}px`);
            hexagon.style.setProperty('--hex-offset-y', `${(path[0].y - centerY) / scale}px`);

            if (reducedMotionPreference.matches || typeof hexagon.animate !== 'function') {
                return;
            }

            const keyframes = path.map((point, pathIndex) => ({
                offset: pathIndex / (path.length - 1),
                transform: transformAt(point, centerX, centerY, scale, rotations[pathIndex]),
            }));
            const animation = hexagon.animate(keyframes, {
                duration: randomBetween(48000, 96000),
                iterations: Infinity,
                easing: 'ease-in-out',
            });

            hexagonAnimations.set(hexagon, animation);
        });
    }

    positionGiantHexagons();

    function handleHexagonResize() {
        if (resizeFrame) {
            window.cancelAnimationFrame(resizeFrame);
        }

        resizeFrame = window.requestAnimationFrame(() => {
            resizeFrame = undefined;
            positionGiantHexagons();
        });
    }

    window.addEventListener('resize', handleHexagonResize);
    reducedMotionPreference.addEventListener('change', positionGiantHexagons);

    function closeIntro() {
        if (skipCheckbox.checked && !saveSkipPreference(true)) {
            soundStatus.textContent = 'Não foi possível salvar essa preferência neste navegador.';
        } else if (!skipCheckbox.checked) {
            saveSkipPreference(false);
        }

        intro.classList.add('site-intro--leaving');
        forestAudio.pause();
        window.removeEventListener('resize', handleHexagonResize);
        reducedMotionPreference.removeEventListener('change', positionGiantHexagons);

        if (resizeFrame) {
            window.cancelAnimationFrame(resizeFrame);
        }

        hexagonAnimations.forEach((animation) => animation.cancel());
        hexagonAnimations.clear();

        const fadeDuration = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 450;

        window.setTimeout(() => {
            intro.remove();
            document.body.classList.remove('site-intro-open');
            backgroundElements.forEach(({ element, wasInert }) => {
                element.inert = wasInert;
            });

            const pageHeading = document.querySelector('.hero h1');

            if (pageHeading) {
                pageHeading.tabIndex = -1;
                pageHeading.focus({ preventScroll: true });
            }
        }, fadeDuration);
    }

    enterButton.addEventListener('click', closeIntro);
})();
