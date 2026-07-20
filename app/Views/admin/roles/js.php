$(function () {

    let roleTable = $('#roleTable').DataTable({

        responsive: true,
        autoWidth: false,
        stateSave: true,
        pageLength: 10,
        lengthMenu: [
            [10, 25, 50, 100, -1],
            [10, 25, 50, 100, "All"]
        ],

        order: [[2, "asc"]],

        language: {

            search: "_INPUT_",
            searchPlaceholder: "Search roles...",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ roles",
            emptyTable: "No role records available"

        },

        dom:
            "<'row mb-2'<'col-md-6'B><'col-md-6'f>>" +
            "<'row'<'col-12'tr>>" +
            "<'row mt-2'<'col-md-5'i><'col-md-7'p>>",

        buttons: [

            {
                extend: 'copy',
                className: 'btn btn-secondary btn-sm',
                text: '<i class="far fa-copy"></i> Copy'
            },

            {
                extend: 'excel',
                className: 'btn btn-success btn-sm',
                text: '<i class="far fa-file-excel"></i> Excel'
            },

            {
                extend: 'pdf',
                className: 'btn btn-danger btn-sm',
                text: '<i class="far fa-file-pdf"></i> PDF'
            },

            {
                extend: 'print',
                className: 'btn btn-info btn-sm',
                text: '<i class="fas fa-print"></i> Print'
            },

            {
                extend: 'colvis',
                className: 'btn btn-dark btn-sm',
                text: '<i class="fas fa-columns"></i> Columns'
            }

        ]

    });



    /* ======================================================
       Bootstrap Tooltips
    ======================================================= */

    $('[data-toggle="tooltip"]').tooltip();




    /* ======================================================
       Reset Form
    ======================================================= */

    function resetRoleForm()
    {

        $('#roleForm')[0].reset();

        $('#role_id').val('');

        clearValidation();

        $('#roleModalLabel')
            .html('<i class="fas fa-user-shield mr-2"></i> Add New Role');

        $('#btnSaveRole')
            .html('<i class="fas fa-save mr-1"></i> Save Role');

    }




    /* ======================================================
       Clear Validation
    ======================================================= */

    function clearValidation()
    {

        $('#roleForm .is-invalid')
            .removeClass('is-invalid');

        $('#roleForm small.text-danger')
            .html('');

    }




    /* ======================================================
       Add New
    ======================================================= */

    $('#btnAddRole').click(function(){

        resetRoleForm();

        $('#roleModal').modal('show');

        setTimeout(function(){

            $('#code').focus();

        },300);

    });




    /* ======================================================
       Close Modal
    ======================================================= */

    $('#roleModal').on('hidden.bs.modal',function(){

        resetRoleForm();

    });




    /* ======================================================
       Keyboard Shortcut
       Ctrl+N
    ======================================================= */

    $(document).keydown(function(e){

        if(e.ctrlKey && e.key==='n')
        {

            e.preventDefault();

            $('#btnAddRole').click();

        }

    });




    /* ======================================================
       ESC Close Modal
    ======================================================= */

    $(document).keydown(function(e){

        if(e.key==="Escape")
        {

            $('#roleModal').modal('hide');

        }

    });




    /* ======================================================
       Ctrl+S Save
    ======================================================= */

    $(document).keydown(function(e){

        if(e.ctrlKey && e.key==="s")
        {

            if($('#roleModal').hasClass('show'))
            {

                e.preventDefault();

                $('#roleForm').submit();

            }

        }

    });





    /* ======================================================
       Auto Uppercase Role Code
    ======================================================= */

    $('#code').keyup(function(){

        $(this).val($(this).val().toUpperCase());

    });





    /* ======================================================
       Remove Validation while Typing
    ======================================================= */

    $('#roleForm input,#roleForm textarea,#roleForm select')

        .on('keyup change',function(){

            $(this).removeClass('is-invalid');

            $('#error_'+$(this).attr('name')).html('');

        });

});

