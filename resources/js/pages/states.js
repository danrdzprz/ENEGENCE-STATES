import Chart from 'chart.js/auto';

$(document).ready(function () {

    

    const statesTable = new DataTable('#states-table', {
        processing: true,
        serverSide: true,
        language: languageEs,
        ajax: {
            url: '/api/states',
            type: 'GET',
            dataType: 'json',
        },
        columnDefs: [
            {
                targets: 2,
                render: function (data, type, row) {
                    if (type === 'display') {
                        return '<a href="/states/' + row.cvegeo + '">' + data + '</a>';
                    }
                    return data;
                }
            },
            {
                targets: 3,
                render: function (data, type, row) {
                    if (type === 'display') {
                        return data.toLocaleString();
                    }
                    return data;
                }
            }

        ],
        columns: [
            { data: 'cvegeo', name: 'cvegeo' },
            { data: 'cve_ent', name: 'cve_ent' },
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
                // reload the datatable
                statesTable.ajax.reload();
            },
            error: function (xhr, status, error) {
                console.error('Error syncing states:', error);
            },
            complete: function () {
                // re-enable the button after the request is complete
                $('#sync-states-button').prop('disabled', false);
            }
        });
    });

});