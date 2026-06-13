import '../css/app.css';

import $ from 'jquery';
window.$ = window.jQuery = $;

import 'bootstrap';

import select2 from 'select2';
select2();

import DataTable from 'datatables.net-bs5'; 

import Swal from 'sweetalert2';
window.Swal = Swal;


import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();