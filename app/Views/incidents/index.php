<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Incident Management</h3>
                <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#incidentModal">
                    <i class="fa-solid fa-plus me-1"></i>New Incident
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="incidentTable" class="table table-striped table-bordered align-middle w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Incident No</th>
                                <th>Subject</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Department</th>
                                <th>Location</th>
                                <th>Category</th>
                                <th>Priority</th>
                                <th>Reported By</th>
                                <th>Assigned To</th>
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

<div class="modal fade" id="incidentModal" tabindex="-1" aria-labelledby="incidentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form id="incidentForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="incidentModalLabel">Incident</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="incident_id" name="incident_id">
                    <div class="row g-3">
                        <div class="col-md-3"><label for="incident_no" class="form-label">Incident No</label><input type="text" class="form-control" id="incident_no" name="incident_no"></div>
                        <div class="col-md-3"><label for="incident_date" class="form-label">Incident Date</label><input type="datetime-local" class="form-control" id="incident_date" name="incident_date"></div>
                        <div class="col-md-3"><label for="department_id" class="form-label">Department</label><select class="form-select" id="department_id" name="department_id" required></select></div>
                        <div class="col-md-3"><label for="location_id" class="form-label">Location</label><select class="form-select" id="location_id" name="location_id" required></select></div>
                        <div class="col-md-3"><label for="category_id" class="form-label">Category</label><select class="form-select" id="category_id" name="category_id" required></select></div>
                        <div class="col-md-3"><label for="sub_category_id" class="form-label">Sub Category</label><select class="form-select" id="sub_category_id" name="sub_category_id"></select></div>
                        <div class="col-md-3"><label for="priority_id" class="form-label">Priority</label><select class="form-select" id="priority_id" name="priority_id" required></select></div>
                        <div class="col-md-3"><label for="vendor_id" class="form-label">Vendor</label><select class="form-select" id="vendor_id" name="vendor_id"></select></div>
                        <div class="col-md-3"><label for="reported_by" class="form-label">Reported By</label><select class="form-select" id="reported_by" name="reported_by" required></select></div>
                        <div class="col-md-3"><label for="assigned_to" class="form-label">Assigned To</label><select class="form-select" id="assigned_to" name="assigned_to"></select></div>
                        <div class="col-md-3"><label for="status" class="form-label">Status</label><select class="form-select" id="status" name="status"><option value="NEW">NEW</option><option value="ASSIGNED">ASSIGNED</option><option value="IN_PROGRESS">IN_PROGRESS</option><option value="PENDING">PENDING</option><option value="CLOSED">CLOSED</option></select></div>
                        <div class="col-md-3"><label for="sla_id" class="form-label">SLA</label><select class="form-select" id="sla_id" name="sla_id"></select></div>
                        <div class="col-md-3"><label for="response_due" class="form-label">Response Due</label><input type="datetime-local" class="form-control" id="response_due" name="response_due"></div>
                        <div class="col-md-3"><label for="resolution_due" class="form-label">Resolution Due</label><input type="datetime-local" class="form-control" id="resolution_due" name="resolution_due"></div>
                        <div class="col-12"><label for="subject" class="form-label">Subject</label><input type="text" class="form-control" id="subject" name="subject" required></div>
                        <div class="col-12"><label for="description" class="form-label">Description</label><textarea class="form-control" id="description" name="description" rows="3"></textarea></div>
                        <div class="col-12"><label for="closure_remark" class="form-label">Closure Remark</label><textarea class="form-control" id="closure_remark" name="closure_remark" rows="2"></textarea></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
            <div class="border-top p-3">
                <h6 class="mb-3">Work Notes</h6>
                <form id="workNoteForm">
                    <input type="hidden" id="note_incident_id" name="incident_id">
                    <input type="hidden" id="note_user_id" name="user_id" value="1">
                    <div class="mb-2">
                        <textarea class="form-control" id="work_note" name="work_note" rows="3" placeholder="Add technician update"></textarea>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" value="1" id="is_internal" name="is_internal">
                        <label class="form-check-label" for="is_internal">Internal note</label>
                    </div>
                    <button type="submit" class="btn btn-sm btn-outline-primary">Add Note</button>
                </form>
                <div id="workNoteList" class="mt-3"></div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
const incidentTable = $('#incidentTable').DataTable({
    processing: true,
    serverSide: false,
    ajax: { url: '<?= site_url('incidents/list') ?>', dataSrc: 'data' },
    columns: [
        { data: null, render: (_, __, row, meta) => meta.row + 1 },
        { data: 'incident_no' },
        { data: 'subject' },
        { data: 'status' },
        { data: 'incident_date' },
        { data: 'department_name' },
        { data: 'location_name' },
        { data: 'category_name' },
        { data: 'priority_name' },
        { data: 'reported_by_name' },
        { data: 'assigned_to_name' },
        { data: null, render: (row) => `<div class="btn-group btn-group-sm"><button class="btn btn-outline-primary edit-btn" data-id="${row.incident_id}" type="button">Edit</button><button class="btn btn-outline-success close-btn" data-id="${row.incident_id}" type="button">Close</button></div>` }
    ]
});

