<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">User Master</h3>
                <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#userModal">
                    <i class="fa-solid fa-plus me-1"></i>Add User
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="userTable" class="table table-striped table-bordered align-middle w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Employee No</th>
                                <th>Username</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Role</th>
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

<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="userForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="userModalLabel">User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="user_id" name="user_id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="employee_no" class="form-label">Employee No</label>
                            <input type="text" class="form-control" id="employee_no" name="employee_no">
                        </div>
                        <div class="col-md-6">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="col-md-6">
                            <label for="password_hash" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password_hash" name="password_hash">
                        </div>
                        <div class="col-md-6">
                            <label for="full_name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>
                        <div class="col-md-6">
                            <label for="mobile" class="form-label">Mobile</label>
                            <input type="text" class="form-control" id="mobile" name="mobile">
                        </div>
                        <div class="col-md-6">
                            <label for="role_id" class="form-label">Role</label>
                            <select class="form-select" id="role_id" name="role_id" required>
                                <option value="">Select role</option>
                            </select>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" value="1" id="is_active" name="is_active" checked>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>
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
const userTable = $('#userTable').DataTable({
    processing: true,
    serverSide: false,
    ajax: {
        url: '<?= site_url('masters/user/list') ?>',
        dataSrc: 'data'
    },
    columns: [
        { data: null, render: (_, __, row, meta) => meta.row + 1 },
        { data: 'employee_no' },
        { data: 'username' },
        { data: 'full_name' },
        { data: 'email' },
        { data: 'mobile' },
        { data: 'role_name' },
        { data: 'is_active', render: (value) => value === 1 ? '<span class="badge text-bg-success">Active</span>' : '<span class="badge text-bg-secondary">Inactive</span>' },
        { data: null, render: (row) => `<div class="btn-group btn-group-sm"><button class="btn btn-outline-primary edit-btn" data-id="${row.user_id}" type="button">Edit</button><button class="btn btn-outline-danger delete-btn" data-id="${row.user_id}" type="button">Delete</button></div>` }
    ]
});

const userModal = new bootstrap.Modal(document.getElementById('userModal'));

function loadRoleOptions(selected = '') {
    $.get('<?= site_url('masters/role/list') ?>', function (response) {
        const select = $('#role_id');
        select.empty();
        select.append('<option value="">Select role</option>');
        response.data.forEach((row) => {
            select.append(`<option value="${row.role_id}" ${selected !== '' && Number(selected) === Number(row.role_id) ? 'selected' : ''}>${row.role_name}</option>`);
        });
    });
}

loadRoleOptions();

$('#userForm').on('submit', function (event) {
    event.preventDefault();
    $.ajax({
        url: '<?= site_url('masters/user/store') ?>',
        method: 'POST',
        data: $(this).serialize(),
        success: function (response) {
            if (response.success) {
                userModal.hide();
                $('#userForm')[0].reset();
                userTable.ajax.reload();
                toastr.success(response.message);
            } else {
                toastr.error(response.message);
            }
        },
        error: function (xhr) {
            toastr.error(xhr.responseJSON?.message || 'Unable to save user.');
        }
    });
});

$(document).on('click', '.edit-btn', function () {
    const id = $(this).data('id');
    $.get('<?= site_url('masters/user/list') ?>', function (response) {
        const user = response.data.find((item) => Number(item.user_id) === Number(id));
        if (!user) {
            toastr.error('User not found.');
            return;
        }
        loadRoleOptions(user.role_id);
        $('#user_id').val(user.user_id);
        $('#employee_no').val(user.employee_no);
        $('#username').val(user.username);
        $('#full_name').val(user.full_name);
        $('#email').val(user.email);
        $('#mobile').val(user.mobile);
        $('#is_active').prop('checked', Number(user.is_active) === 1);
        $('#userModalLabel').text('Edit User');
        userModal.show();
    });
});

$(document).on('click', '.delete-btn', function () {
    const id = $(this).data('id');
    if (!confirm('Are you sure you want to delete this user?')) {
        return;
    }
    $.ajax({
        url: '<?= site_url('masters/user/delete') ?>',
        method: 'POST',
        data: { user_id: id },
        success: function (response) {
            if (response.success) {
                userTable.ajax.reload();
                toastr.success(response.message);
            } else {
                toastr.error(response.message);
            }
        },
        error: function (xhr) {
            toastr.error(xhr.responseJSON?.message || 'Unable to delete user.');
        }
    });
});

$('#userModal').on('hidden.bs.modal', function () {
    $('#userForm')[0].reset();
    $('#user_id').val('');
    $('#userModalLabel').text('User');
    loadRoleOptions();
});
</script>
<?= $this->endSection() ?>
