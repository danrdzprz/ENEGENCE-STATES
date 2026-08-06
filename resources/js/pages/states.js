
console.log('states.js loaded');
$(document).ready(function () {

    
    //edit options
    new DataTable('#states-table', {
        processing: true,
        serverSide: true,
        ajax: 'api/states',
        // ajax: {
        //     url: 'api/states',
        //     type: 'GET',
        //     dataType: 'json',
        // },
        columns: [
            { data: 'cvegeo', name: 'cvegeo' },
            { data: 'cve_ent', name: 'cve_ent' },
            { data: 'nomgeo', name: 'nomgeo' },
            { data: 'pob_total', name: 'pob_total' }
        ]
    });
});