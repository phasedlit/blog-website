<?php

// Start the session if it has not already been started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Check whether the administrator is logged in
if (
    !isset($_SESSION['admin']) ||
    !is_string($_SESSION['admin']) ||
    $_SESSION['admin'] === ''
) {
    header("Location: ../login.php");
    exit();
}

?>
