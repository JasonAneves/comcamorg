<?php
$statusRegistro = filter_input(INPUT_POST, 'status_registro');
$descricao = filter_input(INPUT_POST, 'descricao');
$id_categoria = filter_input(INPUT_POST, 'id_categoria');
$categoria = filter_input(INPUT_POST, 'categoria');
$id_subcategoria = filter_input(INPUT_POST, 'id_subcategoria');
$subcategoria = filter_input(INPUT_POST, 'subcategoria');
?>
<form class="form-horizontal collapse" id="form-busca" action="<?= $caminhoTela ?>" method="POST">
    <div class="card-form">
		<div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Localizar Registro</span></div>
        <div class="limpa-filtro">
            <button type="submit" onclick="clearInputsFormSearch('form-busca')" class="btn btn-sm btn-default"><i class="fa fa-recycle"></i> Desfazer busca</button>
        </div>
		<div class="card-form-body">
            <div style="margin: 15px;">
                <div class="form-group">
                    <div class="col-sm-12">
                        <label for="descricao" class="control-label">Descrição</label>
                        <input 
                            type="text" 
                            name="descricao" 
                            id="descricao" 
                            class="form-control input" 
                            value="<?= $descricao ?>" 
                            placeholder="Informe a Descrição..." />
                    </div>
                </div>

                <?php if($idUsuarioMaster) { ?>
                    <div class="form-group">
                        <div class="col-sm-12">
                            <label class="radio-inline">
                                <input 
                                    type="radio" 
                                    name="status_registro" 
                                    id="status_registro_0" 
                                    value="A" 
                                    <?= (empty($statusRegistro) || $statusRegistro == "A") ? "checked" : ""; ?> /> 
                                    Registros Ativos
                            </label>
                            <label class="radio-inline">
                                <input 
                                    type="radio" 
                                    name="status_registro" 
                                    id="status_registro_1" 
                                    value="I" 
                                    <?= ($statusRegistro == "I") ? "checked" : ""; ?> /> 
                                    Registros Excluídos
                            </label>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <div class="div-button-search">
        <div class="form-group">
            <div class="col-sm-12">
                <input 
                    type="hidden" 
                    name="acao" 
                    value="cadastrar" />
                <button 
                    type="submit" 
                    class="btn btn-sm btn-primary">
                    <i class="fa fa-search"></i> Pesquisar
                </button>
                <button 
                    type="button" 
                    data-toggle="collapse" 
                    data-target="#form-busca" 
                    class="btn btn-sm btn-warning">
                    <i class="fa fa-ban"></i> Cancelar
                </button>
            </div>
        </div>
    </div>
</form>
