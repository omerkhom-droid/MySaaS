<script>

let userTable;

$(function () {

    loadUsers();

    $('#addUser').click(function () {

        $('#userForm')[0].reset();

        $('#user_id').val('');

        $('#branch_id').html('<option value="">اختر الفرع</option>');

        $('.text-danger').text('');

        $('#modalTitle').text('إضافة مستخدم');

        $('#userModal').modal('show');

    });

});

/*
|--------------------------------------------------------------------------
| تحميل المستخدمين
|--------------------------------------------------------------------------
*/

function loadUsers(){

    userTable = $('#usersTable').DataTable({

        processing:true,
        serverSide:true,
        responsive:true,

        language:{
            url:'//cdn.datatables.net/plug-ins/1.13.8/i18n/ar.json'
        },

        ajax:"{{ route('users.fetch') }}",

        columns:[

            {data:'DT_RowIndex', searchable:false, orderable:false},

            {data:'name'},

            {data:'email'},

            {data:'company_name'},

            {data:'branch_name'},

            {data:'role_name'},

            {data:'status_badge', searchable:false, orderable:false},

            {data:'actions', searchable:false, orderable:false},

        ]

    });

}

/*
|--------------------------------------------------------------------------
| تحميل الفروع حسب الشركة
|--------------------------------------------------------------------------
*/

$('#company_id').change(function(){

    let companyId = $(this).val();

    $('#branch_id').html('<option>جاري التحميل...</option>');

    if(companyId == ''){

        $('#branch_id').html('<option value="">اختر الفرع</option>');

        return;

    }

    $.get('/companies/'+companyId+'/branches',function(branches){

        let html='<option value="">اختر الفرع</option>';

        $.each(branches,function(i,branch){

            html += '<option value="'+branch.id+'">'+branch.branch_name_ar+'</option>';

        });

        $('#branch_id').html(html);

    });

});

/*
|--------------------------------------------------------------------------
| حفظ المستخدم
|--------------------------------------------------------------------------
*/

$('#userForm').submit(function(e){

    e.preventDefault();

    let id = $('#user_id').val();

    let url = id
        ? '/users/'+id
        : "{{ route('users.store') }}";

    let type = id ? 'PUT' : 'POST';

    $.ajax({

        url:url,

        type:type,

        data:{

            company_id:$('#company_id').val(),

            branch_id:$('#branch_id').val(),

            name:$('#name').val(),

            email:$('#email').val(),

            password:$('#password').val(),

            password_confirmation:$('#password_confirmation').val(),

            role:$('#role').val(),

            is_active:$('#is_active').val()

        },

        success:function(res){

            $('#userModal').modal('hide');

            userTable.ajax.reload(null,false);

            successAlert(res.message);

        },

        error:function(xhr){

            $('.text-danger').text('');

            if(xhr.status==422){

                let errors=xhr.responseJSON.errors;

                $.each(errors,function(key,value){

                    $('#'+key+'_error').text(value[0]);

                });

                if(xhr.responseJSON.message){

                    errorAlert(xhr.responseJSON.message);

                }

            }else{

                errorAlert();

            }

        }

    });

});

/*
|--------------------------------------------------------------------------
| تعديل
|--------------------------------------------------------------------------
*/

$(document).on('click','.editUser',function(){

    $('#user_id').val($(this).data('id'));

    $('#name').val($(this).data('name'));

    $('#email').val($(this).data('email'));

    $('#role').val($(this).data('role'));

    $('#is_active').val($(this).data('is_active')==1?'1':'0');

    let companyId=$(this).data('company_id');

    let branchId=$(this).data('branch_id');

    $('#company_id').val(companyId);

    $.get('/companies/'+companyId+'/branches',function(branches){

        let html='<option value="">اختر الفرع</option>';

        $.each(branches,function(i,branch){

            html+='<option value="'+branch.id+'">'+branch.branch_name_ar+'</option>';

        });

        $('#branch_id').html(html);

        $('#branch_id').val(branchId);

    });

    $('#password').val('');

    $('#password_confirmation').val('');

    $('.text-danger').text('');

    $('#modalTitle').text('تعديل مستخدم');

    $('#userModal').modal('show');

});

/*
|--------------------------------------------------------------------------
| حذف
|--------------------------------------------------------------------------
*/

$(document).on('click','.deleteUser',function(){

    let id=$(this).data('id');

    Swal.fire({

        title:'هل تريد حذف المستخدم؟',

        icon:'warning',

        showCancelButton:true,

        confirmButtonText:'نعم',

        cancelButtonText:'إلغاء'

    }).then((result)=>{

        if(result.isConfirmed){

            $.ajax({

                url:'/users/'+id,

                type:'DELETE',

                success:function(res){

                    userTable.ajax.reload(null,false);

                    successAlert(res.message);

                },

                error:function(xhr){

                    if(xhr.responseJSON && xhr.responseJSON.message){

                        errorAlert(xhr.responseJSON.message);

                    }else{

                        errorAlert();

                    }

                }

            });

        }

    });

});

</script>