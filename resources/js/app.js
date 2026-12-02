import './bootstrap';
import Chart from 'chart.js/auto';

document.addEventListener('alpine:init', () => {
    Alpine.store('sidebar', {
        collapsed: localStorage.getItem('sidebarCollapsed') === 'true',

        toggle() {
            this.collapsed = !this.collapsed;
            localStorage.setItem('sidebarCollapsed', this.collapsed);
        },
    });

    Alpine.data('libraryChart', (values, labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'], label = 'Peminjaman') => {
        let chart;

        return {
            init() {
                chart = new Chart(this.$refs.canvas, {
                    type: 'line',
                    data: {
                        labels,
                        datasets: [{
                            label,
                            data: values,
                            borderColor: '#297558',
                            backgroundColor: 'rgba(41, 117, 88, 0.10)',
                            pointBackgroundColor: '#ffffff',
                            pointRadius: 3,
                            pointHoverRadius: 5,
                            borderWidth: 2,
                            fill: true,
                            tension: 0.25,
                        }],
                    },
                    options: {
                        maintainAspectRatio: false,
                        animation: !window.matchMedia('(prefers-reduced-motion: reduce)').matches,
                        color: '#52665b',
                        font: { family: 'Onest, sans-serif' },
                        interaction: { mode: 'index', intersect: false },
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { grid: { display: false }, ticks: { maxRotation: 0 } },
                            y: {
                                beginAtZero: true,
                                suggestedMax: 4,
                                ticks: { precision: 0, maxTicksLimit: 5 },
                                grid: { color: '#e3e9e2' },
                                border: { display: false },
                            },
                        },
                    },
                });
            },

            destroy() {
                chart?.destroy();
            },
        };
    });
});
