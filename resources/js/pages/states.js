
$(document).ready(function () {

    new DataTable('#states-table', {
        processing: true,
        serverSide: true,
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
});