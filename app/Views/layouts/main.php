<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?></title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/assets/bootstrap/css/bootstrap.min.css">
    <link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/style-custom.css') ?>" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="<?= base_url('assets/datatables/css/datatables.min.css') ?>">

</head>
<style>
    body {
        background-color: #f7f7f7ff;
        font-family: 'Rubik', sans-serif;
    }

    .nav-color {
        background-color: #ffffffff;
    }
</style>
<body>
<div class="container-fluid">
    <div class="row min-vh-100">

        <!-- SIDEBAR DESKTOP -->
        <aside class="col-md-3 col-lg-2 d-none d-md-flex nav-color shadow-sm flex-column p-3">
            <div class="d-flex justify-content-center fs-5">
                <!-- Brand -->
                <a href="home" class="navbar-brand fw-bold"><h1 class="fw-bold">MyTodo</h1></a>
            </div>

            <hr class="my-3">

            <?php include('sidebar.php'); ?>

            <a href="/auth/logout" class="nav-link fs-5 mt-auto">
                <i class="mdi mdi-logout text-primary"></i> Logout
            </a>
        </aside>

        <!-- CONTENT -->
        <main class="col-12 col-md-9 col-lg-10 px-4 py-4">

            <!-- TOP BAR MOBILE -->
            <div class="d-md-none mb-3">
                <button class="btn btn-outline-primary"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#mobileSidebar">
                    ☰ Menu
                </button>
            </div>

            <?= $this->renderSection('content') ?>

        </main>

    </div>
</div>

<!-- SIDEBAR MOBILE-->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header">
        <h2 class="fw-bold">MyTodo</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <hr class="my-3">
    <div class="offcanvas-body d-flex flex-column">
        <?php include('sidebar.php'); ?>


        <a href="/auth/logout" class="nav-link fs-5 mt-auto">
            <i class="mdi mdi-logout text-primary"></i> Logout
        </a>
    </div>
</div>

    <script src="/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?= base_url('assets/datatables/js/datatables.min.js') ?>"></script>

    <script>
        <?php if (session()->getFlashdata('toast')) : $toast = session()->getFlashdata('toast'); ?>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: '<?= $toast['type'] ?>',
                title: '<?= $toast['message'] ?>',
                showConfirmButton: false,
                timer: 3000
            });
        <?php endif; ?>
    </script>
</body>
</html>