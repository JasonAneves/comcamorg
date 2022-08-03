<?php
$statusRegistro = filter_input(INPUT_POST, 'status_registro');
$nome = filter_input(INPUT_POST, 'nome');
$cidade = filter_input(INPUT_POST, 'cidade');
$mandato = filter_input(INPUT_POST, 'mandato');
$email = filter_input(INPUT_POST, 'email');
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
                        <label for="nome" class="control-label">Nome</label>
                        <input 
                            type="text" 
                            name="nome" 
                            id="nome" 
                            class="form-control input" 
                            value="<?= $nome ?>" 
                            placeholder="Informe o Nome..." />
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-sm-12">
                        <label for="cidade" class="control-label">Cidade</label>
                        <input 
                            type="text" 
                            name="cidade" 
                            id="cidade" 
                            class="form-control input" 
                            value="<?= $cidade ?>" 
                            placeholder="Informe o Cidade..." />
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-sm-12">
                        <label for="mandato" class="control-label">Mandato</label>
                        <input 
                            type="text" 
                            name="mandato" 
                            id="mandato" 
                            class="form-control input" 
                            value="<?= $mandato ?>" 
                            placeholder="Informe o Mandato..." />
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-sm-12">
                        <label for="email" class="control-label">E-mail</label>
                        <input 
                            type="text" 
                            name="email" 
                            id="email" 
                            class="form-control input" 
                            value="<?= $email ?>" 
                            placeholder="Informe o E-mail..." />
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
