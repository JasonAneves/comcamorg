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

    .fa-download:before {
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

    .card-downloads p {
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

    .container-downloads {
        height: auto;
    }

    .titulo-download {
        font: normal normal 900 42px/57px Segoe UI;
        letter-spacing: 0px;
        text-align: center;
        padding: 20px 0;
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

$qryDownloadGeral = Conexao::chamar()->prepare("SELECT * FROM download_categoria
                                                                            WHERE id_cliente = :id_cliente
                                                                            AND status_registro = :status_registro
                                                                            ORDER BY  id DESC");
$qryDownloadGeral->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
$qryDownloadGeral->bindValue("status_registro", 'A', PDO::PARAM_STR);
$qryDownloadGeral->execute();
$buscaDownloads = $qryDownloadGeral->fetchAll(PDO::FETCH_ASSOC);



?>



<div class="container container-downloads">
    <div class="titulo-download">
        DOWNLOADS
    </div>
    <div id="accordion">
        <?php foreach ($buscaDownloads as $indexdownlaod => $download) {;
            $qryDownloadsAnexos = Conexao::chamar()->prepare("SELECT * FROM download
                                                                            WHERE id_cliente = :id_cliente
                                                                            AND status_registro = :status_registro
                                                                            AND id_categoria = :id_categoria
                                                                            ORDER BY  id DESC");
            $qryDownloadsAnexos->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryDownloadsAnexos->bindValue("status_registro", 'A', PDO::PARAM_STR);
            $qryDownloadsAnexos->bindValue("id_categoria", $download['id'], PDO::PARAM_STR);
            $qryDownloadsAnexos->execute();
            $buscaDownloadAnexos = $qryDownloadsAnexos->fetchAll(PDO::FETCH_ASSOC);
        ?>
            <div class="card" style="border: none;">
                <?php
                $qrySubCategoria = Conexao::chamar()->prepare("SELECT * FROM download_subcategoria
                                                            WHERE id_categoria = :id_categoria
                                                            AND status_registro = :status_registro
                                                            ORDER BY  id DESC");
                $qrySubCategoria->bindValue("id_categoria", $download['id'], PDO::PARAM_STR);
                $qrySubCategoria->bindValue("status_registro", 'A', PDO::PARAM_STR);
                $qrySubCategoria->execute();
                $buscasubCategoria = $qrySubCategoria->fetchAll(PDO::FETCH_ASSOC);
                ?>
                <div class="card-header" style=" background: transparent;" data-toggle="collapse" id="heading<?= $indexdownlaod ?>" data-target="#collapse_<?= $indexdownlaod ?>" aria-expanded="false" aria-controls="collapse0">
                    <h3 class="mb-0">
                        <i class="fa fa-folder-open" aria-hidden="true"></i>
                        <?= $download['descricao'] ?>
                </div>
                <div id="collapse_<?= $indexdownlaod ?>" class="collapse" aria-labelledby="heading0" data-parent="#accordion" style="">
                    <div class="card-body">
                        <div class="card">
                            <?php
                            foreach ($buscaDownloadAnexos as $indexAnexos => $anexos) {
                                if ($anexos['id_subcategoria'] == "") { ?>

                                    <div class="card-body card-downloads">
                                        <a href="<?= $CAMINHOANEXO ?>/<?= $anexos['arquivo'] ?>" target="_blank">
                                            <p><i class="fa fa-download" aria-hidden="true"></i><?= $anexos['descricao']; ?></p>
                                        </a>
                                    </div>

                                <?php  }
                            }
                            foreach ($buscasubCategoria as $indexSubcategoria => $subcategoria) {
                                ?>
                                <div class="card-header collapse-subcategoria" data-toggle="collapse" data-target="#collapse0_<?= $indexSubcategoria ?>" aria-expanded="false" aria-controls="collapse0_<?= $indexSubcategoria ?>" id="heading0_<?= $indexSubcategoria ?>">
                                    <h3 class="mb-0">
                                        <i class="fa fa-folder-open" aria-hidden="true"></i>
                                        <?= $subcategoria['descricao'] ?>
                                    </h3>
                                </div>
                            <?php }
                            $qryDownloadsAnexos = Conexao::chamar()->prepare("SELECT * FROM download
                                                                            WHERE id_cliente = :id_cliente
                                                                            AND status_registro = :status_registro
                                                                            AND id_categoria = :id_categoria
                                                                            AND id_subcategoria IS NOT NULL
                                                                            ORDER BY  id DESC");
                            $qryDownloadsAnexos->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
                            $qryDownloadsAnexos->bindValue("status_registro", 'A', PDO::PARAM_STR);
                            $qryDownloadsAnexos->bindValue("id_categoria", $download['id'], PDO::PARAM_STR);
                            $qryDownloadsAnexos->execute();
                            $buscaDownloadAnexos = $qryDownloadsAnexos->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($buscaDownloadAnexos as $indexAnexos => $anexos) { ?>
                                <div id="collapse0_<?= $indexAnexos ?>" class="collapse collapse-download" aria-labelledby="heading0_<?= $indexAnexos ?>" data-parent="#accordion" style="">

                                    <div class="card-bodys">
                                        <a href="<?= $CAMINHOANEXO ?>/<?= $anexos['arquivo'] ?>" target="_blank">
                                            <p><i class="fa fa-download" aria-hidden="true"></i><?= $anexos['descricao']; ?></p>
                                        </a>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>