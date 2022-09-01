<?php


$qryMunicipios = Conexao::chamar()->prepare("SELECT * FROM municipio_associado
                                            WHERE id_cliente = :id_cliente
                                            AND status_registro = 'A'");
$qryMunicipios->bindValue("id_cliente", $idCliente, PDO::PARAM_INT);
$qryMunicipios->execute();
$objMunicipios = $qryMunicipios->fetchAll(PDO::FETCH_ASSOC);


if (count($objMunicipios) > 0) {
?>

    ?>

    <section class="municipio-geral">
        <div class="container">
            <div class="titulo-municipios" uk-scrollspy="cls: uk-animation-slide-top; delay: 600; repeat: false">
                <h1>Municípios da Região de&nbsp;</h1>
                <h2>Campo Mourão</h2>
            </div>
            <div id="owl-municipio" class="owl-carousel owl-theme">
                <?php foreach ($objMunicipios as $municipios) {  ?>
                    <div class="card-municipios">
                        <a href="<?= $municipios['site'] ?>">
                            <div class="foto-card-municipios">
                                <img src="<?= $CAMINHOIMG ?>/<?= $municipios['brasao'] ?> " alt="">
                            </div>
                        </a>
                    </div>
                <?php } ?>
            </div>
    </section>

<?php } ?>