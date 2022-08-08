<?php

$stEvento = Conexao::chamar()->prepare("SELECT * FROM evento
                                        WHERE id_cliente = :id_cliente
                                        AND status_registro = :status_registro
                                        ORDER BY id ASC
                                        LIMIT 7");
$stEvento->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
$stEvento->bindValue("status_registro", 'A', PDO::PARAM_STR);
$stEvento->execute();
$objEvento = $stEvento->fetchAll(PDO::FETCH_ASSOC);


?>


<section class="calendaro-geral">
    <div class="container">
        <div class="titulo-calendario">
            <h1>Em&nbsp;</h1>
            <h2>Destaque</h2>
        </div>
        <?php foreach ($objEvento as $indexEvento => $evento) { ?>
            <div class="card-calendario  btn-2 hover-slide-left d-flex col-lg-6 col-md-12">
                <div class="data-calendario index_calendario_<?= $indexEvento ?>">
                    <span><?= formata_data_simples($evento['data']) ?>

                </div>
                <div class="evento hover-eventos_<?= $indexEvento ?>  col-lg-9">
                    <h1><?= $evento['titulo'] ?></h1>
                    <p><?= mb_strimwidth($evento['observacao'], 0, 100,"...") ?></p>
                </div>
            </div>
        <?php } ?>
        
    </div>
    <div class="botao-ver-todos-eventos">
            <a href="<?= $CAMINHO ?>agenda-eventos/">
                <div class="ver-todo botao col-xs-3 col-lg-3 alinha-center acessibilidade">
                    ACESSAR TODOS OS EVENTOS
            </a>
        </div>
    </div>
</section>