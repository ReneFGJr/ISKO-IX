(() => {
    const app = document.querySelector('[data-event-schedule-app]');

    if (!app) {
        return;
    }

    const searchInput = app.querySelector('[data-schedule-search]');
    const roomFilter = app.querySelector('[data-schedule-room]');
    const dayButtons = Array.from(app.querySelectorAll('[data-schedule-day]'));
    const typeButtons = Array.from(app.querySelectorAll('[data-schedule-type]'));
    const presentationToggleButtons = Array.from(app.querySelectorAll('[data-presentation-toggle]'));
    const presentationRoomCards = Array.from(app.querySelectorAll('[data-presentation-room]'));
    const emptyState = app.querySelector('[data-schedule-empty]');
    const emptyTitle = app.querySelector('[data-schedule-empty-title]');
    const emptyMessage = app.querySelector('[data-schedule-empty-message]');
    const summary = app.querySelector('[data-schedule-summary]');
    const resetButton = app.querySelector('[data-schedule-reset]');
    let activeDay = 'all';
    let activeType = 'all';

    const normalize = (value) => value
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLocaleLowerCase('pt-BR')
        .trim();

    const filterEntries = () => {
        const entries = Array.from(app.querySelectorAll('[data-schedule-entry]'));
        const query = normalize(searchInput.value);
        const selectedRoom = roomFilter.value;
        let visibleCount = 0;

        app.dataset.activeDay = activeDay;

        entries.forEach((entry) => {
            const searchText = normalize([
                entry.dataset.title,
                entry.dataset.authors,
                entry.dataset.roomTitle,
                entry.dataset.roomTitles,
                entry.dataset.presentationSearch,
            ].join(' '));
            const matchesDay = activeDay === 'all' || entry.dataset.date === activeDay;
            const matchesType = activeType === 'all' || entry.dataset.isPresentation === 'true';
            const roomIds = (entry.dataset.rooms || entry.dataset.room || '')
                .split(',')
                .filter(Boolean);
            const matchesRoom = selectedRoom === 'all' || roomIds.includes(selectedRoom);
            const matchesQuery = query === '' || searchText.includes(query);
            const isVisible = matchesDay && matchesType && matchesRoom && matchesQuery;

            entry.hidden = !isVisible;

            if (isVisible) {
                visibleCount += 1;
            }
        });

        presentationRoomCards.forEach((roomCard) => {
            roomCard.hidden = selectedRoom !== 'all'
                && roomCard.dataset.presentationRoom !== selectedRoom;
        });

        if (entries.length === 0) {
            summary.textContent = 'Programação detalhada a divulgar';
            emptyTitle.textContent = 'A programação está sendo preparada';
            emptyMessage.textContent = 'As atividades, horários, salas e apresentações com autores serão exibidos aqui assim que forem confirmados.';
            emptyState.hidden = false;

            return;
        }

        summary.textContent = `${visibleCount} ${visibleCount === 1 ? 'atividade encontrada' : 'atividades encontradas'}`;
        emptyState.hidden = visibleCount > 0;

        if (visibleCount === 0) {
            emptyTitle.textContent = 'Nenhum resultado encontrado';
            emptyMessage.textContent = 'Tente outro termo de busca ou ajuste os filtros de dia e sala.';
        }
    };

    presentationToggleButtons.forEach((button) => {
        const entry = button.closest('[data-schedule-entry]');
        const panel = entry?.querySelector('[data-presentation-panel]');

        if (!panel) {
            console.error('Unable to find the room details for a presentation block.');

            return;
        }

        button.addEventListener('click', () => {
            const isExpanded = button.getAttribute('aria-expanded') === 'true';

            button.setAttribute('aria-expanded', String(!isExpanded));
            panel.hidden = isExpanded;
        });
    });

    dayButtons.forEach((button) => {
        button.addEventListener('click', () => {
            activeDay = button.dataset.scheduleDay;

            dayButtons.forEach((dayButton) => {
                const isActive = dayButton === button;

                dayButton.classList.toggle('is-active', isActive);
                dayButton.setAttribute('aria-pressed', String(isActive));
            });

            filterEntries();
        });
    });

    typeButtons.forEach((button) => {
        button.addEventListener('click', () => {
            activeType = button.dataset.scheduleType;

            typeButtons.forEach((typeButton) => {
                const isActive = typeButton === button;

                typeButton.classList.toggle('is-active', isActive);
                typeButton.setAttribute('aria-pressed', String(isActive));
            });

            filterEntries();
        });
    });

    searchInput.addEventListener('input', filterEntries);
    roomFilter.addEventListener('change', filterEntries);
    resetButton.addEventListener('click', () => {
        searchInput.value = '';
        roomFilter.value = 'all';
        activeDay = 'all';
        activeType = 'all';

        dayButtons.forEach((button) => {
            const isActive = button.dataset.scheduleDay === 'all';

            button.classList.toggle('is-active', isActive);
            button.setAttribute('aria-pressed', String(isActive));
        });

        typeButtons.forEach((button) => {
            const isActive = button.dataset.scheduleType === 'all';

            button.classList.toggle('is-active', isActive);
            button.setAttribute('aria-pressed', String(isActive));
        });

        filterEntries();
        searchInput.focus();
    });

    filterEntries();
})();
