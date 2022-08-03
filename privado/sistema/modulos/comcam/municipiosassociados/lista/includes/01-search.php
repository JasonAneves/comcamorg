<?php
$statusRegistro = filter_input(INPUT_POST, 'status_registro');
$titulo = filter_input(INPUT_POST, 'titulo');
$endereco = filter_input(INPUT_POST, 'endereco');
$cep = filter_input(INPUT_POST, 'cep');
$telefone = filter_input(INPUT_POST, 'telefone');
$email = filter_input(INPUT_POST, 'email');
$prefeito = filter_input(INPUT_POST, 'prefeito');
$vice = filter_input(INPUT_POST, 'vice');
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

                <div class="form-group">
                    <div class="col-sm-12">
                        <label for="endereco" class="control-label">Endereço</label>
                        <input 
                            type="text" 
                            name="endereco" 
                            id="endereco" 
                            class="form-control input" 
                            value="<?= $endereco ?>" 
                            placeholder="Informe o Endereço..." />
                    </div>
                </div>

                <div class="form-group">
                    <div class="col-sm-12">
                        <label for="cep" class="control-label">Cep</label>
                        <input 
                            type="text" 
                            name="cep" 
                            id="cep" 
                            class="form-control input" 
                            value="<?= $cep ?>" 
                            placeholder="Informe o Cep..." />
                    </div>
                </div>

                <div class="form-group">
                    <div class="col-sm-12">
                        <label for="telefone" class="control-label">Telefone</label>
                        <input 
                            type="text" 
                            name="telefone" 
                            id="telefone" 
                            class="form-control input" 
                            value="<?= $telefone ?>" 
                            placeholder="Informe o Telefone..." />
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

                <div class="form-group">
                    <div class="col-sm-12">
                        <label for="prefeito" class="control-label">Prefeito</label>
                        <input 
                            type="text" 
                            name="prefeito" 
                            id="prefeito" 
                            class="form-control input" 
                            value="<?= $prefeito ?>" 
                            placeholder="Informe o Prefeito..." />
                    </div>
                </div>

                <div class="form-group">
                    <div class="col-sm-12">
                        <label for="vice" class="control-label">Vice Prefeito</label>
                        <input 
                            type="text" 
                            name="vice" 
                            id="vice" 
                            class="form-control input" 
                            value="<?= $vice ?>" 
                            placeholder="Informe o Vice Prefeito..." />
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
