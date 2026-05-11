<?php
ob_start();
?>

<main>
    <p>Hello, Vehicule!</p>
</main>

<?php

$content = ob_get_clean();
require VIEWS . 'layout.php';