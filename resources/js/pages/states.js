
console.log('states.js loaded');
$(document).ready(function () {

    
    //edit options
    new DataTable('#states-table', {
        processing: true,
        serverSide: true,
        // ajax: 'api/states',
        ajax: {
            url: 'api/states',
            type: 'GET',
            dataType: 'json',
            dataSrc: function (json) {
                // Assuming the server returns an array of states in the "data" property
                return json.data;
            }
        },
        columns: [
            { data: 'cvegeo', name: 'cvegeo' },
            { data: 'cve_agee', name: 'cve_agee' },
            { data: 'nom_ent', name: 'nom_ent' },
            { data: 'pobtot', name: 'pobtot' }
        ]
    });
});