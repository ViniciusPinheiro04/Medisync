<?php
session_start();
require 'conexao.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
  header("Location: login.html");
  exit;
}

$usuario_id = $_SESSION['usuario_id'];
$usuario_nome = $_SESSION['usuario_nome'];

// Busca os agendamentos do usuário
$stmt = $pdo->prepare("SELECT * FROM agendamentos WHERE usuario_id = :usuario_id ORDER BY data_atendimento ASC");
$stmt->execute([':usuario_id' => $usuario_id]);
$agendamentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Meus Agendamentos - Medisync</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f0f8ff;
      padding: 30px;
    }

    .btn-voltar {
      background-color: #002a64;
      color: white;
      text-decoration: none;
      padding: 8px 16px;
      border-radius: 5px;
      font-weight: bold;
      transition: background-color 0.2s ease;
    }

    .btn-voltar:hover {
      background-color: #001a44;
    }

    h2 {
      color: #002a64;
      margin-top: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background-color: white;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    th, td {
      padding: 12px 15px;
      border-bottom: 1px solid #ddd;
      text-align: center;
    }

    th {
      background-color: #002a64;
      color: white;
    }

    form {
      margin: 0;
    }

    .btn-desagendar {
      background-color: #d9534f;
      color: white;
      border: none;
      padding: 6px 12px;
      border-radius: 4px;
      cursor: pointer;
    }

    .btn-desagendar:hover {
      background-color: #c9302c;
    }

    .vazio {
      margin-top: 20px;
      color: #555;
    }
  </style>
</head>
<body>

  <!-- Botão Voltar -->
  <a href="agendamento.php" class="btn-voltar">← Voltar para Agendamento</a>

  <h2>Olá, <?= htmlspecialchars($usuario_nome) ?>! Aqui estão seus agendamentos:</h2>

  <?php if (count($agendamentos) > 0): ?>
    <table>
      <thead>
        <tr>
          <th>Especialidade</th>
          <th>Data</th>
          <th>Horário</th>
          <th>Forma</th>
          <th>Convênio</th>
          <th>Desagendar</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($agendamentos as $ag): ?>
          <tr>
            <td><?= htmlspecialchars($ag['especialidade']) ?></td>
            <td><?= date('d/m/Y', strtotime($ag['data_atendimento'])) ?></td>
            <td><?= htmlspecialchars($ag['horario']) ?></td>
            <td><?= htmlspecialchars($ag['forma_atendimento']) ?></td>
            <td><?= htmlspecialchars($ag['convenio']) ?></td>
            <td>
              <form method="post" action="excluir_agendamento.php">
                <input type="hidden" name="id" value="<?= $ag['id'] ?>">
                <button type="submit" class="btn-desagendar" onclick="return confirm('Tem certeza que deseja desagendar?')">Desagendar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p class="vazio">Você não possui agendamentos.</p>
  <?php endif; ?>
</body>
</html>
