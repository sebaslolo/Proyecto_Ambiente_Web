(() => {
    'use strict';
    const monthlyCanvas = document.getElementById('reservationsMonthlyChart');
    const statusCanvas = document.getElementById('reservationsStatusChart');
    const incomeCanvas = document.getElementById('incomeTypeChart');
    const plantillaActividad = document.querySelector('template[data-bucle="actividad"]');
    const plantillaReserva = document.querySelector('template[data-bucle="reservacion"]');
    const palette = ['#006f68', '#2e8f84', '#72bfb2', '#e6a23c', '#4f73c8', '#8a65b7', '#d96857'];
    const normaliseSeries = (series) => {
        const labels = Array.isArray(series?.labels) ? series.labels : [];
        const values = Array.isArray(series?.values) ? series.values : [];
        return labels.map((label, index) => ({ label: String(label ?? ''), value: Number(values[index]) })).filter((entry) => entry.label && Number.isFinite(entry.value));
    };
    const destroyExistingChart = (canvas) => { if (typeof window.Chart?.getChart === 'function') window.Chart.getChart(canvas)?.destroy(); };
    const grafico = (canvas, serie, type) => {
        const entries = normaliseSeries(serie);
        if (!entries.length || typeof window.Chart !== 'function') return;
        destroyExistingChart(canvas);
        new window.Chart(canvas, {
            type,
            data: { labels: entries.map((e) => e.label), datasets: [{ label: type === 'bar' ? 'Monto confirmado (CRC)' : 'Reservaciones', data: entries.map((e) => e.value), backgroundColor: type === 'line' ? 'rgba(0,111,104,.16)' : palette, borderColor: type === 'line' ? '#006f68' : '#f8fcfb', borderWidth: type === 'line' ? 3 : 2, tension: .36, fill: type === 'line', pointBackgroundColor: '#ffffff' }] },
            options: { responsive: true, maintainAspectRatio: false, ...(type === 'doughnut' ? { cutout: '67%' } : { scales: { y: { beginAtZero: true, ticks: { precision: 0, callback: (v) => type === 'bar' ? Utilidades.moneda(v) : v } }, x: { grid: { display: false } } } }), plugins: { legend: { display: type === 'doughnut', position: 'bottom' }, tooltip: { callbacks: { label: (context) => type === 'bar' ? Utilidades.moneda(context.parsed.y) : String(type === 'doughnut' ? context.parsed : context.parsed.y) } } } }
        });
    };
    const mostrarDashboard = () => {
        const actividades = Datos.listar('actividades');
        const reservaciones = Datos.listar('reservaciones');
        const proximas = actividades.filter((a) => a.estado === 'Activo' && new Date(a.fechaHoraInicio) > new Date()).sort((a, b) => new Date(a.fechaHoraInicio) - new Date(b.fechaHoraInicio));
        const indicadores = document.querySelectorAll('.dashboard-kpi-copy strong');
        const valores = [pagina.registros.totalUsuarios, proximas.length, reservaciones.length, Utilidades.moneda(reservaciones.filter((r) => r.estado !== 'Cancelada').reduce((s, r) => s + Number(r.montoTotal), 0))];
        indicadores.forEach((n, i) => { n.innerText = valores[i]; });
        const colaboradores = Datos.listar('guias').filter((u) => u.estado === 'Activo' && u.estadoGuia === 'Activo');
        const ocupados = new Set(Datos.listar('asignaciones').filter((a) => a.estado === 'Activo' && proximas.some((p) => p.idActividad === a.idActividad)).map((a) => a.idColaborador));
        const disponibles = colaboradores.filter((u) => u.disponibilidad && !ocupados.has(u.idUsuario)).length;
        document.querySelector('.dashboard-guide-content strong > span').textContent = disponibles;
        document.querySelector('.dashboard-guide-content small span').textContent = colaboradores.length;
        const meter = document.querySelector('.dashboard-guide-meter');
        meter.setAttribute('aria-valuenow', disponibles); meter.setAttribute('aria-valuemax', colaboradores.length);
        meter.querySelector('span').style.width = (colaboradores.length ? disponibles / colaboradores.length * 100 : 0) + '%';
        const panels = document.querySelectorAll('.dashboard-list-panel');
        const lista = document.querySelector('.dashboard-activity-list'); lista.innerHTML = ''; lista.hidden = !proximas.length;
        panels[0].querySelector('.dashboard-empty-state').hidden = proximas.length > 0;
        proximas.slice(0, 5).forEach((a) => {
            const item = Utilidades.clonar(plantillaActividad);
            item.href = BASE_URL + '/adminActivity/index?editar=' + a.idActividad + '#formActividad';
            item.querySelector('.dashboard-activity-date').textContent = new Date(a.fechaHoraInicio).toLocaleDateString('es-CR', { timeZone: 'America/Costa_Rica', day: '2-digit', month: 'short' });
            item.querySelector('strong').textContent = a.nombreActividad; item.querySelector('small').textContent = Utilidades.fechaHora(a.fechaHoraInicio);
            item.querySelector('.dashboard-activity-cupo span').textContent = Datos.cuposDisponibles(a.idActividad); lista.append(item);
        });
        const tbody = panels[1].querySelector('tbody'); tbody.innerHTML = '';
        const recientes = [...reservaciones].sort((a, b) => new Date(b.fechaReservacion) - new Date(a.fechaReservacion)).slice(0, 5);
        panels[1].querySelector('.table-responsive').hidden = !recientes.length; panels[1].querySelector('.dashboard-empty-state').hidden = recientes.length > 0;
        recientes.forEach((r) => {
            const fila = Utilidades.clonar(plantillaReserva); const u = r;
            fila.querySelector('td strong').textContent = u ? u.nombre + ' ' + u.apellidoPaterno : 'Sin usuario';
            fila.querySelector('td small').textContent = Utilidades.fechaHora(r.fechaReservacion);
            fila.querySelectorAll('td')[1].textContent = Utilidades.moneda(r.montoTotal);
            const estado = fila.querySelector('.dashboard-status'); estado.textContent = r.estado; estado.classList.toggle('dashboard-status--success', r.estado === 'Confirmada');
            fila.querySelector('a').href = BASE_URL + '/reservation/show/' + r.idReservacion; tbody.append(fila);
        });
        const agrupadas = {};
        reservaciones.filter((r) => r.fechaReservacion).forEach((r) => { const key = new Intl.DateTimeFormat('sv-SE', { timeZone: 'America/Costa_Rica', year: 'numeric', month: '2-digit' }).format(new Date(r.fechaReservacion)); agrupadas[key] = (agrupadas[key] || 0) + 1; });
        const meses = Object.keys(agrupadas).sort();
        const estados = [...new Set(reservaciones.map((r) => r.estado))];
        const ingresos = new Map(Datos.listar('importes').map((fila) => [fila.tipo, fila.monto]));
        document.querySelectorAll('.dashboard-chart-panel').forEach((p) => { p.querySelector('.dashboard-chart-wrap').hidden = !reservaciones.length; p.querySelector('.dashboard-empty-state').hidden = reservaciones.length > 0; });
        const tipos = Array.from(ingresos.keys());
        incomeCanvas.parentElement.hidden = !tipos.length; document.getElementById('sinIngresos').hidden = tipos.length > 0;
        const sinCDN = typeof window.Chart !== 'function';
        document.getElementById('graficosNoDisponibles').hidden = !sinCDN;
        if (!sinCDN) {
            grafico(monthlyCanvas, { labels: meses, values: meses.map((m) => agrupadas[m]) }, 'line');
            grafico(statusCanvas, { labels: estados, values: estados.map((e) => reservaciones.filter((r) => r.estado === e).length) }, 'doughnut');
            grafico(incomeCanvas, { labels: tipos, values: tipos.map((t) => ingresos.get(t)) }, 'bar');
        }
    };
    document.addEventListener('DOMContentLoaded', mostrarDashboard);
})();
