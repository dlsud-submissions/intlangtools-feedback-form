<?php

session_start();

require_once "src/config/database.php";
require_once "src/models/Feedback.php";
require_once "src/controllers/FeedbackController.php";
require_once "src/routes/feedback.php";

require "src/views/partials/header/header.php";
require "src/views/feedback-form/feedback-form.php";
require "src/views/feedback-list/feedback-list.php";
require "src/views/partials/footer/footer.php";
