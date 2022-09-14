<style>
    .artigo-completo {
        margin: auto;
        text-align: justify;
    }

    .foto-card {
        padding: 20px 0;
        background: #3f4e55;
        border-radius: 4%;
    }

    .card-geral {
        box-shadow: 0 0px 18px 0 rgb(0 0 0 / 20%), 0 6px 20px 0 rgb(0 0 0 / 15%);
        border-radius: 5%;
    }

    .titulo-card h1 {
        font: normal normal 600 19px/39px Fira Sans;
        letter-spacing: 0px;
        color: #3F4E55;
    }

    @media (min-width: 768px) {
        .artigo-completo {
            width: 70%;
            text-align: justify;
        }
    }

    @media (max-width: 767px) {
        p {
            font-size: 0.9em;
        }
    }
</style>

<?php

if ($url[$ii]) {

    $registro = Conexao::chamar()->prepare("SELECT * FROM {$tabela}_cargo WHERE status_registro = :status_registro");
    $registro->bindValue(":status_registro", "A", PDO::PARAM_STR);
    $registro->execute();
    $registro = $registro->fetchAll(PDO::FETCH_ASSOC);
    $indice = 0;

    while ($indice < count($registro)) {
        $objCargo = Conexao::chamar()->prepare("SELECT *
                                              FROM equipe
                                              WHERE id_cargo = :id_cargo
                                              ORDER BY id ASC");
        $objCargo->bindValue("id_cargo", $url[$ii], PDO::PARAM_STR);
        $objCargo->execute();
        $cargo = $objCargo->fetchAll(PDO::FETCH_ASSOC);
        $indice++;
    }
?>

    <section style="padding: 40px 0;padding: 65px 0;">
        <div class="container">
            <div class="titulo">
                <h1 style="padding: 0 0 62px;">Conheça nossa equipe!</h1>
            </div>
            <div class="cards" style=" display: flex;flex-wrap: wrap;justify-content: center;">
                <?php foreach ($cargo as $card) {
                    $objCargo = Conexao::chamar()->prepare("SELECT descricao FROM {$tabela}_cargo WHERE id = :id AND status_registro = :status_registro");
                    $objCargo->bindValue(":id", $card['id_cargo'], PDO::PARAM_INT);
                    $objCargo->bindValue(":status_registro", "A", PDO::PARAM_STR);
                    $objCargo->execute();
                    $cargo = $objCargo->fetch(PDO::FETCH_ASSOC); ?>

                    <div class="card-geral col-lg-3 no-padding" style="max-height: 570px; text-align: center;margin: 0px 10px 10px 9px;">
                        <div class="foto-card">
                            <img src="<?= $CAMINHOIMG . "/" . $card['foto'] ?>" alt="" style=" width: 200px;border-radius: 50%; height: 200px; border: solid 5px #fff;">
                        </div>
                        <div class="titulo-card" style="padding: 18px;">
                            <h1>Nome: <?= $card['nome'] ?></h1>
                            <h1>Cargo: <?= $cargo['descricao'] ?></h1>
                            <h1>Telefone: <?= $card['telefone'] ?></h1>
                            <h1>Ramal: <?= $card['ramal'] ?></h1>
                            <h1>Email: <?= $card['email'] ?></h1>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
<?php
} else {

    //echo "<script>location.href='" . $CAMINHO . "/publicacoes'</script>";
}
