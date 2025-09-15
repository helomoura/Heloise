<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Gerenciamento de Tarefas</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f4f4f4;
    }

    /* Navbar */
    nav {
      background-color: #0056b3;
      color: white;
      overflow: hidden;
      padding: 10px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .navbar-title {
      font-size: 18px;
      font-weight: bold;
    }

    .navbar-links a {
      color: white;
      text-decoration: none;
      padding: 14px 16px;
      display: inline-block;
    }

    .navbar-links a:hover {
      background-color: #003f80;
    }

    /* Seções */
    .section {
      display: none;
      padding: 40px 30px;
      width: 50%;
      float: left;
    }

    .section.active {
      display: block;
    }

    h2 {
      margin-bottom: 20px;
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      margin-bottom: 5px;
    }

    .form-group input,
    .form-group select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .form-group input[type="submit"] {
      background-color: #0056b3;
      color: white;
      border: none;
      cursor: pointer;
      font-size: 14px;
      padding: 6px 16px;
      border-radius: 4px;
      width: auto;
    }

    .form-group input[type="submit"]:hover {
      background-color: #003f80;
    }

    @media (max-width: 768px) {
      .section {
        width: 100%;
        float: none;
        padding: 20px;
      }

      nav {
        flex-direction: column;
        align-items: flex-start;
      }

      .navbar-links {
        margin-top: 10px;
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 5px;
      }

      .navbar-links a {
        padding: 10px;
      }
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav>
    <div class="navbar-title">Gerenciamento de Tarefas</div>
    <div class="navbar-links">
      <a href="#cadastro-usuario">Cadastro de Usuário</a>
      <a href="#cadastro-tarefas">Cadastro de Tarefas</a>
      <a href="#gerenciar-tarefas">Gerenciar Tarefas</a>
    </div>
  </nav>

  <!-- Página: Cadastro de Usuário -->
  <div class="section active" id="cadastro-usuario">
    <h2>Cadastro de Usuário</h2>
    <form action="cadastrar_usuario.php" method="POST">
      <div class="form-group">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" placeholder="Digite o nome do usuário" required />
      </div>
      <div class="form-group">
        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" placeholder="Digite o e-mail do usuário" required />
      </div>
      <div class="form-group">
        <input type="submit" value="Cadastrar" />
      </div>
    </form>
  </div>

  <!-- Página: Cadastro de Tarefas -->
  <div class="section" id="cadastro-tarefas">
    <h2>Cadastro de Tarefas</h2>
    <p>Preencha os dados abaixo para adicionar uma nova tarefa ao sistema.</p>
    <form action="cadastrar_tarefa.php" method="POST">
      <div class="form-group">
        <label for="descricao">Descrição da Tarefa:</label>
        <input type="text" id="descricao" name="descricao" placeholder="Descreva a tarefa" required />
      </div>
      <div class="form-group">
        <label for="setor">Setor:</label>
        <select id="setor" name="setor" required>
          <option value="">Selecione um setor</option>
          <option value="TI">TI</option>
          <option value="RH">RH</option>
          <option value="Financeiro">Financeiro</option>
          <option value="Marketing">Marketing</option>
        </select>
      </div>
      <div class="form-group">
        <label for="usuario">Usuário Responsável:</label>
        <input type="text" id="usuario" name="usuario" placeholder="Digite o nome do responsável" required />
      </div>
      <div class="form-group">
        <input type="submit" value="Cadastrar" />
      </div>
    </form>
  </div>

  <!-- Página: Gerenciar Tarefas -->
<div class="section" id="gerenciar-tarefas">
  <h2>Gerenciar</h2>
  <p>Abaixo estão listadas as tarefas cadastradas. Você pode editar ou excluir conforme necessário.</p>

  <table style="width:100%; border-collapse: collapse; margin-top: 20px;">
    <thead>
      <tr style="background-color: #0056b3; color: white;">
        <th style="padding: 10px; border: 1px solid #ccc;">Descrição</th>
        <th style="padding: 10px; border: 1px solid #ccc;">Setor</th>
        <th style="padding: 10px; border: 1px solid #ccc;">Usuário</th>
        <th style="padding: 10px; border: 1px solid #ccc;">Status</th>
        <th style="padding: 10px; border: 1px solid #ccc;">Ações</th>
      </tr>
    </thead>
    <tbody>
      <tr style="background-color: #fff;">
        <td style="padding: 10px; border: 1px solid #ccc;">Atualizar site institucional</td>
        <td style="padding: 10px; border: 1px solid #ccc;">Marketing</td>
        <td style="padding: 10px; border: 1px solid #ccc;">Fernanda</td>
        <td style="padding: 10px; border: 1px solid #ccc;">Em andamento</td>
        <td style="padding: 10px; border: 1px solid #ccc;">
          <button style="padding: 5px 10px; font-size: 12px;">Editar</button>
          <button style="padding: 5px 10px; font-size: 12px; background-color: red; color: white;">Excluir</button>
        </td>
      </tr>
      <tr style="background-color: #f9f9f9;">
        <td style="padding: 10px; border: 1px solid #ccc;">Backup do servidor</td>
        <td style="padding: 10px; border: 1px solid #ccc;">TI</td>
        <td style="padding: 10px; border: 1px solid #ccc;">João</td>
        <td style="padding: 10px; border: 1px solid #ccc;">Concluído</td>
        <td style="padding: 10px; border: 1px solid #ccc;">
          <button style="padding: 5px 10px; font-size: 12px;">Editar</button>
          <button style="padding: 5px 10px; font-size: 12px; background-color: red; color: white;">Excluir</button>
        </td>
      </tr>
    </tbody>
  </table>
</div>


  <script>
    // Alternar entre seções ao clicar nos links da navbar
    const links = document.querySelectorAll('nav a');
    const sections = document.querySelectorAll('.section');

    links.forEach(link => {
      link.addEventListener('click', (e) => {
        e.preventDefault();
        const targetId = e.target.getAttribute('href').substring(1);

        sections.forEach(section => {
          section.classList.remove('active');
        });

        const targetSection = document.getElementById(targetId);
        if (targetSection) {
          targetSection.classList.add('active');
        }
      });
    });
  </script>
</body>
</html>
