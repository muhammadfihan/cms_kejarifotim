<?php
defined('BASEPATH') or exit('No direct script access allowed');

function show_notify()
{
    $CI = &get_instance();

    // ambil flashdata dari CI3 session
    $success = $CI->session->flashdata('success');
    $error   = $CI->session->flashdata('error');
    $warning = $CI->session->flashdata('warning');
    $info    = $CI->session->flashdata('info');

?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        <?php if ($success): ?>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: '<?= $success ?>',
                showConfirmButton: false,
                timer: 3000,
            });
        <?php endif; ?>

        <?php if ($error): ?>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '<?= $error ?>'
            });
        <?php endif; ?>

        <?php if ($warning): ?>
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan',
                text: '<?= $warning ?>'
            });
        <?php endif; ?>

        <?php if ($info): ?>
            Swal.fire({
                icon: 'info',
                title: 'Informasi',
                text: '<?= $info ?>'
            });
        <?php endif; ?>
    </script>
<?php
}
