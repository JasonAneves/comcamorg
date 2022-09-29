<style>
    .card-header {
        width: 660px;
        border-radius: 10px;
        cursor: pointer;

    }

    .collapse-subcategoria {
        cursor: pointer;
    }

    .card-header h3 {
        margin-left: 57px;
    }

    .fa-transparencia:before {
        content: "\f019";
        font-size: 22px;
        margin-right: 14px;
    }

    .card-body p {
        font-family: 'Roboto'sans-serif;
        font-size: 21px;
        font-weight: 600;
        padding: 7px 15px;
        margin: 0;
        margin-left: 40px;
        border-bottom: solid 1px #e6e6e6;
    }

    .card-transparencias p {
        width: 370px;
        position: relative;
        right: 88px;
    }


    .collapse-subcategoria {
        width: 330px;
        border-radius: 10px;
        margin-left: 25px;
        width: 420px;
    }

    .card-body {
        width: 68%;
        border-radius: 10px;
        margin-left: 45px;
    }

    .container-transparencias {
        height: auto;
    }

    .titulo-transparencia {
        font: normal normal 900 42px/57px Segoe UI;
        letter-spacing: 0px;
        text-align: center;
        padding: 20px 0;
    }

    .card-header {
        background: transparent;
    }


    @media(max-width: 600px) {
        .card-header {
            width: 530px;
        }
    }

    @media(max-width: 420px) {
        .collapse-subcategoria {
            width: 297px;
        }

        .card-header {
            width: 362px;
        }

        .card-header h3 {
            margin-left: 17px;
        }

        .card-body p {
            margin-left: -32px;
        }
    }
</style>


<?php

