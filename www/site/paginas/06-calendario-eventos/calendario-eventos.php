<?php

$stEvento = Conexao::chamar()->prepare("SELECT * FROM evento
                                        WHERE id_cliente = :id_cliente
                                        AND status_registro = :status_registro
                                        ORDER BY id ASC
                                        LIMIT 8");
$stEvento->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
$stEvento->bindValue("status_registro", 'A', PDO::PARAM_STR);
$stEvento->execute();
$objEvento = $stEvento->fetchAll(PDO::FETCH_ASSOC);

$contador = 5;


?>


<section class="calendaro-geral">
    <div class="container">
        <div class="titulo-calendario" uk-scrollspy="cls: uk-animation-slide-top; delay: 500; repeat: false">
            <h1>Em&nbsp;</h1>
            <h2>Destaque</h2>
        </div>
        <?php foreach ($objEvento as $indexEvento => $evento) { ?>
            <a href="<?= $CAMINHO ?>eventos/<?= $evento['id'] ?>">
                <div class="card-calendario  btn-2 hover-slide-left d-flex col-lg-6 col-md-12" uk-scrollspy="cls: uk-animation-slide-left; delay: 600; repeat: false">
                    <div class="data-calendario index_calendario_<?= $indexEvento ?>">
                        <span><?= formata_data_simples($evento['data']) ?>
                    </div>
                    <div class="evento hover-eventos_<?= $indexEvento ?>  col-lg-9">
                        <h1><?= $evento['titulo'] ?></h1>
                        <p><?= mb_strimwidth($evento['observacao'], 0, 100, "...") ?></p>
                    </div>
                </div>
            </a>
        <?php } ?>
    </div>
    <?php if (count($objEvento) > 7) { ?>
        <div class="botao-ver-todos-eventos">
            <a href="<?= $CAMINHO ?>eventos/">
                <div class="ver-todo botao col-xs-3 col-lg-3 alinha-center acessibilidade">
                    ACESSAR TODOS OS EVENTOS
            </a>
        </div>
    <?php } ?>
    </div>
</section>