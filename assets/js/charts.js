/**
 * Chart.js Visualizations for Admin Dashboard & Quick Count
 */
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') return;

    // 1. Admin Dashboard Charts
    if (window.EVOTING_DASHBOARD_DATA) {
        const d = window.EVOTING_DASHBOARD_DATA;

        const partCtx = document.getElementById('participationChart');
        if (partCtx) {
            new Chart(partCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Sudah Memilih', 'Belum Memilih'],
                    datasets: [{
                        data: [d.sudahMemilih, d.belumMemilih],
                        backgroundColor: ['#059669', '#cbd5e1'],
                        borderWidth: 0,
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });
        }

        const classCtx = document.getElementById('classDistributionChart');
        if (classCtx && Array.isArray(d.kelasLabels) && d.kelasLabels.length > 0) {
            new Chart(classCtx, {
                type: 'bar',
                data: {
                    labels: d.kelasLabels,
                    datasets: [
                        {
                            label: 'Sudah Memilih',
                            data: d.kelasSudah,
                            backgroundColor: '#2563eb',
                            borderRadius: 6
                        },
                        {
                            label: 'Total Pemilih',
                            data: d.kelasTotal,
                            backgroundColor: '#cbd5e1',
                            borderRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 }
                        }
                    },
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });
        }
    }

    // 2. Quick Count Charts
    if (window.EVOTING_QUICKCOUNT_DATA) {
        const q = window.EVOTING_QUICKCOUNT_DATA;
        const palette = ['#0f2544', '#2563eb', '#059669', '#d97706', '#7c3aed', '#dc2626', '#0891b2'];
        const colors = q.labels.map(function (_, i) { return palette[i % palette.length]; });

        const barCtx = document.getElementById('quickCountBarChart');
        if (barCtx) {
            new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels: q.labels,
                    datasets: [{
                        label: 'Jumlah Suara',
                        data: q.votes,
                        backgroundColor: colors,
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 }
                        }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }

        const doughnutCtx = document.getElementById('quickCountDoughnutChart');
        if (doughnutCtx) {
            new Chart(doughnutCtx, {
                type: 'doughnut',
                data: {
                    labels: q.labels,
                    datasets: [{
                        data: q.votes,
                        backgroundColor: colors,
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '60%',
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });
        }
    }
});
