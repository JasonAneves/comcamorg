<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lista de Telefones</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary-color: #4361ee;
      --secondary-color: #3a0ca3;
      --accent-color: #f72585;
      --light-bg: #f8f9fa;
      --dark-text: #212529;
      --light-text: #f8f9fa;
      --card-shadow: 0 10px 20px rgba(0, 0, 0, 0.12);
      --hover-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
      --transition: all 0.3s ease;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      color: var(--dark-text);
      min-height: 100vh;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 20px;
    }

    .header {
      text-align: center;
      margin-bottom: 40px;
      position: relative;
      padding-bottom: 20px;
    }

    .header h1 {
      font-size: 2.8rem;
      font-weight: 800;
      color: var(--secondary-color);
      margin-bottom: 10px;
      letter-spacing: -0.5px;
    }

    .header::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 100px;
      height: 5px;
      background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
      border-radius: 10px;
    }

    .search-box {
      max-width: 500px;
      margin: 0 auto 30px;
      position: relative;
    }

    .search-input {
      width: 100%;
      padding: 15px 20px 15px 50px;
      border: none;
      border-radius: 50px;
      font-size: 1.1rem;
      box-shadow: var(--card-shadow);
      transition: var(--transition);
    }

    .search-input:focus {
      outline: none;
      box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.3), var(--hover-shadow);
    }

    .search-icon {
      position: absolute;
      left: 20px;
      top: 50%;
      transform: translateY(-50%);
      color: #6c757d;
    }

    .phone-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 25px;
    }

    .phone-card {
      background: white;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: var(--card-shadow);
      transition: var(--transition);
      display: flex;
      flex-direction: column;
    }

    .phone-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--hover-shadow);
    }

    .card-header {
      background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
      color: white;
      padding: 20px;
      text-align: center;
    }

    .card-header h3 {
      font-size: 1.4rem;
      font-weight: 600;
      margin: 0;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .card-body {
      padding: 25px 20px;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }

    .phone-number {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--secondary-color);
      margin: 15px 0;
      direction: ltr;
      text-align: center;
    }

    .phone-icon {
      width: 60px;
      height: 60px;
      background: var(--light-bg);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 15px;
    }

    .phone-icon i {
      font-size: 1.8rem;
      color: var(--primary-color);
    }

    .card-footer {
      padding: 15px 20px;
      background: var(--light-bg);
      text-align: center;
    }

    .call-button {
      display: inline-block;
      padding: 12px 25px;
      background: var(--accent-color);
      color: white;
      text-decoration: none;
      border-radius: 50px;
      font-weight: 600;
      transition: var(--transition);
      box-shadow: 0 4px 8px rgba(247, 37, 133, 0.3);
    }

    .call-button:hover {
      background: #ff0676;
      transform: translateY(-2px);
      box-shadow: 0 6px 12px rgba(247, 37, 133, 0.4);
    }

    .no-results {
      grid-column: 1 / -1;
      text-align: center;
      padding: 40px;
      background: white;
      border-radius: 16px;
      box-shadow: var(--card-shadow);
    }

    .no-results i {
      font-size: 3rem;
      color: #dee2e6;
      margin-bottom: 15px;
    }

    .no-results p {
      font-size: 1.2rem;
      color: #6c757d;
    }

    @media (max-width: 768px) {
      .phone-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
      }

      .header h1 {
        font-size: 2.2rem;
      }

      .phone-number {
        font-size: 1.3rem;
      }
    }

    @media (max-width: 576px) {
      .container {
        padding: 15px;
      }

      .header {
        margin-bottom: 30px;
      }

      .phone-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="header">
      <h1>Nossos Telefones</h1>
      <p>Entre em contato conosco através dos nossos canais</p>
    </div>

    <div class="search-box">
      <input type="text" class="search-input" placeholder="Buscar telefone " id="searchInput">
    </div>

    <div class="phone-grid">
      <?php
      // Conexão com o banco de dados e consulta
      $tabela = "telefone";
      $objTelefone = Conexao::chamar()->prepare("SELECT * FROM {$tabela} WHERE status_registro = :status_registro ");
      $objTelefone->bindValue(":status_registro", "A", PDO::PARAM_STR);
      $objTelefone->execute();
      $geralTelefone = $objTelefone->fetchAll(PDO::FETCH_ASSOC);

      // Verifica se há resultados
      if (count($geralTelefone) > 0) {
        foreach ($geralTelefone as $telefone) {
      ?>
          <div class="phone-card">
            <div class="card-header">
              <h3><?= htmlspecialchars($telefone['descricao']) ?></h3>
            </div>
            <div class="card-body">
              <div class="phone-icon">
                <i class="fas fa-phone-alt"></i>
              </div>
              <div class="phone-number"><?= htmlspecialchars($telefone['telefone']) ?></div>
            </div>
            <div class="card-footer">
              <a href="tel:<?= preg_replace('/[^0-9]/', '', $telefone['telefone']) ?>" class="call-button">Ligar Agora</a>
            </div>
          </div>
      <?php
        }
      } else {
        // Mensagem se não houver telefones
        echo '<div class="no-results">';
        echo '<i class="fas fa-phone-slash"></i>';
        echo '<p>Nenhum telefone cadastrado no momento</p>';
        echo '</div>';
      }
      ?>
    </div>
  </div>

  <script>
    // Funcionalidade de busca
    document.getElementById('searchInput').addEventListener('input', function() {
      const searchTerm = this.value.toLowerCase();
      const phoneCards = document.querySelectorAll('.phone-card');
      let resultsFound = false;

      phoneCards.forEach(card => {
        const title = card.querySelector('.card-header h3').textContent.toLowerCase();
        const phone = card.querySelector('.phone-number').textContent.toLowerCase();

        if (title.includes(searchTerm) || phone.includes(searchTerm)) {
          card.style.display = '';
          resultsFound = true;
        } else {
          card.style.display = 'none';
        }
      });

      // Mostrar mensagem se não houver resultados
      let noResults = document.querySelector('.no-results');
      if (!resultsFound) {
        if (!noResults) {
          noResults = document.createElement('div');
          noResults.className = 'no-results';
          noResults.innerHTML = `
                        <i class="fas fa-search"></i>
                        <p>Nenhum resultado encontrado para "${searchTerm}"</p>
                    `;
          document.querySelector('.phone-grid').appendChild(noResults);
        }
      } else if (noResults) {
        noResults.remove();
      }
    });
  </script>
</body>

</html>