<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'medisync'); // Ajuste se seu login/senha forem diferentes

if ($conn->connect_error) {
  die("Erro de conexão: " . $conn->connect_error);
}

$email = $conn->real_escape_string($_POST['email']);
$senha = $_POST['senha'];

// Verifica se o email existe
$sql = "SELECT id, nome, senha FROM usuarios WHERE email = '$email'";
$result = $conn->query($sql);

if ($result->num_rows === 1) {
  $usuario = $result->fetch_assoc();

  // Verifica a senha
  if (password_verify($senha, $usuario['senha'])) {
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];

    // 🔁 Redireciona para a página de agendamento
   header("Location: agendamento.php");
    exit;
  } else {
    $_SESSION['erro'] = "Senha incorreta.";
    header("Location: agendamento.php");
    exit;
  }
} else {
  $_SESSION['erro'] = "Email não encontrado.";
 header("Location: agendamento.php");
  exit;
}

$conn->close();
?>
