<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title><?= esc($title ?? 'PlasticMoPointsMo'); ?></title>

<!-- Google Font -->
<link rel="stylesheet"
href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700">

<!-- Font Awesome -->
<link rel="stylesheet"
href="<?= base_url('assets/adminlte/plugins/fontawesome-free/css/all.min.css'); ?>">

<!-- AdminLTE -->
<link rel="stylesheet"
href="<?= base_url('assets/adminlte/dist/css/adminlte.min.css'); ?>">

<!-- SweetAlert2 -->
<link rel="stylesheet"
href="<?= base_url('assets/sweetalert2/sweetalert2.min.css'); ?>">

<!-- Sidebar -->
<link rel="stylesheet"
href="<?= base_url('assets/css/sidebar.css'); ?>">

<?php if(isset($css)): ?>
<link rel="stylesheet"
href="<?= base_url('assets/css/' . $css); ?>">
<?php endif; ?>

</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">