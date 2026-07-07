<script>

let table;

$(function () {

    loadTable();

    $('#addSubscription').click(function () {

        $('#subscriptionForm')[0].reset();

        $('#subscription_id').val('');

        $('.text-danger').text('');

        $('#modalTitle').text('إضافة اشتراك');

        $('#subscriptionModal').modal('show');

    });

});

function loadTable(){

    table = $('#subscriptionsTable').DataTable({

        processing:true,

        serverSide:true,

        responsive:true,

        language:{
            url:'//cdn.datatables.net/plug-ins/1.13.8/i18n/ar.json'
        },

        ajax:"{{ route('subscriptions.fetch') }}",

        columns:[

            {data:'DT_RowIndex',searchable:false,orderable:false},

            {data:'name'},

            {data:'type_text'},

            {data:'price'},

            {
                data:'duration_days',
                render:function(data){
                    return data == null ? 'مدى الحياة' : data+' يوم';
                }
            },

            {data:'companies_count'},

            {data:'branches_count'},

            {data:'users_count'},

            {data:'status_badge',orderable:false,searchable:false},

            {data:'actions',orderable:false,searchable:false},

        ]

    });

}

$('#subscriptionForm').submit(function(e){

    e.preventDefault();

    let id=$('#subscription_id').val();

    let url=id
        ? '/subscriptions/'+id
        : "{{ route('subscriptions.store') }}";

    let type=id ? 'PUT' : 'POST';

    $.ajax({

        url:url,

        type:type,

        data:{

            name:$('#name').val(),

            type:$('#type').val(),

            price:$('#price').val(),

            companies_count:$('#companies_count').val(),

            branches_count:$('#branches_count').val(),

            users_count:$('#users_count').val(),

            is_active:$('#is_active').val(),

            notes:$('#notes').val()

        },

        success:function(res){

            $('#subscriptionModal').modal('hide');

            table.ajax.reload(null,false);

            successAlert(res.message);

        },

        error:function(xhr){

            $('.text-danger').text('');

            if(xhr.status==422){

                let errors=xhr.responseJSON.errors;

                $.each(errors,function(key,value){

                    $('#'+key+'_error').text(value[0]);

                });

            }else{

                errorAlert();

            }

        }

    });

});

$(document).on('click','.editSubscription',function(){

    $('#subscription_id').val($(this).data('id'));

    $('#name').val($(this).data('name'));

    $('#type').val($(this).data('type'));

    $('#price').val($(this).data('price'));

    $('#companies_count').val($(this).data('companies_count'));

    $('#branches_count').val($(this).data('branches_count'));

    $('#users_count').val($(this).data('users_count'));

    $('#is_active').val($(this).data('is_active'));

    $('#notes').val($(this).data('notes'));

    $('.text-danger').text('');

    $('#modalTitle').text('تعديل اشتراك');

    $('#subscriptionModal').modal('show');

});

$(document).on('click','.deleteSubscription',function(){

    let id=$(this).data('id');

    Swal.fire({

        title:'هل تريد حذف الاشتراك؟',

        icon:'warning',

        showCancelButton:true,

        confirmButtonText:'نعم',

        cancelButtonText:'إلغاء'

    }).then((result)=>{

        if(result.isConfirmed){

            $.ajax({

                url:'/subscriptions/'+id,

                type:'DELETE',

                success:function(res){

                    table.ajax.reload(null,false);

                    successAlert(res.message);

                },

                error:function(){

                    errorAlert();

                }

            });

        }

    });

});

</script>