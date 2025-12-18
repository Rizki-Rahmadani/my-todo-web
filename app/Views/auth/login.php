<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="stylesheet" href="/assets/bootstrap/css/bootstrap.min.css">
    <link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
</head>
<style>
    body {
        background-color: #ffffff;
    }
    .bg-img {
        background-color: #f2f3ffff;
        border-radius: 10px;
    }
</style>
<body>
    <div class="container-fluid min-vh-100 d-flex justify-content-center align-items-center">
        <div class="container">
            <div class="row">
                <div class="col-md-6 p-5">
                    <div class="text-center">
                        <h1>Welcome Back!</h1>
                        <p class="text-muted">Sign in to manage your tasks and stay organized.
                            Plan your day better and complete your tasks efficiently with <span class="fw-bold">MyTodo.</span>
                        </p>
                    </div>

                    <div class="py-5">
                        <form action="<?= base_url('/auth/login') ?>" method="post">
                            <div class="col-md-12 mb-3">
                                <input type="email" class="form-control rounded-pill fs-5" name="email" placeholder="Email">
                            </div>
                            <div class="col-md-12 mb-3">
                                <input type="password" class="form-control rounded-pill fs-5" name="password" placeholder="Password">
                            </div>
                            <div class="col-md-12 mb-3 text-end">
                                <a href="#" class="text-dark" style="text-decoration-line: none;"><p>Forgot Password?</p></a>
                            </div>
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-dark rounded-pill w-100 fs-5">Login</button>
                            </div>
                        </form>
                    </div>

                    <div class="row align-items-center">
                        <div class="col"><hr></div>
                        <div class="col-auto text-muted small">or continue with</div>
                        <div class="col"><hr></div>
                    </div>

                    <div class="d-flex justify-content-center gap-4 my-5">
                        <div>
                            <a href="#"
                            class="bg-dark text-white d-flex align-items-center justify-content-center rounded-circle"
                            style="width: 56px; height: 56px;">
                                <i class="mdi mdi-google fs-3"></i>
                            </a>
                        </div>
                        <div>
                            <a href="#"
                            class="bg-dark text-white d-flex align-items-center justify-content-center rounded-circle"
                            style="width: 56px; height: 56px;">
                                <i class="mdi mdi-facebook fs-3"></i>
                            </a>
                        </div>
                        <div>
                            <a href="#"
                            class="bg-dark text-white d-flex align-items-center justify-content-center rounded-circle"
                            style="width: 56px; height: 56px;">
                                <i class="mdi mdi-twitter fs-3"></i>
                            </a>
                        </div>
                    </div>

                    <div class="text-center">
                        <text>not a member? <a href="#" style="text-decoration-line: none;"><span style="color: #8488beff;">Register now</span></a></text>
                    </div>

                </div>
                <div class="col-md-6 d-flex flex-column justify-content-evenly bg-img">
                    <div class="m-5">
                        <img src="assets/img/illustrasi.svg" alt="illustrator" style="width: 100%;">
                    </div>
                    <div class="text-center p-5">
                        <h2>Organize your daily tasks easily</h2>
                        <h2>with <span class="fw-bold">MyTodo.</span></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
