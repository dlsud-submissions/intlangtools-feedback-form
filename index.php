<?php

session_start();

require_once "src/config/database.php";

require_once "src/models/Feedback.php";

require_once "src/controllers/FeedbackController.php";

require_once "src/routes/feedback.php";

?>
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

    <link
        rel="stylesheet"
        href="src/views/partials/footer/footer.module.css">

    <link
        rel="stylesheet"
        href="src/views/feedback-form/feedback-form.module.css">

    <link
        rel="stylesheet"
        href="src/views/feedback-list/feedback-list.module.css">

</head>

<body>

<div class="app">

    <?php require_once "src/views/partials/header/header.php"; ?>

    <main class="main-content">

        <?php require_once "src/views/feedback-form/feedback-form.php"; ?>

        <?php require_once "src/views/feedback-list/feedback-list.php"; ?>

    </main>

    <?php require_once "src/views/partials/footer/footer.php"; ?>

</div>

</body>

</html>
