USE medisync;

CREATE TABLE agendamentos (
  id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  horario TIME NOT NULL,
  nascimento DATE NOT NULL,
  cpf VARCHAR(14) NOT NULL,
  telefone VARCHAR(20) NOT NULL,
  email VARCHAR(100) NOT NULL,
  data_atendimento DATE NOT NULL,
  forma_atendimento VARCHAR(20) NOT NULL,
  convenio VARCHAR(20) NOT NULL,
  plano_saude VARCHAR(100),
  especialidade VARCHAR(50) NOT NULL,
  data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  usuario_id INT(11) NOT NULL,
  CONSTRAINT fk_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);
