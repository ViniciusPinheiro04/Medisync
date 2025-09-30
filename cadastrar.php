<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'medisync');

if ($conn->connect_error) {
  die("Erro de conexão: " . $conn->connect_error);
}

// Recebe dados do formulário
$nome = $conn->real_escape_string($_POST['nome']);
$email = $conn->real_escape_string($_POST['email']);
$senha = $_POST['senha'];

// Verifica se email já existe
$sql = "SELECT id FROM usuarios WHERE email = '$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // Email já cadastrado
  $_SESSION['erro'] = "Este email já está cadastrado.";
  header("Location: cadastro.html");
  exit;
}

// Criptografa senha
$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

// Insere novo usuário
$sql = "INSERT INTO usuarios (nome, email, senha) VALUES ('$nome', '$email', '$senha_hash')";

if ($conn->query($sql) === TRUE) {
  $_SESSION['sucesso'] = "Cadastro realizado com sucesso!";
  header("Location: login.html");
} else {
  $_SESSION['erro'] = "Erro no cadastro: " . $conn->error;
  header("Location: cadastro.html");
}

$conn->close();
?>