$qryTransparenciaSemCategoria = Conexao::chamar()->prepare("SELECT * FROM transparencia
                                                            WHERE id_cliente = :id_cliente
                                                            AND status_registro = :status_registro
                                                            ORDER BY  id DESC");
$qryTransparenciaSemCategoria->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
$qryTransparenciaSemCategoria->bindValue("status_registro", 'A', PDO::PARAM_STR);
$qryTransparenciaSemCategoria->execute();
$buscatransparenciaSemCategoria = $qryTransparenciaSemCategoria->fetchAll(PDO::FETCH_ASSOC);




$qrytransparenciaGeral = Conexao::chamar()->prepare("SELECT * FROM transparencia_categoria
                                                     WHERE id_cliente = :id_cliente
                                                     AND status_registro = :status_registro
                                                     ORDER BY  id DESC");
$qrytransparenciaGeral->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
$qrytransparenciaGeral->bindValue("status_registro", 'A', PDO::PARAM_STR);
$qrytransparenciaGeral->execute();
$buscatransparencias = $qrytransparenciaGeral->fetchAll(PDO::FETCH_ASSOC);


?>

<div class="container container-transparencias">
    <div class="titulo-transparencia">
        Transparência
    </div>
    <div id="accordion">
        <?php foreach ($buscatransparencias as $indexdownlaod => $transparencia) {;
            $qrytransparenciasAnexos = Conexao::chamar()->prepare(" SELECT * FROM transparencia
                                                                    WHERE id_cliente = :id_cliente
                                                                    AND status_registro = :status_registro
                                                                    AND id_categoria = :id_categoria
                                                                    ORDER BY  id DESC");
            $qrytransparenciasAnexos->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qrytransparenciasAnexos->bindValue("status_registro", 'A', PDO::PARAM_STR);
            $qrytransparenciasAnexos->bindValue("id_categoria", $transparencia['id'], PDO::PARAM_STR);
            $qrytransparenciasAnexos->execute();
            $buscatransparenciaAnexos = $qrytransparenciasAnexos->fetchAll(PDO::FETCH_ASSOC);

        ?>
            <div class="card" style="border: none;">
                <?php
                $qrySubCategoria = Conexao::chamar()->prepare(" SELECT * FROM transparencia_subcategoria
                                                                WHERE id_categoria = :id_categoria
                                                                AND status_registro = :status_registro
                                                                ORDER BY  id DESC");
                $qrySubCategoria->bindValue("id_categoria", $transparencia['id'], PDO::PARAM_STR);
                $qrySubCategoria->bindValue("status_registro", 'A', PDO::PARAM_STR);
                $qrySubCategoria->execute();
                $buscasubCategoria = $qrySubCategoria->fetchAll(PDO::FETCH_ASSOC);
                ?>
                <div class="card-header" style=" background: transparent;" data-toggle="collapse" id="heading<?= $indexdownlaod ?>" data-target="#collapse_<?= $indexdownlaod ?>" aria-expanded="false" aria-controls="collapse0">
                    <h3 class="mb-0">
                        <i class="fa fa-folder-open" aria-hidden="true"></i>
                        <?= $transparencia['descricao'] ?>
                </div>
                <div id="collapse_<?= $indexdownlaod ?>" class="collapse" aria-labelledby="heading0_<?= $indexdownlaod ?>" data-parent="#accordion" style="">
                    <div class="card-body">
                        <div class="card">
                            <?php
                            foreach ($buscatransparenciaAnexos as $indexAnexo => $anexo) {
                                $qryAnexo = Conexao::chamar()->prepare("SELECT * FROM transparencia_anexo ta
                                                                        LEFT JOIN transparencia tc 
                                                                        ON ta.id_transparencia = tc.id
                                                                        WHERE ta.id_transparencia = :id_transparencia
                                                                        AND tc.id_subcategoria IS NULL
                                                                        ORDER BY  ta.id DESC");
                                $qryAnexo->bindValue("id_transparencia", $anexo['id'], PDO::PARAM_STR);
                                $qryAnexo->execute();
                                $buscaAnexo = $qryAnexo->fetchAll(PDO::FETCH_ASSOC);
                                foreach ($buscaAnexo as $indexAnexo => $anexo) { ?>
                                
                                <div class="card-body card-transparencias">
                                    <a href="<?= $CAMINHOANEXO ?>/<?= $anexo['arquivo'] ?>" target="_blank">
                                        <p><i class="fa fa-transparencia" aria-hidden="true"></i><?= $anexo['descricao']; ?></p>
                                    </a>
                                </div>
                            <?php } }
                            foreach ($buscasubCategoria as $indexSubCategoria => $subcategoria) {
                            ?>
                                <div class="card-header collapse-subcategoria" data-toggle="collapse" data-target="#collapse0_<?= $indexdownlaod ?>" aria-expanded="false" aria-controls="collapse0_<?= $indexdownlaod ?>" id="heading0_<?= $indexdownlaod ?>">
                                    <h3 class="mb-0">
                                        <i class="fa fa-folder-open" aria-hidden="true"></i>
                                        <?= $subcategoria['descricao'] ?>
                                    </h3>
                                </div>
                                <?php
                                $qrytransparenciaGeral = Conexao::chamar()->prepare(" SELECT * FROM transparencia
                                                                    WHERE id_cliente = :id_cliente
                                                                    AND status_registro = :status_registro
                                                                    AND id_categoria = :id_categoria
                                                                                        ORDER BY  id DESC");
                                $qrytransparenciaGeral->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
                                $qrytransparenciaGeral->bindValue("status_registro", 'A', PDO::PARAM_STR);
                                $qrytransparenciaGeral->bindValue("id_categoria", $transparencia['id'], PDO::PARAM_STR);
                                $qrytransparenciaGeral->execute();
                                $buscaAnexo = $qrytransparenciaGeral->fetch(PDO::FETCH_ASSOC);
                                $arquivo = Conexao::chamar()->prepare("SELECT *
                                                                        FROM transparencia_anexo
                                                                        WHERE id_transparencia = :id_transparencia 
                                                                    ORDER BY ordem ");
                                $arquivo->bindValue("id_transparencia", $buscaAnexo['id'], PDO::PARAM_STR);
                                $arquivo->execute();
                                $buscatransparencia = $arquivo->fetchAll(PDO::FETCH_ASSOC);
                                foreach ($buscatransparencia as $indexTransparencia => $anexos)
                                ?>
                                <div id="collapse0_<?= $indexdownlaod ?>" class="collapse collapse-transparencia" aria-labelledby="heading0_<?= $indexdownlaod ?>" data-parent="#accordion_<?= $indexdownlaod ?>" style="">
                                    <div class="card-body_<?= $indexdownlaod ?>">
                                        <a href="<?= $CAMINHOANEXO ?>/<?= $anexos['arquivo'] ?>" target="_blank">
                                            <p><i class="fa fa-transparencia" aria-hidden="true"></i><?= $anexos['descricao']; ?></p>
                                        </a>
                                    </div>
                                </div>
                            <?php  } ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>