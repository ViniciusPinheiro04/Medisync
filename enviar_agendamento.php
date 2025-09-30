<?php 
session_start();
require 'conexao.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
  echo "Erro: usuário não está logado.";
  exit;
}

$usuario_id        = $_SESSION['usuario_id'];
$nome              = $_POST['nome'] ?? '';
$horario           = $_POST['horario'] ?? '';
$nascimento        = $_POST['nascimento'] ?? '';
$cpf               = $_POST['cpf'] ?? '';
$telefone          = $_POST['telefone'] ?? '';
$email             = $_POST['email'] ?? '';
$data_atendimento  = $_POST['data_atendimento'] ?? '';
$forma_atendimento = $_POST['forma_atendimento'] ?? '';
$convenio          = $_POST['convenio'] ?? '';
$plano_saude       = $_POST['plano_saude'] ?? '';
$especialidade     = $_POST['especialidade'] ?? '';

// Verifica campos obrigatórios
if (
  empty($nome) || empty($horario) || empty($nascimento) || empty($cpf) || 
  empty($telefone) || empty($email) || empty($data_atendimento) || 
  empty($forma_atendimento) || empty($convenio) || empty($especialidade)
) {
  echo "Todos os campos obrigatórios devem ser preenchidos.";
  exit;
}

// Validação e formatação do telefone
$telefone_numerico = preg_replace('/\D/', '', $telefone);
if (strlen($telefone_numerico) !== 11) {
  echo "O telefone deve conter exatamente 11 dígitos.";
  exit;
}
$telefone_formatado = '(' . substr($telefone_numerico, 0, 2) . ') ' . substr($telefone_numerico, 2, 5) . '-' . substr($telefone_numerico, 7);
$telefone = $telefone_formatado;

// Validação de CPF
function validarCPF($cpf) {
  $cpf = preg_replace('/[^0-9]/', '', $cpf);
  if (strlen($cpf) != 11 || preg_match('/(\d)\1{10}/', $cpf)) return false;
  for ($t = 9; $t < 11; $t++) {
    $d = 0;
    for ($c = 0; $c < $t; $c++) {
      $d += $cpf[$c] * (($t + 1) - $c);
    }
    $d = ((10 * $d) % 11) % 10;
    if ($cpf[$c] != $d) return false;
  }
  return true;
}

if (!validarCPF($cpf)) {
  echo "CPF inválido.";
  exit;
}

// Verifica se já existe agendamento com a mesma especialidade e data
try {
  $verifica = $pdo->prepare("SELECT COUNT(*) FROM agendamentos WHERE data_atendimento = :data AND especialidade = :esp");
  $verifica->execute([
    ':data' => $data_atendimento,
    ':esp'  => $especialidade
  ]);

  if ($verifica->fetchColumn() > 0) {
    echo "Já existe um agendamento para esta especialidade nesta data.";
    exit;
  }

  // Inserção com usuário_id incluído
  $stmt = $pdo->prepare("INSERT INTO agendamentos 
    (usuario_id, nome, horario, nascimento, cpf, telefone, email, data_atendimento, forma_atendimento, convenio, plano_saude, especialidade)
    VALUES 
    (:usuario_id, :nome, :horario, :nascimento, :cpf, :telefone, :email, :data_atendimento, :forma_atendimento, :convenio, :plano_saude, :especialidade)
  ");

  $stmt->execute([
    ':usuario_id'        => $usuario_id,
    ':nome'              => $nome,
    ':horario'           => $horario,
    ':nascimento'        => $nascimento,
    ':cpf'               => $cpf,
    ':telefone'          => $telefone,
    ':email'             => $email,
    ':data_atendimento'  => $data_atendimento,
    ':forma_atendimento' => $forma_atendimento,
    ':convenio'          => $convenio,
    ':plano_saude'       => $plano_saude,
    ':especialidade'     => $especialidade
  ]);

  echo "Agendamento realizado com sucesso!";

} catch (PDOException $e) {
  echo "Erro ao salvar agendamento: " . $e->getMessage();
}
?>
