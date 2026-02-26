<script src="<?= base_url('assets/purple/vendors/js/vendor.bundle.base.js') ?>"></script>

<script src="<?= base_url('assets/purple/js/jquery.cookie.js') ?>" type="text/javascript"></script>

<script src="<?= base_url('assets/purple/js/off-canvas.js') ?>"></script>
<script src="<?= base_url('assets/purple/js/hoverable-collapse.js') ?>"></script>
<script src="<?= base_url('assets/purple/js/misc.js?v=2') ?>"></script>

<script src="<?= base_url('assets/purple/vendors/chart.js/Chart.min.js') ?>"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="<?= base_url('assets/purple/vendors/select2-bs5/select2.full.min.js') ?>"></script>
<script src="<?= base_url('assets/purple/vendors/sweetalert2/sweetalert2.all.min.js') ?>"></script>

<script>
    $(document).ready(function() {

        // A. INIT DATATABLE
        if ($.fn.DataTable) {
            $('.table-datatable').DataTable({
                responsive: true,
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
                }
            });
        }

        // B. INIT SELECT2
        if ($.fn.select2) {
            $('.select2').select2({
                theme: 'bootstrap-5',
                width: '100%'
            });
        }

        // C. TOAST NOTIFICATION
        if (typeof Swal !== 'undefined') {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });

            <?php if (session()->getFlashdata('success')) : ?>
                Toast.fire({
                    icon: 'success',
                    title: '<?= session()->getFlashdata('success') ?>'
                });
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')) : ?>
                Toast.fire({
                    icon: 'error',
                    title: '<?= session()->getFlashdata('error') ?>'
                });
            <?php endif; ?>
        }
    });
</script>