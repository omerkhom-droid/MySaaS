<!DOCTYPE html>

<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>@yield('title', 'لوحة التحكم')</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

@vite(['resources/css/app.css', 'resources/js/app.js'])

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">

<style>
    body {
        background: #f4f6f9;
        font-family: Tahoma, Arial, sans-serif;
    }

    .admin-sidebar {
        width: 260px;
        height: 100vh;
        background: #111827;
        position: fixed;
        top: 0;
        right: 0;
        z-index: 1000;
        transition: .3s;
    }

    .admin-sidebar .brand {
        height: 70px;
        color: #fff;
        display: flex;
        align-items: center;
        padding: 0 20px;
        border-bottom: 1px solid rgba(255,255,255,.08);
        font-size: 18px;
        font-weight: bold;
    }

    .admin-sidebar a {
        color: #cbd5e1;
        text-decoration: none;
        display: block;
        padding: 13px 22px;
        font-size: 15px;
    }

    .admin-sidebar a:hover,
    .admin-sidebar a.active {
        background: #1f2937;
        color: #fff;
    }

    .admin-main {
        margin-right: 260px;
        min-height: 100vh;
    }

    .admin-header {
        height: 70px;
        background: #fff;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 25px;
        position: sticky;
        top: 0;
        z-index: 900;
    }

    .admin-content {
        padding: 25px;
    }

    .logo-placeholder {
        width: 130px;
        height: 42px;
        border: 1px dashed #bbb;
        border-radius: 8px;
        color: #777;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        background: #fafafa;
    }

    .page-card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        padding: 20px;
        box-shadow: 0 3px 12px rgba(0,0,0,.03);
    }

    .stat-card {
        border-radius: 14px;
        background: #fff;
        border: 1px solid #e5e7eb;
        padding: 20px;
        box-shadow: 0 3px 12px rgba(0,0,0,.03);
    }

    .dataTables_wrapper .dataTables_filter{
        float:left;
        text-align:left;
    }

    .dataTables_wrapper .dataTables_length{
        float:right;
    }

    .dataTables_wrapper .dataTables_info{
        float:right;
        margin-top:10px;
    }

    .dataTables_wrapper .dataTables_paginate{
        float:left;
        margin-top:10px;
    }

    table.dataTable thead th{
        text-align:center;
    }

    table.dataTable tbody td{
        vertical-align:middle;
    }

    .menu-toggle{

    font-weight:bold;

    }

    .submenu{

        display:block;

        padding:10px 50px !important;

        font-size:14px;

        color:#cbd5e1;

    }

    .submenu:hover{

        background:#1f2937;

    }

    .submenu.active{

        background:#2563eb;

        color:#fff !important;

        border-radius:6px;

    }
</style>

@stack('styles')

</head>
<body>

@include('partials.sidebar')

<div class="admin-main">
@include('partials.header')

<main class="admin-content">
    @yield('content')
</main>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

<script>
$.ajaxSetup({
headers: {
'X-CSRF-TOKEN': '{{ csrf_token() }}'
}
});

function successAlert(message) {
Swal.fire({
icon: 'success',
title: message,
timer: 1500,
showConfirmButton: false
});
}

function errorAlert(message = 'حدث خطأ غير متوقع') {
Swal.fire({
icon: 'error',
title: 'خطأ',
text: message
});
}
</script>

@stack('scripts')

</body> </html>