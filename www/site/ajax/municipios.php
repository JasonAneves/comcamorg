<?php

//ini_set('display_errors', 1);
//error_reporting(E_ALL);

include"../../../privado/site/conexao.php";

$id_estado = $_REQUEST['id_estado'];

echo "<option value=''>>> Selecione o munic&iacute;pio </option>";


try {

    $cidades = Conexao::chamar()->prepare("SELECT * FROM municipio WHERE id_estado = :id_estado AND status_registro = 'A' ORDER BY nome");
    $cidades->bindValue(":id_estado", $id_estado, PDO::PARAM_INT);
    $cidades->execute();

    foreach ($cidades->fetchAll(PDO::FETCH_ASSOC) AS $municipio )
    {
        ?><option value="<?= $municipio['id'] ?>"><?= utf8_encode($municipio['nome']) ?></option><?
    }

}
catch (PDOException $e) {

    echo " <script>console.log('ERRO " . $e . "')</script>";

}