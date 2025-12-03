$(document).ready(function () {

    // Inisialisasi datatable utama (jika ada)
    if ($('#datatable').length) {
        $("#datatable").DataTable();
    }

    // Inisialisasi datatable dengan buttons (jika ada)
    if ($('#datatable-buttons').length) {

        let dt = $("#datatable-buttons").DataTable({
            lengthChange: false,
            buttons: ["copy", "excel", "pdf", "colvis"],
            responsive: true
        });

        // Cek apakah plugin Buttons ter-load
        if (typeof dt.buttons === "function") {
            dt.buttons().container()
                .appendTo('#datatable-buttons_wrapper .col-md-6:eq(0)');
        } else {
            console.warn("⚠ DataTables Buttons plugin NOT LOADED");
        }
    }
});

