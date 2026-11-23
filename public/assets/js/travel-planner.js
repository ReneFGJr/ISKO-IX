(() => {
    'use strict';

    const root = document.querySelector('.travel-planner');
    if (!root) return;

    const regions = {
        'Norte': [['AC', 'Acre'], ['AP', 'Amapá'], ['AM', 'Amazonas'], ['PA', 'Pará'], ['RO', 'Rondônia'], ['RR', 'Roraima'], ['TO', 'Tocantins']],
        'Nordeste': [['AL', 'Alagoas'], ['BA', 'Bahia'], ['CE', 'Ceará'], ['MA', 'Maranhão'], ['PB', 'Paraíba'], ['PE', 'Pernambuco'], ['PI', 'Piauí'], ['RN', 'Rio Grande do Norte'], ['SE', 'Sergipe']],
        'Centro-Oeste': [['DF', 'Distrito Federal'], ['GO', 'Goiás'], ['MT', 'Mato Grosso'], ['MS', 'Mato Grosso do Sul']],
        'Sudeste': [['ES', 'Espírito Santo'], ['MG', 'Minas Gerais'], ['RJ', 'Rio de Janeiro'], ['SP', 'São Paulo']],
        'Sul': [['PR', 'Paraná'], ['RS', 'Rio Grande do Sul'], ['SC', 'Santa Catarina']],
    };
    const guidance = {
        'Norte': 'Compare conexões aéreas para Campinas/Viracopos e Guarulhos. Avalie o trecho terrestre de cada aeroporto até a UFSCar.',
        'Nordeste': 'Pesquise voos para Campinas/Viracopos e Guarulhos. Congonhas ou Ribeirão Preto podem ser alternativas quando houver itinerários convenientes.',
        'Centro-Oeste': 'Compare voos para Campinas, Guarulhos, Congonhas e Ribeirão Preto, além de alternativas rodoviárias.',
        'Sudeste': 'Avalie primeiro ônibus ou carro. Para origens mais distantes, compare voos para Campinas, Congonhas e outros aeroportos pertinentes.',
        'Sul': 'Compare voos para Campinas/Viracopos e Congonhas e considere transporte terrestre quando competitivo.',
    };
    const $ = (selector) => root.querySelector(selector);
    const region = $('#origin-region');
    const state = $('#origin-state');
    const city = $('#origin-city');
    const cityOptions = $('#city-options');
    const cityStatus = $('#city-status');
    const recommendation = $('#travel-recommendation');
    const itinerary = $('#itinerary');
    const money = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' });
    let lastCost = { total: 0, perPerson: 0, participants: 1, text: '' };

    region.addEventListener('change', () => {
        state.innerHTML = '<option value="">Selecione</option>';
        (regions[region.value] || []).forEach(([uf, name]) => state.add(new Option(name, uf)));
        state.disabled = !region.value;
        city.value = '';
        city.disabled = true;
        city.placeholder = 'Selecione primeiro o estado';
        cityOptions.innerHTML = '';
    });

    state.addEventListener('change', async () => {
        city.value = '';
        cityOptions.innerHTML = '';
        city.disabled = true;
        if (!state.value) return;
        cityStatus.textContent = 'Carregando municípios do IBGE…';
        try {
            const response = await fetch(`${root.dataset.ibgeBase}/estados/${encodeURIComponent(state.value)}/municipios?orderBy=nome`, { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error('Resposta indisponível');
            const municipalities = await response.json();
            municipalities.forEach(({ nome }) => cityOptions.append(new Option(nome, nome)));
            city.disabled = false;
            city.placeholder = 'Digite ou selecione a cidade';
            cityStatus.textContent = `${municipalities.length} municípios disponíveis.`;
        } catch (error) {
            city.disabled = false;
            city.placeholder = 'Digite manualmente sua cidade';
            cityStatus.textContent = 'Não foi possível consultar o IBGE. Digite a cidade manualmente.';
        }
    });

    const updateItinerary = () => {
        const origin = city.value && state.value ? `${city.value} — ${state.value}` : 'Origem ainda não selecionada';
        itinerary.innerHTML = `<strong>${escapeHtml(origin)} → UFSCar, Campus São Carlos</strong><p class="mb-1 mt-2">${escapeHtml(guidance[region.value] || 'Consulte as modalidades e rotas disponíveis.')}</p><p class="mb-0">Estimativa atual: ${money.format(lastCost.total)} no total; ${money.format(lastCost.perPerson)} por pessoa (${lastCost.participants} participante(s)). Valores de transporte não consultados dependem dos fornecedores.</p>`;
    };

    $('#find-options').addEventListener('click', () => {
        if (!region.value || !state.value || !city.value.trim()) {
            cityStatus.textContent = 'Selecione região e estado e informe a cidade de origem.';
            return;
        }
        recommendation.innerHTML = `<strong>Orientação inicial para ${escapeHtml(city.value)} — ${escapeHtml(state.value)}:</strong> ${escapeHtml(guidance[region.value])} Compare disponibilidade, duração e preços diretamente nos serviços indicados; nenhuma modalidade foi classificada como melhor sem dados atuais.`;
        updateItinerary();
        recommendation.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });

    const number = (id) => Math.max(0, Number($(id).value) || 0);
    const setMoney = (id, value) => { $(id).textContent = money.format(value); };
    const calculate = () => {
        const capacity = Math.max(1, number('#vehicle-capacity'));
        const participants = Math.min(capacity, Math.max(1, Math.floor(number('#participants'))));
        $('#participants').value = String(participants);
        $('#participants').max = String(capacity);
        const days = Math.max(1, Math.ceil(number('#rental-days')));
        const rent = number('#daily-rate') * days;
        const tripMultiplier = number('#trip-type') || 1;
        let distance = number('#road-distance') * tripMultiplier + number('#local-distance');
        if ($('#include-local').checked) distance += number('#hotel-distance') * 2 * number('#event-days') * number('#daily-round-trips');
        const efficiency = number('#fuel-efficiency');
        const fuel = efficiency > 0 ? (distance / efficiency) * number('#fuel-price') : 0;
        const tolls = number('#tolls');
        const fees = number('#insurance') + number('#fees') + number('#one-way-fee');
        const parking = number('#parking');
        const additional = number('#other-costs');
        const total = rent + fuel + tolls + fees + parking + additional;
        const perPerson = total / participants;
        setMoney('#rent-cost', rent); setMoney('#fuel-cost', fuel); setMoney('#toll-cost', tolls); setMoney('#fee-cost', fees); setMoney('#parking-cost', parking); setMoney('#additional-cost', additional); setMoney('#total-cost', total); setMoney('#per-person-cost', perPerson);
        $('#rental-comparison').textContent = total ? `${money.format(total)} (${money.format(perPerson)}/pessoa)` : 'Conforme simulação';
        const table = $('#group-comparison'); table.innerHTML = '';
        for (let people = 1; people <= capacity; people += 1) table.insertAdjacentHTML('beforeend', `<tr><td>${people}</td><td>${money.format(total / people)}</td></tr>`);
        lastCost = { total, perPerson, participants, text: `Aluguel: ${money.format(rent)}; combustível: ${money.format(fuel)}; pedágios: ${money.format(tolls)}; seguros e taxas: ${money.format(fees)}; estacionamento: ${money.format(parking)}; adicionais: ${money.format(additional)}; total: ${money.format(total)}; ${participants} participante(s); por pessoa: ${money.format(perPerson)}.` };
        updateItinerary();
        return lastCost;
    };

    $('#cost-form').addEventListener('submit', (event) => { event.preventDefault(); calculate(); $('#cost-status').textContent = 'Estimativa recalculada.'; });
    root.querySelectorAll('.cost-input, #rental-days, #trip-type, #vehicle-capacity, #participants').forEach((input) => input.addEventListener('input', calculate));
    $('#vehicle-capacity').addEventListener('change', calculate);
    $('#include-local').addEventListener('change', (event) => { $('.local-fields').hidden = !event.target.checked; calculate(); });
    $('#pickup-at').addEventListener('change', calculateDays);
    $('#return-at').addEventListener('change', calculateDays);
    function calculateDays() { const start = new Date($('#pickup-at').value); const end = new Date($('#return-at').value); if (!Number.isNaN(start.valueOf()) && !Number.isNaN(end.valueOf()) && end > start) { $('#rental-days').value = String(Math.max(1, Math.ceil((end - start) / 86400000))); calculate(); } }

    $('#clear-cost').addEventListener('click', () => { $('#cost-form').reset(); $('.local-fields').hidden = true; calculate(); $('#cost-status').textContent = 'Simulação limpa.'; });
    const copyText = async (text, status) => { try { await navigator.clipboard.writeText(text); status.textContent = 'Conteúdo copiado.'; } catch (error) { status.textContent = 'Não foi possível copiar automaticamente. Selecione o texto e copie manualmente.'; } };
    $('#copy-cost').addEventListener('click', () => copyText(calculate().text, $('#cost-status')));
    $('#copy-itinerary').addEventListener('click', () => copyText(itinerary.textContent.trim(), $('#cost-status')));
    $('#print-itinerary').addEventListener('click', () => window.print());
    $('#restart-planner').addEventListener('click', () => { region.value = ''; region.dispatchEvent(new Event('change')); $('#cost-form').reset(); $('.local-fields').hidden = true; calculate(); recommendation.textContent = 'Selecione sua origem para receber orientações iniciais. As recomendações não representam disponibilidade, preço ou duração em tempo real.'; itinerary.textContent = 'Selecione sua origem e calcule os custos desejados para montar o roteiro.'; root.scrollIntoView({ behavior: 'smooth' }); });
    $('#hotel-map').addEventListener('click', () => { const origin = $('#hotel-address').value.trim(); if (!origin) { $('#hotel-address').focus(); return; } window.open(`https://www.google.com/maps/dir/?api=1&origin=${encodeURIComponent(origin)}&destination=${encodeURIComponent('UFSCar Campus São Carlos')}`, '_blank', 'noopener,noreferrer'); });
    $('#rental-origin').addEventListener('change', (event) => { $('#rental-other-origin').disabled = event.target.value !== 'other'; });

    function escapeHtml(value) { const element = document.createElement('span'); element.textContent = value; return element.innerHTML; }
    calculate();
})();
