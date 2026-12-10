/* ---------------------------------------------------------------------
 * Grafik Chart.js untuk halaman Statistik. Dimuat dinamis dari app.js hanya bila ada <canvas data-chart>.
 * Konfigurasi ringkas per kanvas (JSON di data-chart):
 *   { type: 'bar'|'doughnut'|'line', labels: [...], datasets: [{ label, data, backgroundColor }],
 *     stacked?: true, horizontal?: true }
 * Warna teks/garis mengikuti mode terang/gelap (kelas "dark" pada <html>) dan diperbarui saat tema diganti.
 * ------------------------------------------------------------------- */
import {
    ArcElement, BarController, BarElement, CategoryScale, Chart, DoughnutController, Legend,
    LinearScale, LineController, LineElement, PointElement, Tooltip,
} from 'chart.js';

Chart.register(ArcElement, BarController, BarElement, CategoryScale, DoughnutController, Legend,
    LinearScale, LineController, LineElement, PointElement, Tooltip);

const fmt = new Intl.NumberFormat('id-ID');

function palette() {
    const dark = document.documentElement.classList.contains('dark');
    return {
        text: dark ? '#d6deeb' : '#334155',
        muted: dark ? '#9aa8bf' : '#64748b',
        grid: dark ? 'rgba(148, 163, 184, .16)' : 'rgba(15, 23, 42, .08)',
        surface: dark ? '#111a2e' : '#ffffff',
    };
}

function build(canvas) {
    const cfg = JSON.parse(canvas.dataset.chart);
    const c = palette();
    const round = cfg.type === 'doughnut';

    const datasets = cfg.datasets.map((d) => ({
        borderRadius: round ? 0 : 4,
        borderWidth: round ? 3 : 0,
        borderColor: c.surface,
        maxBarThickness: 46,
        ...d,
    }));

    const axis = (stacked) => ({
        stacked: !!stacked,
        ticks: { color: c.muted, precision: 0, font: { family: 'Nunito Sans', size: 12 } },
        grid: { color: c.grid },
        border: { display: false },
    });

    return new Chart(canvas, {
        type: cfg.type,
        data: { labels: cfg.labels, datasets },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: cfg.horizontal ? 'y' : 'x',
            cutout: round ? '62%' : undefined,
            animation: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? false : { duration: 700 },
            plugins: {
                legend: {
                    display: round || datasets.length > 1,
                    position: round ? 'right' : 'bottom',
                    labels: { color: c.text, usePointStyle: true, pointStyle: 'circle', boxWidth: 8, padding: 14, font: { family: 'Nunito Sans', size: 13, weight: '600' } },
                },
                tooltip: {
                    callbacks: {
                        label(ctx) {
                            const v = ctx.parsed?.x !== undefined && cfg.horizontal ? ctx.parsed.x : (round ? ctx.parsed : ctx.parsed.y);
                            if (round) {
                                const sum = ctx.dataset.data.reduce((a, b) => a + Number(b), 0) || 1;
                                return ` ${ctx.label}: ${fmt.format(v)} (${(v / sum * 100).toFixed(1).replace('.', ',')}%)`;
                            }
                            return ` ${ctx.dataset.label}: ${fmt.format(v)}`;
                        },
                    },
                },
            },
            scales: round ? {} : { x: axis(cfg.stacked), y: axis(cfg.stacked) },
        },
    });
}

const charts = [...document.querySelectorAll('canvas[data-chart]')].map((el) => ({ el, chart: build(el) }));

// Bangun ulang saat mode terang/gelap diganti agar warna teks & garis sesuai
new MutationObserver(() => {
    charts.forEach((item) => { item.chart.destroy(); item.chart = build(item.el); });
}).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
