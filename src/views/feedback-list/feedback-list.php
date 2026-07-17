<link
    rel="stylesheet"
    href="src/views/feedback-list/feedback-list.module.css">

<section class="feedback-list">

    <div class="section-header">

        <h2>Recent Feedback</h2>

        <span>
            <?= count($feedbackList) ?>
            Feedback<?= count($feedbackList) !== 1 ? "s" : "" ?>
        </span>

    </div>

    <?php if (empty($feedbackList)) : ?>

        <div class="empty-state">

            <h3>No Feedback Yet</h3>

            <p>
                Be the first person to leave feedback.
            </p>

        </div>

    <?php else : ?>

        <?php foreach ($feedbackList as $feedback) : ?>

            <article class="feedback-card">

                <div class="card-header">

                    <div>

                        <h3>
                            <?= htmlspecialchars($feedback["name"]) ?>
                        </h3>

                        <small>
                            <?= date("F j, Y • g:i A", strtotime($feedback["created_at"])) ?>
                        </small>

                    </div>

                    <a
                        class="delete-btn"
                        href="?delete=<?= $feedback["id"] ?>"
                        onclick="return confirm('Delete this feedback?')">

                        Delete

                    </a>

                </div>

                <p class="feedback-message">

                    <?= nl2br(htmlspecialchars($feedback["message"])) ?>

                </p>

            </article>

        <?php endforeach; ?>

    <?php endif; ?>

</section>
