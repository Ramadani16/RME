<style>
    /* ===== TABLE STYLE ===== */
    .table.dataTable {
        border-collapse: collapse;
        width: 100%;
        font-size: 0.95rem;
        border: 1px solid #dee2e6;
    }

    .table.dataTable thead th {
        background-color: #f8f9fa;
        color: #343a40;
        font-weight: 600;
        text-align: center;
        padding: 10px;
        border-bottom: 2px solid #dee2e6;
    }

    .table.dataTable tbody td {
        padding: 10px;
        vertical-align: middle;
        border-bottom: 1px solid #e9ecef;
    }

    /* Zebra striping */
    .table.dataTable tbody tr:nth-child(even) {
        background-color: #f5f5f5;
    }

    /* Hover effect */
    .table.dataTable tbody tr:hover {
        background-color: #e9f1ff;
        transition: background-color 0.3s ease;
    }

    /* ===== SEARCH FIELD ===== */
    .dataTables_filter label {
        font-weight: 500;
        margin-bottom: 0.5rem;
    }

    .dataTables_filter input {
        padding: 6px 12px;
        border-radius: 8px;
        border: 1px solid #ced4da;
        outline: none;
        transition: all 0.3s ease;
    }

    .dataTables_filter input:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }

    /* ===== LENGTH MENU (Show _MENU_ entries) ===== */
    .dataTables_length select {
        border-radius: 8px;
        padding: 4px 8px;
        border: 1px solid #ced4da;
        outline: none;
    }

    /* ===== PAGINATION ===== */
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 6px 12px;
        margin: 2px;
        border-radius: 6px;
        border: 1px solid #dee2e6;
        background-color: #fff;
        color: #0d6efd !important;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background-color: #0d6efd;
        color: #fff !important;
        border-color: #0d6efd;
    }

    /* Active pagination button */
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background-color: #0d6efd;
        color: white !important;
        border: 1px solid #0d6efd;
    }

    /* Info text */
    .dataTables_info {
        font-size: 0.9rem;
        color: #6c757d;
        margin-top: 10px;
    }

    /* Zero records styling */
    .dataTables_empty {
        color: #dc3545;
        font-weight: 500;
        text-align: center;
    }
</style>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery (wajib) -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/countup.js/2.0.7/countUp.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<body>





    <!-- Inisialisasi DataTable -->
    <script>
        $(document).ready(function() {
            $('.table').DataTable({
                pageLength: 5, // tampilkan 5 entri per halaman
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ entri",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                    paginate: {
                        previous: "Sebelumnya",
                        next: "Berikutnya"
                    },
                    zeroRecords: "Tidak ada data ditemukan",
                }
            });
        });
    </script>




    <script>
        // Animasi Count Up
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll('.fs-4').forEach(function(el) {
                const value = parseInt(el.innerText);
                const countUp = new CountUp(el, value);
                if (!countUp.error) {
                    countUp.start();
                } else {
                    console.error(countUp.error);
                }
            });

            // Inisialisasi AOS
            AOS.init({
                duration: 800,
                once: true
            });
        });

        // Hover Effect dengan JS (bisa juga pakai CSS, tapi ini JS contoh)
        document.querySelectorAll('.card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.classList.add('shadow-lg');
            });
            card.addEventListener('mouseleave', () => {
                card.classList.remove('shadow-lg');
            });
        });
    </script>


</body>

</html>