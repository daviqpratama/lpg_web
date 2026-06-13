import '../css/app.css';

import $ from 'jquery';
window.$ = window.jQuery = $;

import 'bootstrap';

// ✅ Select2 (INI CARA BENAR)
import 'select2/dist/js/select2.full.min.js';

// DataTables
import 'datatables.net-bs5';

// SweetAlert
import Swal from 'sweetalert2';
window.Swal = Swal;

// Alpine
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();