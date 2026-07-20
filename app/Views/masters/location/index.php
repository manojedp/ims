<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Location Master</h3>
                <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#locationModal"><i class="fa-solid fa-plus me-1"></i>Add Location</button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="locationTable" class="table table-striped table-bordered align-middle w-100">
                        <thead><tr><th>#</th><th>Name</th><th>Code</th><th>Address</th><th>Status</th><th>Action</th></tr></thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="locationModal" tabindex="-1" aria-labelledby="locationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="locationForm">
                <div class="modal-header"><h5 class="modal-title" id="locationModalLabel">Location</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body">
                    <input type="hidden" id="location_id" name="location_id">
                    <div class="mb-3"><label for="location_name" class="form-label">Location Name</label><input type="text" class="form-control" id="location_name" name="location_name" required></div>
                    <div class="mb-3"><label for="location_code" class="form-label">Location Code</label><input type="text" class="form-control" id="location_code" name="location_code"></div>
                    <div class="mb-3"><label for="address" class="form-label">Address</label><textarea class="form-control" id="address" name="address" rows="3"></textarea></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" value="1" id="is_active" name="is_active" checked><label class="form-check-label" for="is_active">Active</label></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save</button></div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const locationTable = $('#locationTable').DataTable({ processing:true, serverSide:false, ajax:{ url:'<?= site_url('masters/location/list') ?>', dataSrc:'data' }, columns:[ {data:null, render:(_, __, row, meta)=>meta.row+1}, {data:'location_name'}, {data:'location_code'}, {data:'address'}, {data:'is_active', render:(value)=>value===1?'<span class="badge text-bg-success">Active</span>':'<span class="badge text-bg-secondary">Inactive</span>'}, {data:null, render:(row)=>`<div class="btn-group btn-group-sm"><button class="btn btn-outline-primary edit-btn" data-id="${row.location_id}" type="button">Edit</button><button class="btn btn-outline-danger delete-btn" data-id="${row.location_id}" type="button">Delete</button></div>`} ] });
const locationModal = new bootstrap.Modal(document.getElementById('locationModal'));
$('#locationForm').on('submit', function(event){ event.preventDefault(); $.ajax({url:'<?= site_url('masters/location/store') ?>', method:'POST', data:$(this).serialize(), success:function(response){ if(response.success){ locationModal.hide(); $('#locationForm')[0].reset(); locationTable.ajax.reload(); toastr.success(response.message);} else { toastr.error(response.message);} }, error:function(xhr){ toastr.error(xhr.responseJSON?.message || 'Unable to save location.'); }});});
$(document).on('click', '.edit-btn', function(){ const id=$(this).data('id'); $.get('<?= site_url('masters/location/list') ?>', function(response){ const location=response.data.find((item)=>Number(item.location_id)===Number(id)); if(!location){ toastr.error('Location not found.'); return; } $('#location_id').val(location.location_id); $('#location_name').val(location.location_name); $('#location_code').val(location.location_code); $('#address').val(location.address); $('#is_active').prop('checked', Number(location.is_active)===1); $('#locationModalLabel').text('Edit Location'); locationModal.show(); });});
$(document).on('click', '.delete-btn', function(){ const id=$(this).data('id'); if(!confirm('Are you sure you want to delete this location?')) return; $.ajax({url:'<?= site_url('masters/location/delete') ?>', method:'POST', data:{location_id:id}, success:function(response){ if(response.success){ locationTable.ajax.reload(); toastr.success(response.message);} else { toastr.error(response.message);} }, error:function(xhr){ toastr.error(xhr.responseJSON?.message || 'Unable to delete location.'); }});});
$('#locationModal').on('hidden.bs.modal', function(){ $('#locationForm')[0].reset(); $('#location_id').val(''); $('#locationModalLabel').text('Location'); });
</script>
<?= $this->endSection() ?>
