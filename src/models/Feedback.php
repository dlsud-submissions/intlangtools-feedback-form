<?php

class Feedback
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    /**
     * Create new feedback
     */
    public function create(string $name, string $message): bool
    {
        $sql = "INSERT INTO feedback (name, message)
                VALUES (?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $name, $message);

        return $stmt->execute();
    }

    /**
     * Retrieve all feedback
     */
    public function getAll(): array
    {
        $feedback = [];

        $sql = "SELECT *
                FROM feedback
                ORDER BY created_at DESC";

        $result = $this->conn->query($sql);

        while ($row = $result->fetch_assoc()) {
            $feedback[] = $row;
        }

        return $feedback;
    }

    /**
     * Delete feedback
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM feedback WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}
