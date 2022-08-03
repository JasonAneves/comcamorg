<?php
$statusRegistro = filter_input(INPUT_POST, 'status_registro');
$nome = filter_input(INPUT_POST, 'nome');
$id_cargo = filter_input(INPUT_POST, 'id_cargo');
$cargo = filter_input(INPUT_POST, 'cargo');
$telefone = filter_input(INPUT_POST, 'telefone');
$ramal = filter_input(INPUT_POST, 'ramal');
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
                    <label for="cargo" class="control-label">Cargo</label>
                        <div class="input-group">
                            <span class="input-group-addon input">
                                <a  href="#" onclick="popup('<?= $publicoSistema ?>/popup/<?= $tabelaCategoria ?>.php?tela=<?= $tela ?>')">
                                    <i class="fa fa-search"></i>
                                </a>
                            </span>
                            <input 
                                type="hidden" 
                                name="id_cargo"
                                id="id_cargo"
                                value="<?= $id_cargo ?>"  />
                            <input 
                                type="text" 
                                name="cargo"
                                id="cargo"
                                value="<?= $cargo ?>" 
                                class="form-control input" 
                                readonly=“true”
                                placeholder="Selecione um Cargo..." />
                        </div>
                    </div>
                </div>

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
                        <label for="ramal" class="control-label">Ramal</label>
                        <input 
                            type="text" 
                            name="ramal"
                            id="ramal"
                            class="form-control input" 
                            value="<?= $ramal ?>"
                            placeholder="Informe o Ramal..." />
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
