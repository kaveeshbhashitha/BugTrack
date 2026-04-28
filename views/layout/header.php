<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background: #212529; }
        .sidebar a { color: #adb5bd; text-decoration: none; display: block; padding: 10px 12px; }
        .sidebar a:hover, .sidebar a.active { color: #fff; background: #343a40; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-2 p-0 sidebar">
            <h5 class="text-white p-3 border-bottom mb-0">QA Tool</h5>
            <a href="index.php?route=dashboard">Dashboard</a>
            <a href="index.php?route=projects">Projects</a>
            <a href="index.php?route=test-cases">Test Cases</a>
            <a href="index.php?route=bugs">Bugs</a>
            <a href="index.php?route=exports">Reports / Exports</a>
            <a href="index.php?route=logout">Logout</a>
        </aside>
        <main class="col-md-10 p-4">
            <?php if (!empty($_SESSION['flash_success'])): ?>
                <div class="alert alert-success"><?= htmlspecialchars($_SESSION['flash_success'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php unset($_SESSION['flash_success']); ?>
            <?php endif; ?>
            <?php if (!empty($_SESSION['flash_error'])): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php unset($_SESSION['flash_error']); ?>
            <?php endif; ?>
