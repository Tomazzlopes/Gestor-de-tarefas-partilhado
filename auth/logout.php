<?php
// Inicia a sessão para poder terminar a sessão de demonstração.
session_start();

// Apaga os dados temporários e termina a sessão atual.
$_SESSION = [];
session_destroy();

// Depois de sair, volta à página de início de sessão.
header('Location: login.php');
exit;
