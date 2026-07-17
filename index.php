<?php

session_start();

require_once "src/config/database.php";
require_once "src/models/Feedback.php";
require_once "src/controllers/FeedbackController.php";
require_once "src/routes/feedback.php";

echo "<h1>Feedback Form System</h1>";
echo "<p>Project setup completed.</p>";
