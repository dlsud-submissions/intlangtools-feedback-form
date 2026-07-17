<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Feedback Form System</title>

    <link
        rel="stylesheet"
        href="src/assets/css/style.css">

    <link
        rel="stylesheet"
        href="src/views/partials/header.module.css">

</head>

<body>

<header>

    <h1>Website Feedback</h1>

</header>

<?php if (isset($_SESSION["success"])) : ?>

    <p class="success-message">

        <?= htmlspecialchars($_SESSION["success"]); ?>

    </p>

    <?php unset($_SESSION["success"]); ?>

<?php endif; ?>

<?php if (isset($_SESSION["error"])) : ?>

    <p class="error-message">

        <?= htmlspecialchars($_SESSION["error"]); ?>

    </p>

    <?php unset($_SESSION["error"]); ?>

<?php endif; ?>

<hr>