/* ============================================================
   SAVE / UPDATE
============================================================ */

$('#roleForm').submit(function (e) {

    e.preventDefault();

    clearValidation();

    let id = $('#role_id').val();

    let url = id == ''
        ? ROLE_URL.save
        : ROLE_URL.update + '/' + id;

    $('#btnSaveRole')
        .prop('disabled', true)
        .html('<i class="fas fa-spinner fa-spin"></i> Saving...');

    $('#loadingModal').modal('show');

    $.ajax({

        url: url,

        type: 'POST',

        data: $(this).serialize(),

        dataType: 'json',

        success: function (response) {

            $('#loadingModal').modal('hide');

            $('#btnSaveRole')
                .prop('disabled', false)
                .html('<i class="fas fa-save mr-1"></i> Save Role');

            if (response.status) {

                $('#roleModal').modal('hide');

                Swal.fire({

                    icon: 'success',
                    title: 'Success',
                    text: response.message,
                    timer: 1800,
                    showConfirmButton: false

                }).then(function () {

                    location.reload();

                });

            }
            else {

                if (response.errors) {

                    $.each(response.errors, function (key, value) {

                        $('#' + key).addClass('is-invalid');

                        $('#error_' + key).html(value);

                    });

                }
                else {

                    Swal.fire({

                        icon: 'error',
                        title: 'Error',
                        text: response.message

                    });

                }

            }

        },

        error: function () {

            $('#loadingModal').modal('hide');

            $('#btnSaveRole')
                .prop('disabled', false)
                .html('<i class="fas fa-save mr-1"></i> Save Role');

            Swal.fire({

                icon: 'error',
                title: 'Server Error',
                text: 'Unable to communicate with server.'

            });

        }

    });

});



/* ============================================================
   EDIT
============================================================ */

$(document).on('click','.btn-edit',function(){

    let id=$(this).data('id');

    resetRoleForm();

    $.get(

        ROLE_URL.edit+'/'+id,

        function(response){

            if(response.status){

                $('#role_id').val(response.data.id);

                $('#code').val(response.data.code);

                $('#name').val(response.data.name);

                $('#description').val(response.data.description);

                $('#display_order').val(response.data.display_order);

                $('#is_active').val(response.data.is_active);

                $('#roleModalLabel')

                    .html('<i class="fas fa-edit mr-2"></i> Edit Role');

                $('#btnSaveRole')

                    .html('<i class="fas fa-save mr-1"></i> Update Role');

                $('#roleModal').modal('show');

            }
            else{

                Swal.fire({

                    icon:'error',

                    title:'Error',

                    text:response.message

                });

            }

        },

        'json'

    );

});




/* ============================================================
   DELETE
============================================================ */

$(document).on('click','.btn-delete',function(){

    let id=$(this).data('id');

    Swal.fire({

        title:'Delete Role?',

        text:'This action cannot be undone.',

        icon:'warning',

        showCancelButton:true,

        confirmButtonColor:'#dc3545',

        confirmButtonText:'Delete',

        cancelButtonText:'Cancel'

    }).then((result)=>{

        if(result.isConfirmed){

            $('#loadingModal').modal('show');

            $.ajax({

                url:ROLE_URL.delete+'/'+id,

                type:'POST',

                dataType:'json',

                success:function(response){

                    $('#loadingModal').modal('hide');

                    if(response.status){

                        Swal.fire({

                            icon:'success',

                            title:'Deleted',

                            text:response.message,

                            timer:1500,

                            showConfirmButton:false

                        }).then(function(){

                            location.reload();

                        });

                    }
                    else{

                        Swal.fire({

                            icon:'error',

                            title:'Error',

                            text:response.message

                        });

                    }

                },

                error:function(){

                    $('#loadingModal').modal('hide');

                    Swal.fire({

                        icon:'error',

                        title:'Server Error',

                        text:'Unable to delete record.'

                    });

                }

            });

        }

    });

});