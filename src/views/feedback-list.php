<h2>Submitted Feedback</h2>

<?php if (empty($feedbackList)) : ?>

    <p>No feedback submitted yet.</p>

<?php else : ?>

    <?php foreach ($feedbackList as $feedback) : ?>

        <div class="feedback-card">

            <h3><?= htmlspecialchars($feedback["name"]) ?></h3>

            <small>
                <?= $feedback["created_at"] ?>
            </small>

            <p>
                <?= nl2br(htmlspecialchars($feedback["message"])) ?>
            </p>

            <a
                class="delete-btn"
                href="?delete=<?= $feedback["id"] ?>"
                onclick="return confirm('Delete this feedback?')">
                Delete
            </a>

        </div>

    <?php endforeach; ?>

<?php endif; ?>
