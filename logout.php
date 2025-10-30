<?php
    session_start();
    session_destroy();
    session_abort();

    header('Location: login.php'); // Redirect to a login page
    exit();
?>