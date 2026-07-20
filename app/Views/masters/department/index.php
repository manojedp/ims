<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Department Master</h3>
                <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#departmentModal">
                    <i class="fa-solid fa-plus me-1"></i>Add Department
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="departmentTable" class="table table-striped table-bordered align-middle w-100">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Code</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="departmentModal" tabindex="-1" aria-labelledby="departmentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="departmentForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="departmentModalLabel">Department</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="department_id" name="department_id">
                    <div class="mb-3">
                        <label for="department_name" class="form-label">Department Name</label>
                        <input type="text" class="form-control" id="department_name" name="department_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="department_code" class="form-label">Department Code</label>
                        <input type="text" class="form-control" id="department_code" name="department_code">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="is_active" name="is_active" checked>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const departmentTable = $('#departmentTable').DataTable({
        processing: true,
        serverSide: false,
        ajax: {
            url: '<?= site_url('masters/department/list') ?>',
            dataSrc: 'data'
        },
        columns: [
            { data: null, render: (_, __, row, meta) => meta.row + 1 },
            { data: 'department_name' },
            { data: 'department_code' },
            { data: 'description' },
            { data: 'is_active', render: (value) => value === 1 ? '<span class="badge text-bg-success">Active</span>' : '<span class="badge text-bg-secondary">Inactive</span>' },
            {
                data: null,
                render: (row) => `
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary edit-btn" data-id="${row.department_id}" type="button">Edit</button>
                        <button class="btn btn-outline-danger delete-btn" data-id="${row.department_id}" type="button">Delete</button>
                    </div>`
            }
        ]
    });

    const departmentModal = new bootstrap.Modal(document.getElementById('departmentModal'));

    $('#departmentForm').on('submit', function (event) {
        event.preventDefault();

        $.ajax({
            url: '<?= site_url('masters/department/store') ?>',
            method: 'POST',
            data: $(this).serialize(),
            success: function (response) {
                if (response.success) {
                    departmentModal.hide();
                    $('#departmentForm')[0].reset();
                    departmentTable.ajax.reload();
                    toastr.success(response.message);
                } else {
                    toastr.error(response.message);
                }
            },
            error: function (xhr) {
                toastr.error(xhr.responseJSON?.message || 'Unable to save department.');
            }
        });
    });

    $(document).on('click', '.edit-btn', function () {
        const id = $(this).data('id');
        $.get('<?= site_url('masters/department/list') ?>', function (response) {
            const department = response.data.find((item) => Number(item.department_id) === Number(id));

            if (!department) {
                toastr.error('Department not found.');
                return;
            }

            $('#department_id').val(department.department_id);
            $('#department_name').val(department.department_name);
            $('#department_code').val(department.department_code);
            $('#description').val(department.description);
            $('#is_active').prop('checked', Number(department.is_active) === 1);
            $('#departmentModalLabel').text('Edit Department');
            departmentModal.show();
        });
    });

    $(document).on('click', '.delete-btn', function () {
        const id = $(this).data('id');

        if (!confirm('Are you sure you want to delete this department?')) {
            return;
        }

        $.ajax({
            url: '<?= site_url('masters/department/delete') ?>',
            method: 'POST',
            data: { department_id: id },
            success: function (response) {
                if (response.success) {
                    departmentTable.ajax.reload();
                    toastr.success(response.message);
                } else {
                    toastr.error(response.message);
                }
            },
            error: function (xhr) {
                toastr.error(xhr.responseJSON?.message || 'Unable to delete department.');
            }
        });
    });

    $('#departmentModal').on('hidden.bs.modal', function () {
        $('#departmentForm')[0].reset();
        $('#department_id').val('');
        $('#departmentModalLabel').text('Department');
    });
</script>
<?= $this->endSection() ?>
