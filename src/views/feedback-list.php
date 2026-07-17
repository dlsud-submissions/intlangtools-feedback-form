<h2>Submitted Feedback</h2>

<?php if (empty($feedbackList)) : ?>

    <p>No feedback submitted yet.</p>

<?php else : ?>

    <?php foreach ($feedbackList as $feedback) : ?>

        <div>

            <strong><?= htmlspecialchars($feedback["name"]) ?></strong>

            <br>

            <small>
                <?= $feedback["created_at"] ?>
            </small>

            <p>
                <?= nl2br(htmlspecialchars($feedback["message"])) ?>
            </p>

            <hr>

        </div>

    <?php endforeach; ?>

<?php endif; ?>
