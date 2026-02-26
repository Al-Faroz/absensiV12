<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<style>
    .compact-mode {
        font-size: 0.85rem;
    }

    /* Paksa teks panjang turun ke bawah (Wajib untuk Log) */
    .wrap-text {
        white-space: normal !important;
        word-wrap: break-word;
        min-width: 150px;
    }

    /* Style untuk info tambahan di mobile (IP & Role) */
    .sub-info {
        font-size: 0.75rem;
        color: #6c757d;
        display: block;
        margin-top: 2px;
    }

    /* Perbaikan Padding di Mobile */
    @media (max-width: 768px) {

        .table-sm td,
        .table-sm th {
            padding: 0.5rem 0.3rem;
        }

        .page-header {
            margin-bottom: 1rem !important;
        }
    }
</style>

<div class="compact-mode">

    <div class="page-header mb-3">
        <h3 class="page-title text-base">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-history"></i>
            </span> Log Aktivitas
        </h3>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table id="tableLog" class="table table-hover table-sm table-striped w-100">
                    <thead class="table-light">
                        <tr>
                            <th width="18%">Waktu</th>
                            <th width="20%">User</th>
                            <th class="d-none">Role</th>
                            <th class="d-none">Aksi</th>
                            <th>Keterangan Aktivitas</th>
                            <th class="d-none">IP</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
    $(document).ready(function() {
        $('#tableLog').DataTable({
            "processing": true,
            "serverSide": true,
            "autoWidth": false, // Matikan auto width biar CSS yang atur
            "ajax": {
                "url": "<?= base_url('admin/log/fetch'); ?>",
                "type": "POST"
            },
            "order": [
                [0, "desc"]
            ], // Urut Waktu
            "pageLength": 10,
            "language": {
                "search": "",
                "searchPlaceholder": "Cari Log...",
                "lengthMenu": "_MENU_",
                "zeroRecords": "Data kosong",
                "info": "_START_-_END_ / _TOTAL_",
                "paginate": {
                    "next": ">",
                    "previous": "<"
                },
                "processing": "<div class='spinner-border text-primary spinner-border-sm'></div>"
            },
            "dom": '<"d-flex justify-content-between align-items-center mb-2"f>t<"d-flex justify-content-between align-items-center mt-2"ip>',

            // KONFIGURASI CANGGIH (SMART COLUMN MERGE)
            "columnDefs": [{
                    "targets": 0, // KOLOM WAKTU
                    "className": "small",
                    "render": function(data, type, row) {
                        // Gabungkan Waktu + IP Address (Row Index 5)
                        // Pastikan index '5' sesuai dengan urutan data JSON dari Controller
                        var ip = row[5] ? row[5] : '-';
                        return '<span class="text-dark font-weight-bold">' + data + '</span>' +
                            '<span class="sub-info"><i class="mdi mdi-access-point-network me-1"></i>' + ip + '</span>';
                    }
                },
                {
                    "targets": 1, // KOLOM USER
                    "render": function(data, type, row) {
                        // Gabungkan Nama User + Role (Row Index 2)
                        var role = row[2] ? row[2].toUpperCase() : '-';
                        var badgeColor = (role === 'ADMIN') ? 'danger' : 'info';

                        return '<span class="font-weight-bold d-block text-truncate" style="max-width:120px;">' + data + '</span>' +
                            '<span class="badge badge-gradient-' + badgeColor + ' py-0 px-1 mt-1" style="font-size:0.65rem">' + role + '</span>';
                    }
                },
                {
                    "targets": [2, 3, 5], // Kolom Role, Aksi, IP
                    "visible": false, // Sembunyikan kolom aslinya dari tabel (karena sudah digabung)
                    "searchable": true // Tapi tetap bisa dicari
                },
                {
                    "targets": 4, // KOLOM KETERANGAN
                    "className": "wrap-text small", // Paksa turun baris
                    "render": function(data, type, row) {
                        // Tampilkan keterangan apa adanya
                        return data;
                    }
                }
            ]
        });
    });
</script>
<?= $this->endSection(); ?>