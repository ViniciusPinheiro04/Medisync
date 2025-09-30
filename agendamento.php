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
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Agendamento</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Seu CSS personalizado -->
  <link rel="stylesheet" href="CSS/agendamento.css">
</head>
<body>

 <nav class="navbar bg-custom px-4">
  <div class="container-fluid d-flex justify-content-between align-items-center" style="margin-right: 20px;">

    <!-- Nome da marca à esquerda -->
    <span class="navbar-brand text-white mb-0">Medisync</span>

    <!-- Menu dropdown + logo da cobra alinhados à direita -->
    <div class="d-flex align-items-center">

      <!-- Dropdown à esquerda da logo -->
      <div class="dropdown me-2">
        <button class="btn btn-light btn-sm dropdown-toggle" type="button" id="menuDropdown" data-bs-toggle="dropdown" aria-expanded="false"style="margin-right: 38px;">
          Menu
        </button>
        <ul class="dropdown-menu" aria-labelledby="menuDropdown">
          <li><a class="dropdown-item" href="meus_agendamentos.php">Meus Agendamentos</a></li>
          <li><a class="dropdown-item" href="logout.php">Sair</a></li>
        </ul>
      </div>

      <!-- Logo da cobra -->
      <img src="img/logocl.png" alt="Logo" width="50" height="50" class="logo-img">
    </div>
  </div>
</nav>




    <!-- Nome Medisync -->
    <span class="navbar-brand text-white mb-0">Medisync</span>

    <!-- Logo -->
    <img src="img/logocl.png" alt="Logo" width="47" height="50" class="logo-img">
  </div>
</nav>

  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="menu">
      <div class="menu-title" id="menuToggle">
        <span>Agendamento</span>
        <img src="img/seta.png" class="arrow-icon" id="arrowIcon" alt="Seta" />
      </div>
      <ul class="submenu" id="submenu">
        <li data-arquivo="clinico_geral.php">Clínico Geral</li>
        <li data-arquivo="ginecologista.php">Ginecologista</li>
        <li data-arquivo="cardiologista.php">Cardiologista</li>
        <li data-arquivo="dermatologia.php">Dermatologia</li>
        <li data-arquivo="oftalmologista.php">Oftalmologista</li>
        <li data-arquivo="ortopedista.php">Ortopedista</li>
        <li data-arquivo="pediatra.php">Pediatra</li>
        <li data-arquivo="psiquiatra.php">Psiquiatra</li>
      </ul>
    </div>
  </aside>

  <!-- Conteúdo principal -->
  <div class="main-content">
    <div class="white-overlay"></div>
    <div id="conteudo-central" class="center-content">
      <img src="img/cobra2.png" alt="Logo Central" class="logo-central">
      <p class="slogan">Hospital Madisync com você desde 2007</p>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- JS Principal -->
  <script>
    const menuToggle = document.getElementById('menuToggle');
    const submenu = document.getElementById('submenu');
    const arrowIcon = document.getElementById('arrowIcon');

    menuToggle.addEventListener('click', () => {
      submenu.classList.toggle('show');
      arrowIcon.classList.toggle('rotate');
    });

    const especialidades = document.querySelectorAll("#submenu li");
    const conteudoCentral = document.getElementById("conteudo-central");

    especialidades.forEach(item => {
      item.addEventListener("click", () => {
        const nomeArquivo = item.getAttribute("data-arquivo");
        fetch("formularios/" + nomeArquivo)
          .then(response => {
            if (!response.ok) throw new Error("Erro ao carregar o formulário");
            return response.text();
          })
          .then(html => {
            conteudoCentral.innerHTML = `<div class="form-wrapper">${html}</div>`;
          })
          .catch(error => {
            conteudoCentral.innerHTML = "<p style='color:red;'>Erro ao carregar o formulário.</p>";
            console.error(error);
          });
      });
    });

    // Função para selecionar apenas um checkbox por grupo
    function selecionarUnico(el, groupName) {
      const checkboxes = document.querySelectorAll(`input[name="${groupName}"]`);
      checkboxes.forEach(cb => {
        if (cb !== el) cb.checked = false;
      });
    }

    // Função para controlar convênio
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

    // Observer para detectar o carregamento dinâmico de formulário
    const observer = new MutationObserver(() => {
      const botao = document.getElementById("btnEnviar");
      if (botao) {
        botao.addEventListener("click", function () {
          const data = {
            nome: document.getElementById("nome")?.value || '',
            horario: document.getElementById("horario")?.value || '',
            nascimento: document.getElementById("nascimento")?.value || '',
            cpf: document.getElementById("cpf")?.value || '',
            telefone: document.getElementById("telefone")?.value || '',
            email: document.getElementById("email")?.value || '',
            data_atendimento: document.getElementById("data-atendimento")?.value || '',
            forma_atendimento: document.querySelector('input[name="atendimento"]:checked')?.value || '',
            convenio: document.querySelector('input[name="convenio"]:checked')?.value || '',
            plano_saude: '',
            especialidade: document.querySelector("h2")?.textContent.replace("Agendamento ", "") || 'Não informado'
          };

          if (data.convenio === "sus") {
            data.plano_saude = "SUS";
          } else {
            data.plano_saude = document.getElementById("plano-saude-text")?.value || '';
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
            } else {
              alert("Erro ao enviar o agendamento.");
            }
          };

          xhr.onerror = function () {
            alert("Erro de conexão com o servidor.");
          };

          xhr.send(new URLSearchParams(data).toString());
        });
      }
    });

    observer.observe(conteudoCentral, { childList: true, subtree: true });
  </script>
</body>
</html>
