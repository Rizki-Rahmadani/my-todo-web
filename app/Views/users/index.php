<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="my-2">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h3><?= $title ?></h3>
            </div>
            <div class="col-md-6 text-end">
                <a href="<?= base_url('users/new') ?>" class="btn bg-button text-white">Tambah User</a>
            </div>
        </div>
    </div>
</div>
<div class="card bg-card mt-4">
    <div class="card-body">
        <div class="table-responsive">
            <table id="dataTables" class="table align-middle table-hover table-striped table-bordered nowrap w-100">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th style="text-align: center;">No</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Email</th>
                        <th style="width: 100px;">Status</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
<script src="<?= base_url('assets/js/jquery.min.js') ?>"></script>
<script>
    $(document).ready(function() {
        $('#dataTables').DataTable({
            "processing": true,
            "serverSide": true,
            "searching": true,
            "ordering": true,
            "deferRender": true,
            "destroy": true,
            ajax: {
                url: "<?= base_url('getUsers') ?>",
                type: "POST"
            },
            columns: [
                {
                    "data": null,
                    "render": function(data, type, row, meta) {
                        return `<span>${meta.row + meta.settings._iDisplayStart + 1}</span>`;
                    },
                    "className": "text-center"
                },
                {
                    data: "nama_user"
                },
                {
                    data: "jenis_kelamin"
                },
                {
                    data: "email"
                },
                {
                    data: "status"
                }
            ]
        })
    })
</script>
<?= $this->endSection() ?>