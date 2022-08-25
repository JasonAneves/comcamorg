<?php

$tabela = "telefone";

$objTelefone = Conexao::chamar()->prepare("SELECT * FROM {$tabela} WHERE status_registro = :status_registro ");
$objTelefone->bindValue(":status_registro", "A", PDO::PARAM_STR);
$objTelefone->execute();
$geralTelefone = $objTelefone->fetchAll(PDO::FETCH_ASSOC);

?>


<section>
    <div class="container">
        <div class="titulo">
            <h1>Telefones</h1>
        </div>
        <div class="lista-telefone"> <br>
            <?php foreach ($geralTelefone as $telefone) { ?>
                <li><?= $telefone['descricao'] ?> <p><?= $telefone['telefone'] ?></p></li><br>
            <?php   } ?>
        </div>
    </div>
</section>