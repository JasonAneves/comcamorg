<?php
$statusRegistro = filter_input(INPUT_POST, 'status_registro');
$titulo = filter_input(INPUT_POST, 'titulo');
$id_categoria = filter_input(INPUT_POST, 'id_categoria');
$categoria = filter_input(INPUT_POST, 'categoria');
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
                    <label for="categoria" class="control-label">Categoria</label>
                        <div class="input-group">
                            <span class="input-group-addon input">
                                <a  href="#" onclick="popup('<?= $publicoSistema ?>/popup/<?= $tabelaCategoria ?>.php?tela=<?= $tela ?>')">
                                    <i class="fa fa-search"></i>
                                </a>
                            </span>
                            <input 
                                type="hidden" 
                                name="id_categoria"
                                id="id_categoria"
                                value="<?= $id_categoria ?>"  />
                            <input 
                                type="text" 
                                name="categoria"
                                id="categoria"
                                value="<?= $categoria ?>" 
                                class="form-control input" 
                                readonly=“true”
                                placeholder="Selecione uma categoria..." />
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="col-sm-12">
                        <label for="titulo" class="control-label">Título</label>
                        <input 
                            type="text" 
                            name="titulo"
                            id="titulo"
                            class="form-control input" 
                            value="<?= $titulo ?>"
                            placeholder="Informe o Título..." />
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
                    value="busca" />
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
