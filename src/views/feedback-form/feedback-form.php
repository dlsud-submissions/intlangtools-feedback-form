<link
    rel="stylesheet"
    href="src/views/feedback-form/feedback-form.module.css">

<section class="feedback-form-container">

    <h2>Share Your Feedback</h2>

    <p class="subtitle">
        We'd love to hear your thoughts and suggestions.
    </p>

    <form method="POST">

        <div class="form-group">

            <label for="name">
                Name
            </label>

            <input
                id="name"
                type="text"
                name="name"
                maxlength="100"
                placeholder="Enter your name"
                required>

        </div>

        <div class="form-group">

            <label for="message">
                Feedback
            </label>

            <textarea
                id="message"
                name="message"
                maxlength="255"
                rows="6"
                placeholder="Write your feedback..."
                required></textarea>

        </div>

        <button
            type="submit"
            name="submit">
            Submit Feedback
        </button>

    </form>

</section>
