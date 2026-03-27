<?php

session_start();
unset($_SESSION["uid"]);
unset($_SESSION["pass"]);

setcookie('clouderp','',time()- (10 * 365 * 24 * 60 * 60));


session_destroy();

header("Location:index.php");
exit;

?>
