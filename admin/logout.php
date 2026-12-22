<?php
    session_start();
    if(isset($_SESSION['login_admin'])) {
        unset($_SESSION['login_admin']);
        unset($_SESSION['pic']);
        session_destroy();
    }

    header("Location: ../index");

?>
