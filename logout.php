<?php
    session_start();
    $_SESSION=[];
    session_destroy();
    echo "Sesion cerrada exitosamente, hasta la proxima.";
    echo "<br>";
    echo '<a href="login.php">';
    echo "ir a la pagina de login.";
    echo '</a>';
    
?>