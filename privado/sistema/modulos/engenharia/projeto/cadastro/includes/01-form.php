<?php

$servico = filter_input(INPUT_GET, 'servico');
if ($disabled == true) {
    $desabilitar = "disabled";
    $ocutarBotao = "style='display: none;'";
} else {
    $ocutar = "style='display: none;'";
} 

if($servico == "alterar" && $object['parecer'] == ""){
    	$stParecerAnalise = Conexao::chamar()->prepare("INSERT INTO engenharia_projeto_parecer 
		                                                  SET id_projeto = :id_projeto,
														  	  parecer = :parecer,
                                                              descricao = :descricao");
		$stParecerAnalise->bindValue("id_projeto", $id , PDO::PARAM_INT);													  
		$stParecerAnalise->bindValue("parecer", 'A' , PDO::PARAM_STR);
        $stParecerAnalise->bindValue("descricao", "" , PDO::PARAM_STR);
	    $stParecerAnalise->execute();

        $stProjetoAnalise = Conexao::chamar()->prepare("UPDATE engenharia_projeto
		                                                  SET data_analise = :data_analise
                                                          WHERE id = :id");
		$stProjetoAnalise->bindValue("data_analise", date('Y/m/d H:i'), PDO::PARAM_STR);	
        $stProjetoAnalise->bindValue("id", $id, PDO::PARAM_INT);										  
	    $stProjetoAnalise->execute();
}

?>

<div class="conteudo">
    <div class="row d-flex justify-content-center">
        <?php include "$root/privado/sistema/classes/galerias/timeline.php" ?>
    </div>
    <form id="form-cadastro" action="" enctype="multipart/form-data" method="post">
        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Resumo Geral</span></div>
            <div class="card-form-body">
                <div class="row">
                    <div class="col-sm-12 form-group">
                        <label for="titulo" class="control-label">Título</label>
                        <input type="text" name="titulo" id="titulo" value="<?= $object['titulo'] ?>" class="form-control input required" required placeholder="Informe a descrição..." />
                    </div>
                </div>
            </div>
        </div>

        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Artigo</span></div>
            <div class="card-form-body">
                <div class="row">
                    <div class="col-sm-12 form-group">
                        <textarea name="artigo" id="artigo" class="form-control editor" required <?= $desabilitar ?>><?= $object['artigo'] ?>
                        </textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Galeria de Fotos</span></div>
            <div class="card-form-body">
                <?php require "$root/privado/sistema/classes/galerias/foto.php"; ?>
            </div>
        </div>

        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Anexos Relacionados</span></div>
            <div class="card-form-body">
                <?php include "$root/privado/sistema/classes/galerias/anexo.php"; ?>
            </div>
        </div>
        <?php if($servico == "alterar") { ?>
        <div class="card-form" style="min-height: 256px;">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Parecer</span></div>
            <div class="card-form-body">
                <div class="col-lg-2" style="padding: 13px 0;">
                    <select  name="parecer" id="tipo" class="form-control input-sm">
                        <option  <?php if ($object['parecer'] == "") echo "selected"; ?> disabled value="">Parecer</option>
                        <option value="S" <?php if ($object['parecer'] == "S") echo "selected"; ?>>Deferir</option>
                        <option value="N" <?php if ($object['parecer'] == "N") echo "selected"; ?>>Indefirir</option>
                    </select>
                </div>
                <div>
                    <textarea name="descricao" id="descricao" class="col-lg-12" rows="5"><?= $object['descricao'] ?></textarea>
                </div>
            </div>
        </div>
        <?php } ?>
        <?php include "03-button.php"; ?>
        <?php include "04-javaScript.php"; ?>
    </form>
</div>