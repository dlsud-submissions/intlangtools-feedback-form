<?php

require_once __DIR__ . "/../controllers/FeedbackController.php";

$controller = new FeedbackController($conn);

$controller->store();

$controller->destroy();

$feedbackList = $controller->index();
