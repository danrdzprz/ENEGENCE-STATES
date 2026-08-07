
$(document).ready(function () {

    new DataTable('#cities-table', {
        language: languageEs,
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
            { data: 'cve_ent', name: 'cveEnt' },
            { data: 'cve_mun', name: 'cveMun' },
            { data: 'nomgeo', name: 'nomgeo' },
            { data: 'nom_cab', name: 'nomCab' },
            { data: 'pob_total', name: 'pobTotal' }
        ]
    });
});