<script>

let table;

$(function () {

    loadTable();

    $('#addPermission').click(function () {
        $('#permissionForm')[0].reset();

        $('#permission_id').val('');
        $('#group_error').text('');
        $('#name_error').text('');

        $('#modalTitle').text('إضافة صلاحية');
        $('#permissionModal').modal('show');
    });

});

function loadTable() {

    table = $('#permissionsTable').DataTable({
        processing: true,
        serverSide: true,

        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/ar.json'
        },

        ajax: "{{ route('permissions.fetch') }}",

        columns: [
            {data:'DT_RowIndex', name:'DT_RowIndex', searchable:false, orderable:false},
            {data:'group', name:'group'},
            {data:'name', name:'name'},
            {data:'actions', name:'actions', searchable:false, orderable:false}
        ]
    });

}

$('#permissionForm').submit(function(e){

    e.preventDefault();

    let id = $('#permission_id').val();

    let url = id
        ? "/permissions/" + id
        : "{{ route('permissions.store') }}";

    let type = id ? "PUT" : "POST";

    $.ajax({
        url: url,
        type: type,

        data: {
            group: $('#group').val(),
            name: $('#name').val()
        },

        success: function(res) {
            $('#permissionModal').modal('hide');
            table.ajax.reload(null, false);
            successAlert(res.message);
        },

        error: function(xhr) {
            $('#group_error').text('');
            $('#name_error').text('');

            if (xhr.status == 422) {
                let errors = xhr.responseJSON.errors;

                if (errors.group) {
                    $('#group_error').text(errors.group[0]);
                }

                if (errors.name) {
                    $('#name_error').text(errors.name[0]);
                }
            } else {
                errorAlert();
            }
        }
    });

});

$(document).on('click', '.editPermission', function(){

    $('#permission_id').val($(this).data('id'));
    $('#group').val($(this).data('group'));
    $('#name').val($(this).data('name'));

    $('#group_error').text('');
    $('#name_error').text('');

    $('#modalTitle').text('تعديل صلاحية');
    $('#permissionModal').modal('show');

});

$(document).on('click', '.deletePermission', function(){

    let id = $(this).data('id');

    Swal.fire({
        title: 'هل تريد الحذف؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'نعم',
        cancelButtonText: 'إلغاء'
    }).then((result) => {

        if(result.isConfirmed){

            $.ajax({
                url: '/permissions/' + id,
                type: 'DELETE',

                success: function(res) {
                    table.ajax.reload(null, false);
                    successAlert(res.message);
                },

                error: function() {
                    errorAlert();
                }
            });

        }

    });

});

</script>