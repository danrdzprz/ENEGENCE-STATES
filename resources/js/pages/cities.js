
$(document).ready(function () {

    console.log(window.Laravel.state);

    new DataTable('#cities-table', {
        ajax: {
            url: '/api/states/' + window.Laravel.state.cve_ent + '/cities',
            dataSrc: 'datos'
        },
        columnDefs: [
            {
                targets: 3,
                render: function (data, type, row) {// show if the city is the capital of the state
                    if (type === 'display') {
                        return data ? 'Si' : 'No';
                    }
                    return data;
                }
            },
        ],
        columns: [
            { data: 'cveEnt', name: 'cveEnt' },
            { data: 'cveMun', name: 'cveMun' },
            { data: 'nomgeo', name: 'nomgeo' },
            { data: 'nomCab', name: 'nomCab' },
            { data: 'pobTotal', name: 'pobTotal' }
        ]
    });
});