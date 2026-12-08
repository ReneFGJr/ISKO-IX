(() => {
    const isStandalone = window.matchMedia('(display-mode: standalone)').matches
        || navigator.standalone === true;
    document.body.classList.toggle('pwa-app', isStandalone);
    document.querySelectorAll('[data-pwa-only]').forEach((section) => {
        section.hidden = !isStandalone;
    });
    document.querySelectorAll('[data-site-only]').forEach((section) => {
        section.hidden = isStandalone;
    });

    const news = document.querySelector('[data-app-news-url]');
    if (isStandalone && news) {
        let refreshingNews = false;
        const refreshNews = async () => {
            if (document.hidden || refreshingNews) {
                return;
            }

            refreshingNews = true;
            try {
                const response = await fetch(news.dataset.appNewsUrl, {cache: 'no-store', redirect: 'error'});
                if (!response.ok) {
                    return;
                }
                const cards = await response.text();
                if (cards.trim() !== news.innerHTML.trim() && !news.contains(document.activeElement)) {
                    news.innerHTML = cards;
                }
            } catch {
                // Keep the news already displayed and retry on the next refresh.
            } finally {
                refreshingNews = false;
            }
        };

        refreshNews();
        document.addEventListener('visibilitychange', refreshNews);
        window.addEventListener('pageshow', refreshNews);
        window.addEventListener('online', refreshNews);
        window.setInterval(refreshNews, 60_000);
    }

    const manifestLink = document.querySelector('link[rel="manifest"]');

    if ('serviceWorker' in navigator && manifestLink) {
        const manifestUrl = new URL(manifestLink.href);
        const serviceWorkerUrl = new URL('service-worker.js', manifestUrl).href;

        navigator.serviceWorker.register(serviceWorkerUrl, {
            scope: new URL('.', serviceWorkerUrl).pathname,
            updateViaCache: 'none',
        }).then((registration) => {
            registration.update().catch((error) => {
                console.error('Unable to check for ISKO Brasil PWA updates.', error);
            });
        }).catch((error) => {
            console.error('Unable to register the ISKO Brasil PWA service worker.', error);
        });
    }

    const installButton = document.querySelector('[data-pwa-install]');
    const installHelp = document.querySelector('[data-pwa-install-help]');

    if (!installButton || !installHelp) {
        return;
    }

    const isAppleMobile = /iPhone|iPad|iPod/.test(navigator.userAgent)
        || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    let installPrompt = null;

    if (isStandalone) {
        installButton.hidden = true;
        installHelp.textContent = 'O app já está instalado neste dispositivo.';

        return;
    }

    window.addEventListener('beforeinstallprompt', (event) => {
        event.preventDefault();
        installPrompt = event;
    });

    installButton.addEventListener('click', async () => {
        if (!installPrompt) {
            installHelp.textContent = isAppleMobile
                ? 'No iPhone ou iPad, toque em Compartilhar no Safari e escolha “Adicionar à Tela de Início”.'
                : 'No menu do navegador, escolha “Instalar app” ou “Adicionar à tela inicial”.';

            return;
        }

        const prompt = installPrompt;
        installPrompt = null;

        try {
            await prompt.prompt();
            const choice = await prompt.userChoice;
            installHelp.textContent = choice.outcome === 'accepted'
                ? 'Instalação iniciada. A programação mais recente será carregada ao abrir o app com internet.'
                : 'Instalação cancelada. Você pode tentar novamente pelo navegador.';
        } catch (error) {
            console.error('Unable to start the ISKO Brasil PWA installation.', error);
            installHelp.textContent = 'Não foi possível iniciar a instalação. Use o menu do navegador para adicionar o app.';
        }
    });

    window.addEventListener('appinstalled', () => {
        installButton.hidden = true;
        installHelp.textContent = 'O app foi instalado. A programação mais recente será carregada ao abrir com internet.';
    });
})();
