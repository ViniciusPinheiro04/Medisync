<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
  // Se não estiver logado, redireciona para o login
  header("Location: login.html");
  exit;
}
?>



<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Agendamento Oftalmologista</title>
  <style>
    .form-wrapper {
      font-family: 'Poppins', sans-serif;
    }

    .form-wrapper .form-container {
      background-color: #002a64;
      color: white;
      padding: 30px;
      border-radius: 15px;
      width: 550px;
      min-height: 470px;
      margin: 0 auto;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    .form-wrapper .form-container h2 {
      text-align: center;
      margin-bottom: 25px;
      font-size: 22px;
    }

    .form-wrapper .form-row {
      display: flex;
      justify-content: space-between;
      gap: 15px;
      margin-bottom: 15px;
      flex-wrap: wrap;
    }

    .form-wrapper .form-group {
      flex: 1;
      min-width: 220px;
      position: relative;
    }

    .form-wrapper label {
      display: block;
      margin-bottom: 5px;
      font-weight: 500;
      font-size: 14px;
      text-align: left;
    }

    .form-wrapper input[type="text"],
    .form-wrapper input[type="date"],
    .form-wrapper input[type="email"],
    .form-wrapper input[type="time"] {
      width: 100%;
      padding: 6px 10px;
      font-size: 14px;
      border: none;
      border-radius: 8px;
      outline: none;
    }

    .form-wrapper .checkbox-group {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .form-wrapper .checkbox-group label {
      font-weight: normal;
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 14px;
    }

    .form-wrapper .hidden {
      display: none;
    }

    .form-wrapper #plano-saude-text {
      position: absolute;
      top: 60px;
      left: 0;
      width: 100%;
      padding: 6px 10px;
      font-size: 14px;
      border: none;
      border-radius: 8px;
      outline: none;
      background-color: white;
      color: #002a64;
      z-index: 1;
    }

    .form-wrapper .btn-enviar {
      background-color: white;
      color: #002a64;
      font-weight: bold;
      padding: 6px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 14px;
      margin-top: 20px;
      align-self: flex-end;
      height: 40px;
    }

    .form-wrapper .row-final {
      align-items: flex-start;
      margin-top: 0;
    }
  </style>
</head>
<body>
  <div class="form-wrapper">
    <div class="form-container">
      <h2>Agendamento Oftalmologista</h2>

      <div class="form-row">
        <div class="form-group">
          <label for="nome">Nome completo:</label>
          <input type="text" id="nome" required>
        </div>
        <div class="form-group">
          <label for="horario">Horário preferencial:</label>
          <input type="time" id="horario" min="01:00" max="23:59" required>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="nascimento">Data de nascimento:</label>
          <input type="date" id="nascimento" required>
        </div>
        <div class="form-group">
          <label for="cpf">CPF:</label>
          <input type="text" id="cpf" required>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="telefone">Telefone para contato:</label>
          <input type="text" id="telefone" required maxlength="15">
        </div>
        <div class="form-group">
          <label for="email">E-mail:</label>
          <input type="email" id="email" required>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Convênio médico:</label>
          <div class="checkbox-group">
            <label><input type="checkbox" name="convenio" value="particular" onclick="selecionarConvenio(this)"> Particular</label>
            <label><input type="checkbox" name="convenio" value="sus" onclick="selecionarConvenio(this)"> SUS</label>
            <input type="text" id="plano-saude-text" class="hidden" placeholder="Informe seu plano de saúde">
          </div>
        </div>
        <div class="form-group">
          <label for="data-atendimento">Data desejada para o atendimento:</label>
          <input type="date" id="data-atendimento" required>
        </div>
      </div>

      <div class="form-row row-final">
        <div class="form-group">
          <label>Forma de atendimento:</label>
          <div class="checkbox-group">
            <label><input type="checkbox" name="atendimento" value="presencial" onclick="selecionarUnico(this, 'atendimento')"> Presencial</label>
            <label><input type="checkbox" name="atendimento" value="teleconsulta" onclick="selecionarUnico(this, 'atendimento')"> Teleconsulta</label>
          </div>
        </div>
        <button type="button" id="btnEnviar" class="btn-enviar">Enviar</button>
      </div>
    </div>
  </div>

  <script>
    function selecionarUnico(el, groupName) {
      const checkboxes = document.querySelectorAll(`input[name="${groupName}"]`);
      checkboxes.forEach(cb => {
        if (cb !== el) cb.checked = false;
      });
    }

    function selecionarConvenio(el) {
      const checkboxes = document.querySelectorAll('input[name="convenio"]');
      checkboxes.forEach(cb => {
        if (cb !== el) cb.checked = false;
      });

      const planoInput = document.getElementById("plano-saude-text");
      if (el.value === "particular" && el.checked) {
        planoInput.classList.remove("hidden");
      } else {
        planoInput.classList.add("hidden");
      }
    }

    function formatarTelefone(numero) {
      const apenasNumeros = numero.replace(/\D/g, '');
      if (apenasNumeros.length !== 11) return null;
      return `(${apenasNumeros.slice(0, 2)}) ${apenasNumeros.slice(2, 7)}-${apenasNumeros.slice(7)}`;
    }

    function limparFormulario() {
      const campos = document.querySelectorAll("input");
      campos.forEach(input => {
        if (input.type === "checkbox") {
          input.checked = false;
        } else {
          input.value = "";
        }
      });

      const plano = document.getElementById("plano-saude-text");
      plano.classList.add("hidden");
    }

    document.getElementById("btnEnviar").addEventListener("click", function () {
      const telefoneRaw = document.getElementById("telefone").value;
      const telefoneFormatado = formatarTelefone(telefoneRaw);
      if (!telefoneFormatado) {
        alert("O telefone deve conter 11 números. Ex: (11) 98765-4321");
        return;
      }

      const data = {
        nome: document.getElementById("nome").value,
        horario: document.getElementById("horario").value,
        nascimento: document.getElementById("nascimento").value,
        cpf: document.getElementById("cpf").value,
        telefone: telefoneFormatado,
        email: document.getElementById("email").value,
        data_atendimento: document.getElementById("data-atendimento").value,
        forma_atendimento: document.querySelector('input[name="atendimento"]:checked')?.value || '',
        convenio: document.querySelector('input[name="convenio"]:checked')?.value || '',
        plano_saude: '',
        especialidade: 'Oftalmologista'
      };

      if (data.convenio === 'sus') {
        data.plano_saude = 'SUS';
      } else {
        data.plano_saude = document.getElementById("plano-saude-text").value || '';
      }

      for (const key in data) {
        if (key !== "plano_saude" && !data[key]) {
          alert("Por favor, preencha todos os campos obrigatórios.");
          return;
        }
      }

      const xhr = new XMLHttpRequest();
      xhr.open("POST", "enviar_agendamento.php", true);
      xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

      xhr.onload = function () {
        if (xhr.status === 200) {
          alert(xhr.responseText);
          limparFormulario();
        } else {
          alert("Erro ao enviar o agendamento.");
        }
      };

      xhr.onerror = function () {
        alert("Erro na conexão com o servidor.");
      };

      xhr.send(new URLSearchParams(data).toString());
    });
  </script>
</body>
</html>
