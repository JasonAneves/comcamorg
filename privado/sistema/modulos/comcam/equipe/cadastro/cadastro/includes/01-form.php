<div class="conteudo">
    <form id="form-cadastro" action="" enctype="multipart/form-data" method="post">
        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Informações Gerais</span></div>
            <div class="card-form-body">
                <div class="row">
                    <div class="form-group">
                        <div class="col-sm-12">
                            <label for="cargo" class="control-label">cargo</label>
                            <div class="input-group">
                                <span class="input-group-addon input">
                                    <a  href="#" onclick="popup('<?= $publicoSistema ?>/popup/<?= $tabelacargo ?>.php?tela=<?= $tela ?>')">
                                        <i class="fa fa-search"></i>
                                    </a>
                                </span>
                                <input 
                                    type="hidden" 
                                    name="id_cargo"
                                    id="id_cargo"
                                    value="<?= $object['id_cargo'] ?>"  />
                                <input 
                                    type="text" 
                                    name="cargo"
                                    id="cargo"
                                    value="<?= $object['cargo'] ?>"
                                    class="form-control input" 
                                    placeholder="Selecione uma cargo..." 
                                    readonly  />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row" style="padding-top: 15px;">
                    <div class="col-sm-12 form-group">
                        <label for="nome" class="control-label">Nome</label>
                        <input
                            type="text"
                            name="nome"
                            id="nome"
                            value="<?= $object['nome'] ?>"
                            class="form-control input required"
                            placeholder="Informe a Nome..."
                            required />
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12 form-group">
                        <label for="telefone" class="control-label">Telefone</label>
                        <input
                            type="text"
                            name="telefone"
                            id="telefone"
                            value="<?= $object['telefone'] ?>"
                            class="form-control telefone input required"
                            placeholder="Informe um Telefone..."
                            required />
                    </div>
                </div>
                <div class="row" style="padding-top: 15px;">
                    <div class="col-sm-12 form-group">
                        <label for="ramal" class="control-label">Ramal</label>
                        <input
                            type="text"
                            name="ramal"
                            id="ramal"
                            value="<?= $object['ramal'] ?>"
                            class="form-control input "
                            placeholder="Informe a Ramal..."
                             />
                    </div>
                </div>
                <div class="row" style="padding-top: 15px;">
                    <div class="col-sm-12 form-group">
                        <label for="email" class="control-label">Email</label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="<?= $object['email'] ?>"
                            class="form-control input required"
                            placeholder="Informe a Email..."
                            required />
                    </div>
                </div>
                <div class="col-sm-12 form-group">
                    <div class="row" style="display:flex; align-items:end;">
                        <div class="col-xs-12 col-md-6">
                            <label for="foto" class="control-label">Foto</label>
                            <div class="input-group">
                                <span class="input-group-btn">
                                    <span class="btn btn-primary btn-file input">
                                        <i class="fa fa-folder-open"></i> Selecionar&hellip;
                                        <input type="file" name="foto" id="foto" <?= (!$object['foto']) ? 'required' : '' ?> />
                                    </span>
                                </span>
                                <input type="text" class="form-control input" readonly value="<?= empty($object['foto']) ? '' : $object['foto'] ?>" placeholder="Selecione uma Foto..." />
                            </div>
                        </div>
                        <div class="">
                            <?php if (!empty($object['foto'])) { ?>
                                <a href="<?= $CAMINHOIMG ?>/<?= $object['foto'] ?>" class="btn btn-info btn-upload-file-info" target="_blank" data-toggle="tooltip" data-placement="left" title="Baixar Anexo">
                                    <i class="fa fa-cloud-download"></i>
                                </a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include "03-button.php"; ?>
        <?php include "04-javaScript.php"; ?>
    </form>
</div>
