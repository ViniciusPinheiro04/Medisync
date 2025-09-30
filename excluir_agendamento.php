<?php
session_start();
require 'conexao.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
  header("Location: login.html");
  exit;
}

// Verifica se o ID foi enviado via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
  $id = (int) $_POST['id'];
  $usuario_id = $_SESSION['usuario_id'];

  // Exclui o agendamento apenas se ele pertencer ao usuário logado
  $stmt = $pdo->prepare("DELETE FROM agendamentos WHERE id = :id AND usuario_id = :usuario_id");
  $stmt->execute([
    ':id' => $id,
    ':usuario_id' => $usuario_id
  ]);
}

// Redireciona de volta para a página de agendamentos do usuário
header("Location: meus_agendamentos.php");
exit;
