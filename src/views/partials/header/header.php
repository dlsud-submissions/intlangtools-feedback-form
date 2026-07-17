<header class="hero">

    <div class="hero-content">

        <span class="hero-badge">

            PHP • MySQL • MVC

        </span>

        <h1>

            Feedback Form System

        </h1>

        <p>

            Share your thoughts, suggestions, and experiences.
            Every piece of feedback helps us build a better application.

        </p>

    </div>

</header>

<?php if (isset($_SESSION["success"])) : ?>

    <div class="alert alert-success">

        <span class="alert-icon">

            ✓

        </span>

        <div>

            <strong>

                Success

            </strong>

            <p>

                <?= htmlspecialchars($_SESSION["success"]); ?>

            </p>

        </div>

    </div>

    <?php unset($_SESSION["success"]); ?>

<?php endif; ?>

<?php if (isset($_SESSION["error"])) : ?>

    <div class="alert alert-error">

        <span class="alert-icon">

            ✕

        </span>

        <div>

            <strong>

                Error

            </strong>

            <p>

                <?= htmlspecialchars($_SESSION["error"]); ?>

            </p>

        </div>

    </div>

    <?php unset($_SESSION["error"]); ?>

<?php endif; ?>
