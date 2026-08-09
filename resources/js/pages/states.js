
$(document).ready(function () {

    

    const statesTable = new DataTable('#states-table', {
        processing: true,
        serverSide: true,
        responsive: true,
        scrollX: true,
        language: languageEs,
        ajax: {
            url: '/api/states',
            type: 'GET',
            dataType: 'json',
            error: function (xhr, status, error) {
                console.error('Error fetching states:', error);
                showNotification('Network connection lost or server error occurred.', 'danger');
                $('#states-table_processing').hide();
            }
        },
        columnDefs: [
            {
                targets: 2,
                render: function (data, type, row) {
                    if (type === 'display') {
                        return '<div class="custom-links"><a href="/states/' + row.cvegeo + '">' + data + '</a></div>';
                    }
                    return data;
                }
            },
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
            { data: 'cvegeo', name: 'cvegeo', width: '5%' },
            { data: 'cve_ent', name: 'cve_ent', width: '5%' },
            { data: 'nomgeo', name: 'nomgeo' },
            { data: 'pob_total', name: 'pob_total' }
        ]
    });

    // check idempotency of the sync button, disable it while the request is being processed
    $('#sync-states-button').click(function () {
        
        // disable the button to prevent multiple clicks
        $('#sync-states-button').prop('disabled', true);

        $.ajax({
            url: '/api/states/sync',
            type: 'GET',
            dataType: 'json',
            success: function (data) {
                statesTable.ajax.reload();
                showNotification(data.message, 'success');
            },
            error: function (xhr, status, error) {
                console.error('Error syncing states:', error);
                showNotification('Network connection lost or server error occurred.', 'danger');
            },
            complete: function () {
                // re-enable the button after the request is complete
                $('#sync-states-button').prop('disabled', false);
            }
        });
    });

});