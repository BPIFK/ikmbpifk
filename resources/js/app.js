import 'datatables.net';
// import 'datatables.net-dt/css/jquery.dataTables.css';

import $ from 'jquery';
window.$ = window.jQuery = $;



$(document).ready(function () {
    $('#users-table').DataTable();
    $('#business-table').DataTable();
});
