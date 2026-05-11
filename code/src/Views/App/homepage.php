<?php
ob_start();
?>

<main>
    <p>Hello, Homepage!</p>
</main>

<?php

$content = ob_get_clean();
require VIEWS . 'layout.php';