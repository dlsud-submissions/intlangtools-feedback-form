<link
    rel="stylesheet"
    href="src/views/feedback-list/feedback-list.module.css">

<section class="feedback-list">

    <div class="feedback-list__header">

        <div>

            <span class="feedback-list__badge">

                Community Feedback

            </span>

            <h2>

                Recent Feedback

            </h2>

            <p>

                Browse the latest suggestions and experiences shared by our users.

            </p>

        </div>

        <div class="feedback-list__count">

            <?= count($feedbackList) ?>

        </div>

    </div>

    <?php if (empty($feedbackList)) : ?>

        <div class="feedback-list__empty">

            <div class="feedback-list__empty-icon">

                💬

            </div>

            <h3>

                No Feedback Yet

            </h3>

            <p>

                There aren't any feedback submissions yet.
                Be the first to share your thoughts!

            </p>

        </div>

    <?php else : ?>

        <div class="feedback-list__grid">

            <?php foreach ($feedbackList as $feedback) : ?>

                <article class="feedback-card">

                    <div class="feedback-card__header">

                        <div>

                            <h3>

                                <?= htmlspecialchars($feedback["name"]) ?>

                            </h3>

                            <span>

                                <?= date("F j, Y \\a\\t g:i A", strtotime($feedback["created_at"])) ?>

                            </span>

                        </div>

                        <a
                            href="?delete=<?= $feedback["id"] ?>"
                            class="feedback-card__delete"
                            onclick="return confirm('Delete this feedback?');">

                            Delete

                        </a>

                    </div>

                    <div class="feedback-card__body">

                        <p>

                            <?= nl2br(htmlspecialchars($feedback["message"])) ?>

                        </p>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>
