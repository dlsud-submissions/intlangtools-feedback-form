<?php

session_start();

require_once "src/config/database.php";
require_once "src/models/Feedback.php";
require_once "src/controllers/FeedbackController.php";
require_once "src/routes/feedback.php";

require_once "src/views/partials/header/header.php";

?>

<main>

    <?php

    require_once "src/views/feedback-form/feedback-form.php";

    require_once "src/views/feedback-list/feedback-list.php";

    ?>

</main>

<?php

require_once "src/views/partials/footer/footer.php";

?>
