<?php

require_once __DIR__ . "/../controllers/FeedbackController.php";

$controller = new FeedbackController($conn);

$controller->store();

$feedbackList = $controller->index();
