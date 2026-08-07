import Chart from 'chart.js/auto';

$(document).ready(function () {
    //data for state population chart
    console.log(window.Laravel.state);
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
                        label: function(context) {
                            // Obtiene el total de todos los datos en el gráfico
                            const dataset = context.dataset;
                            const total = dataset.data.reduce((sum, value) => sum + value, 0);
                            
                            // Obtiene el valor actual
                            const value = context.raw;
                            
                            // Calcula el porcentaje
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
        ajax: {
            url: '/api/states/' + window.Laravel.state.cve_ent + '/cities',
            dataSrc: 'datos'
        },
        columnDefs: [
            {
                targets: 3,
                className: 'popover-metric-cell',
                render: function (data, type, row) {
                    if (type === 'display') {
                        // return data.toLocaleString();
                        // Build dynamic HTML layout inside the popover
                        const total_people = row.pob_femenina + row.pob_masculina;
                        const percentage_woman = total_people > 0 ? (row.pob_femenina / total_people) * 100 : 0;
                        const percentage_men = total_people > 0 ? (row.pob_masculina / total_people) * 100 : 0;
                        var popoverContent = `
                            <div class='mb-2 small'>
                                <strong>Female Population:</strong> ${row.pob_femenina.toLocaleString()} (${percentage_woman.toFixed(2)}%)<br/>
                                <strong>Male Population:</strong> ${row.pob_masculina.toLocaleString()} (${percentage_men.toFixed(2)}%)
                            </div>
                            <div class='progress' style='height: 16px;'>
                                <div class='progress-bar bg-primary' role='progressbar' style='width: ${percentage_woman.toFixed(2)}%' aria-valuenow='${percentage_woman.toFixed(2)}' aria-valuemin='0' aria-valuemax='100'>${percentage_woman.toFixed(2)}%</div>
                                <div class='progress-bar bg-info text-dark' role='progressbar' style='width: ${percentage_men.toFixed(2)}%' aria-valuenow='${percentage_men.toFixed(2)}' aria-valuemin='0' aria-valuemax='100'>${percentage_men.toFixed(2)}%</div>
                            </div>
                        `;

                        return `<span class="popover-trigger" 
                                  data-bs-toggle="popover" 
                                  data-bs-custom-class="custom-popover"
                                  data-bs-title="Population Breakdown" 
                                  data-bs-content="${encodeURIComponent(popoverContent)}">
                              ${total_people.toLocaleString()}
                            </span>`;
                    }
                    return data;
                }
            },
        ],
        columns: [
            { data: 'cve_ent', name: 'cveEnt' },
            { data: 'cve_mun', name: 'cveMun' },
            { data: 'nomgeo', name: 'nomgeo' },
            { data: 'pob_total', name: 'pobTotal' }
        ]
    });
});