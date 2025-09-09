<?php

$stObject = Conexao::chamar()->prepare("SELECT banner.*
                                        FROM banner
                                        WHERE status_registro = :status_registro
                                        AND id_cliente = :id_cliente
                                        AND (
                                            (data_inicial < CURDATE()) 
                                            OR (data_inicial = CURDATE() AND (hora_inicial IS NULL OR hora_inicial <= CURTIME()))
                                        )
                                        AND (
                                            data_limite IS NULL 
                                            OR (data_limite > CURDATE())
                                            OR (data_limite = CURDATE() AND (hora_limite IS NULL OR hora_limite >= CURTIME()))
                                        )
                                        ORDER BY id ASC
                                        LIMIT 4");

$stObject->bindValue(":id_cliente", $idCliente, PDO::PARAM_STR);
$stObject->bindValue(":status_registro", 'A', PDO::PARAM_STR);
$stObject->execute();
$object = $stObject->fetchAll(PDO::FETCH_ASSOC);

if(count($object) > 0){
?>

<div id="owl-banner" class="owl-carousel owl-theme hidden-xs">

  <?php foreach ($object as $banner) { ?>
    <a href="<?= $banner['link_banner'] ?>" target="_blank">
    <div class="item seta responsivo-altura">
      <img src="<?= $CAMINHOIMG ?>/<?= $banner['foto'] ?>" alt="<?= $banner['foto'] ?>" style="height: 424px;">
    </div>
    </a>
  <?php } ?>

</div>
<?php } ?>