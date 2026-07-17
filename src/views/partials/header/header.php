<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Feedback Form System</title>

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="src/views/partials/header/header.module.css">

</head>

<body>

<div class="app">

    <header class="hero">

        <div class="hero-content">

            <span class="hero-badge">

                PHP • MySQL • MVC

            </span>

            <h1>

                Feedback Form System

            </h1>

            <p>

                Help us improve by sharing your feedback, ideas, and suggestions.

            </p>

        </div>

    </header>

    <?php if (isset($_SESSION["success"])) : ?>

        <div class="alert alert-success">

            <span>✔</span>

            <p>

                <?= htmlspecialchars($_SESSION["success"]); ?>

            </p>

        </div>

        <?php unset($_SESSION["success"]); ?>

    <?php endif; ?>

    <?php if (isset($_SESSION["error"])) : ?>

        <div class="alert alert-error">

            <span>✖</span>

            <p>

                <?= htmlspecialchars($_SESSION["error"]); ?>

            </p>

        </div>

        <?php unset($_SESSION["error"]); ?>

    <?php endif; ?>
