if (document.querySelector('#admin-dashboard')){
    const canvas = document.querySelector('#admin-reports-chart');
    const chartData = JSON.parse(document.querySelector('#admin-chart-data').textContent);

    if (typeof Chart === 'undefined'){
        canvas.hidden = true;
        document.querySelector('#admin-chart-unavailable').classList.remove('hidden');
    }
    else{
        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: chartData.labels,
                datasets: [{
                    label: 'New reports',
                    data: chartData.counts,
                    backgroundColor: ['#dce0ee', '#aeb8d5', '#dce0ee', '#8c99c1', '#aeb8d5', '#606993', '#ed8c69'],
                    borderRadius: 8,
                    borderSkipped: 'bottom',
                    maxBarThickness: 48,
                    categoryPercentage: 0.7,
                    barPercentage: 0.8,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 12,
                    },
                },
                plugins: {
                    legend: {
                        display: false,
                    },
                    tooltip: {
                        backgroundColor: '#252a3d',
                        padding: 12,
                        cornerRadius: 10,
                        displayColors: false,
                    },
                },
                scales: {
                    x: {
                        grid: {
                            display: false,
                        },
                        border: {
                            display: false,
                        },
                        ticks: {
                            color: '#8c93aa',
                            maxRotation: 0,
                            autoSkip: false,
                            font: {
                                family: 'Bricolage Grotesque, sans-serif',
                                size: 11,
                                weight: 600,
                            },
                        },
                    },
                    y: {
                        beginAtZero: true,
                        suggestedMax: 1,
                        grace: '15%',
                        border: {
                            display: false,
                            dash: [4, 4],
                        },
                        grid: {
                            color: '#eceef5',
                        },
                        ticks: {
                            precision: 0,
                            color: '#8c93aa',
                            font: {
                                family: 'Bricolage Grotesque, sans-serif',
                                size: 11,
                            },
                        },
                    },
                },
            },
        });
    }
}
