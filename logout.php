<?php
session_start();
session_destroy(); // Remove todos os dados da sessão
header("Location: login.html"); // Redireciona para o login
exit;
?>
