<!doctype html>
<html lang="az">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($title) ? $title : 'Xərclərin idarəsi' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('categories') ?>">Xərc İdarəsi</a>
        <div class="navbar-nav">
            <a class="nav-link <?= (isset($active) && $active=='categories') ? 'active' : '' ?>" href="<?= site_url('categories') ?>">Kateqoriyalar</a>
            <a class="nav-link <?= (isset($active) && $active=='currencies') ? 'active' : '' ?>" href="<?= site_url('currencies') ?>">Valyutalar</a>
            <a class="nav-link <?= (isset($active) && $active=='customers')  ? 'active' : '' ?>" href="<?= site_url('customers') ?>">Müştərilər</a>
            <a class="nav-link <?= (isset($active) && $active=='payments')   ? 'active' : '' ?>" href="<?= site_url('payments') ?>">Ödənişlər</a>
            <a class="nav-link <?= (isset($active) && $active=='reports')    ? 'active' : '' ?>" href="<?= site_url('reports') ?>">Hesabat</a>
        </div>
    </div>
</nav>
<div class="container py-4">
