<script>

let companyTable;

$(function () {

    loadCompanies();

    $('#addCompany').click(function () {

        $('#companyForm')[0].reset();

        $('#company_id').val('');

        $('.text-danger').text('');

        $('#modalTitle').text('إضافة شركة');

        $('#companyModal .nav-link').removeClass('active');
        $('#companyModal .tab-pane').removeClass('show active');

        $('#companyModal .nav-link[data-bs-target="#tab-basic"]').addClass('active');
        $('#tab-basic').addClass('show active');

        $('#companyModal').modal('show');

    });

});

function loadCompanies() {

    companyTable = $('#companiesTable').DataTable({

        processing: true,
        serverSide: true,
        responsive: true,

        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/ar.json'
        },

        ajax: "{{ route('companies.fetch') }}",

        columns: [
            {data:'DT_RowIndex', searchable:false, orderable:false},
            {data:'company_name_ar'},
            {data:'subscription_name'},
            {data:'company_code'},
            {data:'commercial_register'},
            {data:'tax_number'},
            {data:'mobile'},
            {data:'status_badge', searchable:false, orderable:false},
            {data:'actions', searchable:false, orderable:false},
        ]

    });

}

$('#companyForm').submit(function(e) {

    e.preventDefault();

    let id = $('#company_id').val();

    let url = id
        ? '/companies/' + id
        : "{{ route('companies.store') }}";

    let method = id ? 'PUT' : 'POST';

    $.ajax({

        url: url,
        type: method,

        data: {
            subscription_id: $('#subscription_id').val(),
            company_name_ar: $('#company_name_ar').val(),
            company_name_en: $('#company_name_en').val(),
            company_code: $('#company_code').val(),
            commercial_register: $('#commercial_register').val(),
            tax_number: $('#tax_number').val(),
            phone: $('#phone').val(),
            mobile: $('#mobile').val(),
            email: $('#email').val(),
            website: $('#website').val(),
            country: $('#country').val(),
            state: $('#state').val(),
            city: $('#city').val(),
            address: $('#address').val(),
            subscription_start: $('#subscription_start').val(),
            subscription_end: $('#subscription_end').val(),
            is_active: $('#is_active').val()
        },

        success: function(res) {

            $('#companyModal').modal('hide');

            companyTable.ajax.reload(null, false);

            successAlert(res.message);

        },

        error: function(xhr) {

            $('.text-danger').text('');

            if (xhr.status === 422) {

                let errors = xhr.responseJSON.errors;

                $.each(errors, function(key, value) {
                    $('#' + key + '_error').text(value[0]);
                });

            } else {

                errorAlert();

            }

        }

    });

});

$(document).on('click', '.editCompany', function() {

    $('#company_id').val($(this).data('id'));

    $('#subscription_id').val($(this).data('subscription_id'));
    $('#company_name_ar').val($(this).data('company_name_ar'));
    $('#company_name_en').val($(this).data('company_name_en'));
    $('#company_code').val($(this).data('company_code'));
    $('#commercial_register').val($(this).data('commercial_register'));
    $('#tax_number').val($(this).data('tax_number'));
    $('#phone').val($(this).data('phone'));
    $('#mobile').val($(this).data('mobile'));
    $('#email').val($(this).data('email'));
    $('#website').val($(this).data('website'));
    $('#country').val($(this).data('country'));
    $('#state').val($(this).data('state'));
    $('#city').val($(this).data('city'));
    $('#address').val($(this).data('address'));
    $('#subscription_start').val($(this).data('subscription_start'));
    $('#subscription_end').val($(this).data('subscription_end'));
    $('#is_active').val($(this).data('is_active'));

    $('.text-danger').text('');

    $('#modalTitle').text('تعديل شركة');

    $('#companyModal .nav-link').removeClass('active');
    $('#companyModal .tab-pane').removeClass('show active');

    $('#companyModal .nav-link[data-bs-target="#tab-basic"]').addClass('active');
    $('#tab-basic').addClass('show active');

    $('#companyModal').modal('show');

});

$(document).on('click', '.deleteCompany', function() {

    let id = $(this).data('id');

    Swal.fire({
        title: 'هل تريد حذف الشركة؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'نعم',
        cancelButtonText: 'إلغاء'
    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({

                url: '/companies/' + id,

                type: 'DELETE',

                success: function(res) {

                    companyTable.ajax.reload(null, false);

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