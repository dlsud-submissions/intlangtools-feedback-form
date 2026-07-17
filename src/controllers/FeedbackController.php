<?php

require_once __DIR__ . "/../models/Feedback.php";

class FeedbackController
{
    private Feedback $feedbackModel;

    public function __construct(mysqli $conn)
    {
        $this->feedbackModel = new Feedback($conn);
    }

    public function store(): void
    {
        if (!isset($_POST["submit"])) {
            return;
        }

        $name = trim($_POST["name"]);
        $message = trim($_POST["message"]);

        if ($name === "" || $message === "") {
            $_SESSION["error"] = "Please fill in all fields.";
            return;
        }

        if (strlen($message) > 255) {
            $_SESSION["error"] = "Message must not exceed 255 characters.";
            return;
        }

        if ($this->feedbackModel->create($name, $message)) {
            $_SESSION["success"] = "Feedback submitted successfully.";
        } else {
            $_SESSION["error"] = "Failed to submit feedback.";
        }

        header("Location: index.php");
        exit;
    }

    public function index(): array
    {
        return $this->feedbackModel->getAll();
    }

    public function destroy(): void
    {
        if (!isset($_GET["delete"])) {
            return;
        }

        $id = (int) $_GET["delete"];

        if ($this->feedbackModel->delete($id)) {
            $_SESSION["success"] = "Feedback deleted successfully.";
        } else {
            $_SESSION["error"] = "Unable to delete feedback.";
        }

        header("Location: index.php");
        exit;
    }
}
