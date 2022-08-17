<?php

$qryDownload = Conexao::chamar()->prepare("SELECT * FROM download
                                                        WHERE id_cliente = :id_cliente
                                                        AND status_registro = :status_registro
                                                        ORDER BY id DESC
                                                        LIMIT 8");
$qryDownload->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
$qryDownload->bindValue("status_registro", 'A', PDO::PARAM_STR);
$qryDownload->execute();
$buscaDownload = $qryDownload->fetchAll(PDO::FETCH_ASSOC);


if (count($buscaDownload) > 0) {
?>

    <div class="downlods">
        <div class="container">
            <div class="titulo-downloads" uk-scrollspy="cls: uk-animation-slide-top; delay: 600; repeat: false">
                <h1>Down</h1>
                <h2>loads</h2>
            </div>
            <div class="anexos">
                <?php foreach ($buscaDownload as $download) { ?>
                    <div class="anexos-link" uk-scrollspy="cls: uk-animation-slide-bottom; delay: 600; repeat: false">
                        <img src="<?= $CAMINHO ?>/assets/images/anexos-icon.svg" alt="">
                        <a href="<?= $CAMINHOANEXO ?>/<?= $download['arquivo'] ?>" target="_blank"><?= $download['descricao'] ?></a>
                    </div>
                <?php } ?>
            </div>
            <div class="botao-downloads-galeria">
                <a href="<?= $CAMINHO ?>downloads/">
                    <div class="ver-todo-downloads botao-downloads col-xs-12 col-lg-5 alinha-center acessibilidade">
                        OUTROS DOWNLOADS
                </a>
            </div>
        </div>

    </div>
    </div>

<?php } ?>