<?php
    if (!isset($_SESSION)) {
        session_start();
      }
    $_SESSION = [];
    session_unset();
    session_destroy();

    echo "<script>location = 'login.php'</script>";
?>