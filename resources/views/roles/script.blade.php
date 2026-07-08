<script>

let roleTable;

$(function () {

    loadRoles();

    $('#addRole').click(function () {

        $('#roleForm')[0].reset();

        $('#role_id').val('');
        $('#role_level').val('');

        $('.permission-item').prop('checked', false);
        $('.select-group').prop('checked', false);

        $('#role_name_error').text('');
        $('#role_level_error').text('');

        $('#roleModalTitle').text('إضافة دور');

        $('#roleModal').modal('show');
    });

});

function loadRoles() {

    roleTable = $('#rolesTable').DataTable({

        processing: true,

        serverSide: true,

        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/ar.json'
        },

        ajax: "{{ route('roles.fetch') }}",

        columns: [

            {data:'DT_RowIndex',name:'DT_RowIndex',orderable:false,searchable:false},

            {data:'name',name:'name'},

            {data:'permissions_count',name:'permissions_count',searchable:false},

            {data:'actions',name:'actions',orderable:false,searchable:false}

        ]

    });

}

$(document).on('change', '.select-group', function () {

    let group = $(this).data('group');

    $('.group-' + group).prop('checked', $(this).is(':checked'));

});


$('#roleForm').submit(function(e){

    e.preventDefault();

    let id=$('#role_id').val();

    let permissions=[];

    $('.permission-item:checked').each(function(){

        permissions.push($(this).val());

    });

    $.ajax({

        url:id ? '/roles/'+id : "{{ route('roles.store') }}",

        type:id ? 'PUT' : 'POST',

        data:{
            name:$('#role_name').val(),
            permissions:permissions
        },

        success:function(res){

            $('#roleModal').modal('hide');

            roleTable.ajax.reload(null,false);

            successAlert(res.message);

        },

        error:function(xhr){

            $('#role_name_error').text('');

            if(xhr.status==422){

                let errors=xhr.responseJSON.errors;

                if(errors.name){

                    $('#role_name_error').text(errors.name[0]);

                }

            }else{

                errorAlert();

            }

        }

    });

});

$(document).on('click','.deleteRole',function(){

    let id=$(this).data('id');

    Swal.fire({

        title:'هل تريد حذف الدور؟',

        icon:'warning',

        showCancelButton:true,

        confirmButtonText:'نعم',

        cancelButtonText:'إلغاء'

    }).then((result)=>{

        if(result.isConfirmed){

            $.ajax({

                url:'/roles/'+id,

                type:'DELETE',

                success:function(res){

                    roleTable.ajax.reload(null,false);

                    successAlert(res.message);

                }

            });

        }

    });

});

$(document).on('click','.editRole',function(){

    let id=$(this).data('id');

    $.get('/roles/'+id+'/edit',function(res){

        $('#role_id').val(res.role.id);

        $('#role_name').val(res.role.name);

            $.each(res.permissions,function(index,value){
                $('.permission-item[value="'+value+'"]').prop('checked', true);
            });

            $('.select-group').each(function () {

                let group = $(this).data('group');

                let total = $('.group-' + group).length;

                let checked = $('.group-' + group + ':checked').length;

                $(this).prop('checked', total > 0 && total === checked);

            });

        $('#roleModalTitle').text('تعديل دور');

        $('#roleModal').modal('show');

    });

});

</script>