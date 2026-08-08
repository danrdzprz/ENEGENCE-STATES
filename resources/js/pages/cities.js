import Chart from 'chart.js/auto';

$(document).ready(function () {
    //data for state population chart
    const data = {
        labels: [
            'Mujeres',
            'Hombres',
        ],
        datasets: [{
            label: 'Población de la ciudad',
            data: [window.Laravel.state.pob_femenina, window.Laravel.state.pob_masculina],
            backgroundColor: [
                'rgb(255, 99, 132)',
                'rgb(54, 162, 235)',
            ],
            hoverOffset: 4
        }]
    };

    const config = {
        type: 'pie',
        data: data,
        options: {
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            const dataset = context.dataset;
                            const total = dataset.data.reduce((sum, value) => sum + value, 0);

                            const value = context.raw;

                            const percentage = ((value / total) * 100).toFixed(1);

                            return `${context.label}: ${value.toLocaleString()} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    };

    const ctx = document.getElementById('populationChart').getContext('2d');
    const populationChart = new Chart(ctx, config);

    //table for cities in the state
    new DataTable('#cities-table', {
        language: languageEs,
        responsive: true,
        scrollX: true,
        ajax: {
            url: '/api/states/' + window.Laravel.state.cve_ent + '/cities',
            dataSrc: 'datos',
            error: function (xhr, status, error) {
                console.error('Error fetching cities:', error);
                showNotification('Network connection lost or server error occurred.', 'danger');
                $('#cities-table_processing').hide();
            }
        },
        columnDefs: [
            {
                targets: 3,
                className: 'popover-metric-cell',
                render: function (data, type, row) {
                    if (type === 'display') {
                        // popover content with population breakdown and percentage of women and men
                        const total_people = row.pob_femenina + row.pob_masculina;
                        const percentage_woman = total_people > 0 ? (row.pob_femenina / total_people) * 100 : 0;
                        const percentage_men = total_people > 0 ? (row.pob_masculina / total_people) * 100 : 0;
                        const riseUpIcon = `<i class='bi bi-arrow-up text-success'></i>`;
                        const fallDownIcon = `<i class='bi bi-arrow-down text-danger'></i>`;
                        const icon_woman = percentage_woman > percentage_men ? riseUpIcon : fallDownIcon;
                        const icon_men = percentage_men > percentage_woman ? riseUpIcon : fallDownIcon;
                        var popoverContent = `
                            <div class='mb-2 small'>
                                 <strong>Mujeres:</strong> ${row.pob_femenina.toLocaleString()} (${percentage_woman.toFixed(2)}%) ${icon_woman}<br/>
                                <strong>Hombres:</strong> ${row.pob_masculina.toLocaleString()} (${percentage_men.toFixed(2)}%) ${icon_men}
                            </div>
                            
                        `;

                        const escapedContent = popoverContent.replace(/"/g, '&quot;');

                        return `<span class="popover-trigger" 
                                    data-bs-toggle="popover" 
                                    data-bs-title="Desglose de Población"
                                    data-bs-html="true"
                                    data-bs-custom-class="custom-popover"
                                    data-bs-trigger="hover focus"
                                    data-bs-content="${popoverContent}">
                              ${total_people.toLocaleString()}
                            </span>`;

                    }
                    return data;
                }
            },
        ],
        drawCallback: function () {

            const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
            const popoverList = [...popoverTriggerList].map(popoverTriggerEl =>
                new bootstrap.Popover(popoverTriggerEl)
            );
        },
        columns: [
            { data: 'cvegeo', name: 'cveGeo', width: '5%' },
            { data: 'cve_mun', name: 'cveMun', width: '5%' },
            { data: 'nomgeo', name: 'nomgeo' },
            { data: 'pob_total', name: 'pobTotal' }
        ]
    });
});