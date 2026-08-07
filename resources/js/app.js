// import './bootstrap';

import $ from 'jquery';

window.$ = window.jQuery = $;

import * as bootstrap from 'bootstrap';
// import 'bootstrap/dist/css/bootstrap.min.css';

import DataTable from 'datatables.net-bs5';
import languageEs from 'datatables.net-plugins/i18n/es-ES.mjs';

import showNotification from './notification';

// DataTable(window, $);
// Make DataTable globally available if needed
window.DataTable = DataTable;
window.languageEs = languageEs;
window.bootstrap = bootstrap;
window.showNotification = showNotification;

// import 'datatables.net-bs5/css/dataTables.bootstrap5.css';

// import './pages/states';

