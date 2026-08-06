import './bootstrap';

import $ from 'jquery';

window.$ = window.jQuery = $;

import 'bootstrap';
import 'bootstrap/dist/css/bootstrap.min.css';

import DataTable from 'datatables.net-bs5';

// DataTable(window, $);
// Make DataTable globally available if needed
window.DataTable = DataTable;


import 'datatables.net-bs5/css/dataTables.bootstrap5.css';

// import './pages/states';