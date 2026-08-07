// import './bootstrap';

import $ from 'jquery';

window.$ = window.jQuery = $;

import * as bootstrap from 'bootstrap';
// import 'bootstrap/dist/css/bootstrap.min.css';

import DataTable from 'datatables.net-bs5';
import languageEs from 'datatables.net-plugins/i18n/es-ES.mjs';

// DataTable(window, $);
// Make DataTable globally available if needed
window.DataTable = DataTable;
window.languageEs = languageEs;
window.bootstrap = bootstrap;

// import 'datatables.net-bs5/css/dataTables.bootstrap5.css';

// import './pages/states';