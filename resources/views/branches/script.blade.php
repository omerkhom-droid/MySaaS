<script>

let branchTable;

$(function () {

    loadBranches();

    $('#addBranch').click(function () {

        $('#branchForm')[0].reset();

        $('#branch_id').val('');

        $('.text-danger').text('');

        $('#modalTitle').text('إضافة فرع');

        $('#branchModal .nav-link').removeClass('active');
        $('#branchModal .tab-pane').removeClass('show active');

        $('#branchModal .nav-link[data-bs-target="#tab-basic"]').addClass('active');
        $('#tab-basic').addClass('show active');

        $('#branchModal').modal('show');

    });

});

function loadBranches() {

    branchTable = $('#branchesTable').DataTable({

        processing: true,
        serverSide: true,
        responsive: true,

        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/ar.json'
        },

        ajax: "{{ route('branches.fetch') }}",

        columns: [

            {data:'DT_RowIndex', searchable:false, orderable:false},

            {data:'company_name'},

            {data:'branch_name_ar'},

            {data:'branch_code'},

            {data:'mobile'},

            {data:'main_branch', searchable:false, orderable:false},

            {data:'status_badge', searchable:false, orderable:false},

            {data:'actions', searchable:false, orderable:false},

        ]

    });

}

$('#branchForm').submit(function(e){

    e.preventDefault();

    let id = $('#branch_id').val();

    let url = id
        ? '/branches/' + id
        : "{{ route('branches.store') }}";

    let type = id ? 'PUT' : 'POST';

    $.ajax({

        url: url,

        type: type,

        data: {

            company_id: $('#company_id').val(),

            branch_name_ar: $('#branch_name_ar').val(),
            branch_name_en: $('#branch_name_en').val(),

            branch_code: $('#branch_code').val(),

            commercial_register: $('#commercial_register').val(),
            tax_number: $('#tax_number').val(),

            phone: $('#phone').val(),
            mobile: $('#mobile').val(),
            email: $('#email').val(),

            country: $('#country').val(),
            state: $('#state').val(),
            city: $('#city').val(),
            address: $('#address').val(),

            latitude: $('#latitude').val(),
            longitude: $('#longitude').val(),

            is_main: $('#is_main').val(),
            is_active: $('#is_active').val()

        },

        success:function(res){

            $('#branchModal').modal('hide');

            branchTable.ajax.reload(null,false);

            successAlert(res.message);

        },

        error:function(xhr){

            $('.text-danger').text('');

            if(xhr.status==422){

                let errors = xhr.responseJSON.errors;

                $.each(errors,function(key,value){

                    $('#' + key + '_error').text(value[0]);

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

$(document).on('click','.editBranch',function(){

    $('#branch_id').val($(this).data('id'));

    $('#company_id').val($(this).data('company_id'));

    $('#branch_name_ar').val($(this).data('branch_name_ar'));
    $('#branch_name_en').val($(this).data('branch_name_en'));

    $('#branch_code').val($(this).data('branch_code'));

    $('#commercial_register').val($(this).data('commercial_register'));
    $('#tax_number').val($(this).data('tax_number'));

    $('#phone').val($(this).data('phone'));
    $('#mobile').val($(this).data('mobile'));
    $('#email').val($(this).data('email'));

    $('#country').val($(this).data('country'));
    $('#state').val($(this).data('state'));
    $('#city').val($(this).data('city'));
    $('#address').val($(this).data('address'));

    $('#latitude').val($(this).data('latitude'));
    $('#longitude').val($(this).data('longitude'));
    
    $('#is_main').val($(this).data('is_main') ? '1' : '0');
    $('#is_active').val($(this).data('is_active') == 1 ? '1' : '0');

    $('.text-danger').text('');

    $('#modalTitle').text('تعديل فرع');

    $('#branchModal .nav-link').removeClass('active');
    $('#branchModal .tab-pane').removeClass('show active');

    $('#branchModal .nav-link[data-bs-target="#tab-basic"]').addClass('active');
    $('#tab-basic').addClass('show active');

    $('#branchModal').modal('show');

});

$(document).on('click','.deleteBranch',function(){

    let id = $(this).data('id');

    Swal.fire({

        title:'هل تريد حذف الفرع؟',

        icon:'warning',

        showCancelButton:true,

        confirmButtonText:'نعم',

        cancelButtonText:'إلغاء'

    }).then((result)=>{

        if(result.isConfirmed){

            $.ajax({

                url:'/branches/' + id,

                type:'DELETE',

                success:function(res){

                    branchTable.ajax.reload(null,false);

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