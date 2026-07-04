/**
 * UniLib Administrator Dashboard Charts Configuration
 * Initializes Chart.js line and doughnut panels using computed database stats.
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Line Chart: Borrowing Trends (Last 30 Days)
    const trendsCanvas = document.getElementById('chart-trends');
    if (trendsCanvas && window.borrowTrends) {
        const trendsCtx = trendsCanvas.getContext('2d');
        
        // Create glowing area gradient under line
        const areaGradient = trendsCtx.createLinearGradient(0, 0, 0, 240);
        areaGradient.addColorStop(0, 'rgba(245, 158, 11, 0.28)');
        areaGradient.addColorStop(1, 'rgba(245, 158, 11, 0.00)');
        
        new Chart(trendsCtx, {
            type: 'line',
            data: {
                labels: window.borrowTrends.labels || [],
                datasets: [{
                    label: 'Buku Dipinjam',
                    data: window.borrowTrends.values || [],
                    borderColor: '#F59E0B', // var(--blue)
                    backgroundColor: areaGradient,
                    fill: true,
                    tension: 0.38,
                    borderWidth: 3,
                    pointBackgroundColor: '#F59E0B',
                    pointBorderColor: '#0B0F1A',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 8,
                    pointHoverBorderWidth: 3,
                    pointHoverBackgroundColor: '#FFFFFF',
                    pointHoverBorderColor: '#F59E0B'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        padding: 12,
                        cornerRadius: 10,
                        backgroundColor: '#0F1222',
                        titleColor: '#FFFFFF',
                        bodyColor: 'rgba(255, 255, 255, 0.8)',
                        titleFont: { family: 'Sora, sans-serif', weight: 'bold', size: 12 },
                        bodyFont: { family: 'Inter, sans-serif', size: 12 },
                        borderColor: 'rgba(255, 255, 255, 0.1)',
                        borderWidth: 1
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: 'rgba(231, 233, 245, 0.5)',
                            font: {
                                family: 'Inter, sans-serif',
                                size: 10
                            }
                        }
                    },
                    y: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.03)',
                            drawBorder: false
                        },
                        ticks: {
                            color: 'rgba(231, 233, 245, 0.5)',
                            precision: 0,
                            font: {
                                family: 'Inter, sans-serif',
                                size: 10
                            }
                        }
                    }
                }
            }
        });
    }

    // 2. Doughnut Chart: Catalog Status Distribution
    const statusCanvas = document.getElementById('chart-status');
    if (statusCanvas && window.statusDistribution) {
        const statusCtx = statusCanvas.getContext('2d');
        
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Tersedia', 'Dipinjam', 'Terlambat'],
                datasets: [{
                    data: [
                        window.statusDistribution.available || 0,
                        window.statusDistribution.borrowed || 0,
                        window.statusDistribution.overdue || 0
                    ],
                    backgroundColor: [
                        '#10B981', // emerald
                        '#F59E0B', // blue -> amber
                        '#F43F5E'  // rose
                    ],
                    borderWidth: 4,
                    borderColor: '#0B0F1A', // matching theme card backgrounds
                    borderRadius: 6,
                    spacing: 4,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: 'rgba(231, 233, 245, 0.7)',
                            padding: 20,
                            font: {
                                family: 'Inter, sans-serif',
                                size: 11,
                                weight: 500
                            },
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        padding: 12,
                        cornerRadius: 10,
                        backgroundColor: '#0F1222',
                        titleColor: '#FFFFFF',
                        bodyColor: 'rgba(255, 255, 255, 0.8)',
                        titleFont: { family: 'Sora, sans-serif', weight: 'bold', size: 12 },
                        bodyFont: { family: 'Inter, sans-serif', size: 12 },
                        borderColor: 'rgba(255, 255, 255, 0.1)',
                        borderWidth: 1
                    }
                },
                cutout: '74%'
            }
        });
    }
});