const incidentModal = new bootstrap.Modal(document.getElementById('incidentModal'));

function populateSelect(url, selector, valueKey, labelKey, selected = '') {
    $.get(url, function (response) {
        const select = $(selector);
        select.empty();
        select.append('<option value="">Select</option>');
        response.data.forEach((row) => {
            select.append(`<option value="${row[valueKey]}" ${selected !== '' && Number(selected) === Number(row[valueKey]) ? 'selected' : ''}>${row[labelKey]}</option>`);
        });
    });
}

function loadDropdowns(selected = {}) {
    populateSelect('<?= site_url('masters/department/list') ?>', '#department_id', 'department_id', 'department_name', selected.department_id || '');
    populateSelect('<?= site_url('masters/location/list') ?>', '#location_id', 'location_id', 'location_name', selected.location_id || '');
    populateSelect('<?= site_url('masters/category/list') ?>', '#category_id', 'category_id', 'category_name', selected.category_id || '');
    populateSelect('<?= site_url('masters/subcategory/list') ?>', '#sub_category_id', 'sub_category_id', 'sub_category_name', selected.sub_category_id || '');
    populateSelect('<?= site_url('masters/priority/list') ?>', '#priority_id', 'priority_id', 'priority_name', selected.priority_id || '');
    populateSelect('<?= site_url('masters/vendor/list') ?>', '#vendor_id', 'vendor_id', 'vendor_name', selected.vendor_id || '');
    populateSelect('<?= site_url('masters/user/list') ?>', '#reported_by', 'user_id', 'full_name', selected.reported_by || '');
    populateSelect('<?= site_url('masters/user/list') ?>', '#assigned_to', 'user_id', 'full_name', selected.assigned_to || '');
}

loadDropdowns();

$('#incidentForm').on('submit', function (event) {
    event.preventDefault();
    $.ajax({
        url: '<?= site_url('incidents/store') ?>',
        method: 'POST',
        data: $(this).serialize(),
        success: function (response) {
            if (response.success) {
                incidentModal.hide();
                $('#incidentForm')[0].reset();
                incidentTable.ajax.reload();
                toastr.success(response.message);
            } else {
                toastr.error(response.message);
            }
        },
        error: function (xhr) {
            toastr.error(xhr.responseJSON?.message || 'Unable to save incident.');
        }
    });
});

$(document).on('click', '.edit-btn', function () {
    const id = $(this).data('id');
    $.get('<?= site_url('incidents/list') ?>', function (response) {
        const incident = response.data.find((item) => Number(item.incident_id) === Number(id));
        if (!incident) {
            toastr.error('Incident not found.');
            return;
        }
        loadDropdowns(incident);
        $('#incident_id').val(incident.incident_id);
        $('#incident_no').val(incident.incident_no);
        $('#incident_date').val(incident.incident_date ? incident.incident_date.replace(' ', 'T') : '');
        $('#subject').val(incident.subject);
        $('#description').val(incident.description);
        $('#status').val(incident.status);
        $('#closure_remark').val(incident.closure_remark);
        $('#note_incident_id').val(incident.incident_id);
        $('#incidentModalLabel').text('Edit Incident');
        loadNotes(incident.incident_id);
        incidentModal.show();
    });
});

function loadNotes(incidentId) {
    $.get('<?= site_url('incidents/notes/list') ?>', { incident_id: incidentId }, function (response) {
        const container = $('#workNoteList');
        if (!response.data || response.data.length === 0) {
            container.html('<div class="text-muted">No work notes yet.</div>');
            return;
        }
        container.html(response.data.map((note) => `<div class="border rounded p-2 mb-2"><small class="text-muted">${note.work_date}</small><div>${note.work_note}</div></div>`).join(''));
    });
}

$('#workNoteForm').on('submit', function (event) {
    event.preventDefault();
    $.ajax({
        url: '<?= site_url('incidents/notes/store') ?>',
        method: 'POST',
        data: $(this).serialize(),
        success: function (response) {
            if (response.success) {
                $('#work_note').val('');
                loadNotes($('#note_incident_id').val());
                toastr.success(response.message);
            } else {
                toastr.error(response.message);
            }
        },
        error: function (xhr) {
            toastr.error(xhr.responseJSON?.message || 'Unable to add work note.');
        }
    });
});

$(document).on('click', '.close-btn', function () {
    const id = $(this).data('id');
    if (!confirm('Are you sure you want to close this incident?')) {
        return;
    }
    $.ajax({
        url: '<?= site_url('incidents/close') ?>',
        method: 'POST',
        data: { incident_id: id, closure_remark: 'Closed from grid action' },
        success: function (response) {
            if (response.success) {
                incidentTable.ajax.reload();
                toastr.success(response.message);
            } else {
                toastr.error(response.message);
            }
        },
        error: function (xhr) {
            toastr.error(xhr.responseJSON?.message || 'Unable to close incident.');
        }
    });
});

$('#incidentModal').on('hidden.bs.modal', function () {
    $('#incidentForm')[0].reset();
    $('#incident_id').val('');
    $('#incidentModalLabel').text('Incident');
    loadDropdowns();
});
</script>
<?= $this->endSection() ?>
