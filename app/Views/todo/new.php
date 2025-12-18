<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="my-2">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h4><?= $title ?></h4>
            </div>
            <div class="col-md-6 text-end">
                <p>Tambah / Todo List</p>
            </div>
        </div>
    </div>
</div>
<div class="card bg-card mt-4">
    <div class="card-body">
        <form action="<?= base_url('todo') ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="kategori">Kategori</label>
                    <input type="text" class="form-control mt-2" id="kategori_name" name="kategori_name" style="background-color: #e4e4e4ff;">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="todo_name">Todo</label>
                    <input type="text" class="form-control mt-2 text-success" name="todo_name" style="background-color: #e4e4e4ff;">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="priority">Prioritas</label>
                    <select name="id_priority" id="id_priority" class="form-control" style="cursor: pointer;">
                        <option value="">--- Pilih Prioritas ---</option>
                        <?php foreach($priority as $item): ?>
                            <option value="<?= $item['id_priority'] ?>"><?= esc($item['nama_priority']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <a href="<?= base_url('todo') ?>" class="btn btn-warning">Kembali</a>
                </div>
                <div class="col-md-6 text-end">
                    <button class="btn bg-button" type="submit">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection('content') ?>