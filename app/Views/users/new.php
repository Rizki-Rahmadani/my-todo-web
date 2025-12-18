<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="my-2">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h4><?= $title ?></h4>
            </div>
            <div class="col-md-6 text-end">
                <p>Tambah / Users</p>
            </div>
        </div>
    </div>
</div>
<div class="card bg-card mt-4">
    <div class="card-body">
        <form action="<?= base_url('users') ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="nama">Nama</label>
                    <input type="text" class="form-control" name="nama" placeholder="Masukan Nama Anda" style="background-color: #e4e4e4ff;">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <select class="form-select" name="jenis_kelamin" aria-label="Default select example" style="background-color: #e4e4e4ff;">
                        <option selected>--- Pilih Jenis Kelamin ---</option>
                        <option value="laki-laki">Laki-Laki</option>
                        <option value="perempuan">Perempuan</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" name="email" style="background-color: #e4e4e4ff;">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" name="password" style="background-color: #e4e4e4ff;">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="role_id">Roles</label>
                    <select name="role_id" id="role_id" class="form-control">
                        <option value="">--- Pilih Role ---</option>
                        <?php foreach ($roles as $role): ?>
                            <option value="<?= $role['id_role'] ?>"><?= $role['role_name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="d-flex justify-content-between mt-3">
                <a href="<?= base_url('/users') ?>" class="btn btn-warning">Kembali</a>
                <button class="btn bg-button text-white" type="submit">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>