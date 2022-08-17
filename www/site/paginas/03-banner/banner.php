<?php

$stObject = Conexao::chamar()->prepare("SELECT * FROM banner
                                        WHERE id_cliente = :id_cliente
                                        AND status_registro = :status_registro
                                        ORDER BY id DESC
                                        LIMIT 4");
$stObject->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
$stObject->bindValue("status_registro",'A', PDO::PARAM_STR);
$stObject->execute();
$object = $stObject->fetchAll(PDO::FETCH_ASSOC);

if(count($object) > 0){
?>

<div id="owl-banner" class="owl-carousel owl-theme hidden-xs" >

  <?php foreach ($object as $banner) { ?>
    <a href="<?= $banner['link_banner'] ?>" target="_blank">
    <div class="item seta responsivo-altura">
      
      <img src="<?= $CAMINHOIMG ?>/<?= $banner['foto'] ?>" alt="<?= $banner['foto'] ?>" style="height: 424px;"></div>
      </a>
  <?php  } ?>
  

</div>
<?php } ?>