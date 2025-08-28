<?php
session_start();
session_destroy(); // destrói a sessão atual

setcookie("PHPSESSID", "", time()-3600); // apaga o cookie

// Não iniciar nova sessão
// session_start();
// session_regenerate_id();
// unset($_SESSION['statusConectado']);
// unset($_SESSION['login']);

header("Location: index.php");
exit;
?>
