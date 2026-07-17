<link
    rel="stylesheet"
    href="src/views/feedback-form/feedback-form.module.css">

<section class="feedback-form">

    <div class="feedback-form__header">

        <span class="feedback-form__badge">

            New Feedback

        </span>

        <h2>

            We'd Love Your Feedback

        </h2>

        <p>

            Whether it's a suggestion, compliment, or issue, your feedback helps us
            improve the experience for everyone.

        </p>

    </div>

    <form
        method="POST"
        class="feedback-form__form">

        <div class="input-group">

            <label for="name">

                Full Name

            </label>

            <input
                type="text"
                id="name"
                name="name"
                maxlength="100"
                placeholder="John Doe"
                autocomplete="off"
                required>

        </div>

        <div class="input-group">

            <label for="message">

                Your Feedback

            </label>

            <textarea
                id="message"
                name="message"
                maxlength="255"
                rows="7"
                placeholder="Tell us what you think..."
                required></textarea>

            <small>

                Maximum of 255 characters.

            </small>

        </div>

        <div class="feedback-form__actions">

            <button
                type="submit"
                name="submit">

                <span>

                    Submit Feedback

                </span>

            </button>

        </div>

    </form>

</section>
