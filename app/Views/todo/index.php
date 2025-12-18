<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="my-2">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h4><?= $title ?></h4>
            </div>
            <div class="col-md-6 text-end">
                <a href="<?= base_url('todo/new') ?>" class="btn bg-button text-white">Tambah</a>
            </div>
        </div>
    </div>
</div>
<div class="card bg-card mt-4">
    <div class="card-body">
        <div class="d-flex flex-column justify-content-center gap-4 p-3">
            <div class="card col-md-12 bg-white rounded p-3">
                <div class="table-responsive">
                    <h5>Todo Progress/Pending</h5>
                    <table id="dataTablePending" class="table align-middle table-hover table-striped table-bordered nowrap w-100">
                        <thead class="table-dark">
                            <tr class="text-center">
                                <th style="width: 50px;">No</th>
                                <th>Kategori</th>
                                <th>Todo List</th>
                                <th>Prioritas</th>
                                <th>Status</th>
                                <th style="width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="card col-md-12 bg-white rounded p-3">
                <div class="table-responsive">
                    <h5>Todo Done</h5>
                    <table id="dataTableDone" class="table align-middle table-hover table-striped table-bordered nowrap w-100">
                        <thead class="table-dark">
                            <tr class="text-center">
                                <th style="width: 50px;">No</th>
                                <th>Kategori</th>
                                <th>Todo List</th>
                                <th>Prioritas</th>
                                <th>Status</th>
                                <!-- <th style="width: 100px;">Aksi</th> -->
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/js/jquery.min.js') ?>"></script>
<script>
    $(document).ready(function () {
        $('#dataTablePending').DataTable({
            "processing": true,
            "serverSide": true,
            "searching": true,
            "ordering": true,
            "deferRender": true,
            "destroy": true,
            ajax: {
                url: "<?= base_url('getTodoPendingProgress') ?>",
                type: "POST",
            },
            columns: [
                {
                    "data": null,
                    "render": function(data, type, row, meta) {
                        return `<span class="fw-bold text-center">${meta.row + meta.settings._iDisplayStart + 1}</span>`;
                    },
                    "className": "text-center"
                },
                {
                    data: "kategori",
                    className: "text-center"
                },
                {
                    data: "todo",
                    className: "text-center"
                },
                {
                    data: "priority",
                    render: function(data, type, row) {
                        console.log(data);
                        if (data) {
                            let bgPriority = '';
                            switch (data) {
                                case 'High':
                                    bgPriority = 'badge badge-soft-danger';
                                    break;
                                case 'Medium':
                                    bgPriority = 'badge badge-soft-info';
                                    break;
                                case 'Low':
                                    bgPriority = 'badge badge-soft-warning';
                                    break;
                            }
                            return `<span class="${bgPriority}">${data}</span>`;
                        }
                    },
                    className: "text-center"
                },
                {
                    data: "status",
                    render: function(data, type, row) {
                        if (data) {
                            let statusClass = '';
                            switch(data.toLowerCase().trim()) {
                                case 'pending':
                                    statusClass = 'badge badge-soft-danger ';
                                    break;
                                case 'progress':
                                    statusClass = 'badge badge-soft-warning ';
                                    break;
                            }
                            return `<span class="${statusClass}">${data}</span>`
                        }
                    },
                    className: "text-center"
                },
                {
                    data: 'encrypted_id',
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        if (row.status && row.status.toLowerCase().trim() === 'pending') {
                            return `
                                <a href="<?= base_url('todo/progress/') ?>${encodeURIComponent(data)}"
                                    class="btn btn-sm btn-light text-danger shadow-sm"
                                    title="update progress todo">
                                    <i class="mdi mdi-check font-size-20"></i>
                                </a>
                            `;
                        }

                        if (row.status && row.status.toLowerCase().trim() === 'progress') {
                            return `
                                <a href="<?= base_url('todo/done/') ?>${encodeURIComponent(data)}"
                                    class="btn btn-sm btn-light text-warning shadow-sm"
                                    title="update done todo">
                                    <i class="mdi mdi-check font-size-20"></i>
                                </a>
                            `;
                        }

                        return "";
                    }
                }
            ]

        });

        $('#dataTableDone').DataTable({
            "processing": true,
            "serverSide": true,
            "searching": true,
            "ordering": true,
            "deferrender": true,
            "destroy": true,
            ajax: {
                url: "<?= base_url('getTodoDone') ?>",
                type: "POST",
            },
            columns: [
                {
                    "data": null,
                    "render": function(data, type, row, meta) {
                        return `<span class="fw-bold text-center">${meta.row + meta.settings._iDisplayStart + 1}</span>`;
                    },
                    "className": "text-center"
                },
                {
                    data: "kategori",
                    className: "text-center"
                },
                {
                    data: "todo",
                    className: "text-center"
                },
                {
                    data: "priority",
                    render: function(data, type, row) {
                        if (data) {
                            let bgDonePriority = '';
                            switch (data) {
                                case 'High':
                                    bgDonePriority = 'badge badge-soft-danger';
                                    break;
                                case 'Medium':
                                    bgDonePriority = 'badge badge-soft-info';
                                    break;
                            
                                default:
                                    bgDonePriority = 'badge badge-soft-warning';
                                    break;
                            }
                            return `<span class="${bgDonePriority}">${data}</span>`;
                        }  
                    },
                    className: "text-center"
                },
                {
                    data: "status",
                    render: function(data, type, row) {
                        return `<span class="badge badge-soft-success">${data}</span>`
                    },
                    className: "text-center"
                }
            ]
        })
    })
</script>

<?= $this->endSection('content') ?>