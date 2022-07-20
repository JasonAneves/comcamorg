<div class="conteudo">
    <form id="form-cadastro" action="" enctype="multipart/form-data" method="post">
        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Resumo Geral</span></div>
            <div class="card-form-body">
                <div class="row">
                    <div class="col-sm-12 form-group">
                        <label for="titulo" class="control-label">Título</label>
                            <input 
                                type="text" 
                                name="titulo" 
                                id="titulo" 
                                value="<?= $object['titulo'] ?>" 
                                class="form-control input required" 
                                placeholder="Informe um título..."
                                required />
                    </div>
                    <div class="col-sm-12 form-group">
                        <label for="link_banner" class="control-label">Link</label>
                            <input 
                                type="url" 
                                name="link_banner" 
                                id="link_banner" 
                                value="<?= $object['link_banner'] ?>" 
                                class="form-control input required" 
                                placeholder="Informe uma URL válida..." />
                    </div>
                    <div class="col-sm-12 form-group">
                        <div class="row" style="display:flex; align-items:end;">
                            <div class="col-xs-12 col-md-6">
                                <label for="foto" class="control-label">Foto</label>
                                <div class="input-group">
                                    <span class="input-group-btn" >
                                        <span class="btn btn-primary btn-file input">
                                            <i class="fa fa-folder-open"></i> Selecionar&hellip;
                                            <input type="file" 
                                                   name="foto" 
                                                   id="foto" 
                                                   <?= (!$object['foto']) ? 'required' : '' ?>/>
                                        </span>
                                    </span>
                                    <input type="text" 
                                           class="form-control input" 
                                           readonly 
                                           value="<?= empty($object['foto']) ? '' : $object['foto'] ?>"
                                           placeholder="Selecione uma Foto..." />
                                </div>
                            </div>
                            <div class="">
                                <?php if(!empty($object['foto'])) { ?>
                                    <a  href="<?= $CAMINHOIMG ?>/<?= $object['foto'] ?>"
                                        class="btn btn-info btn-upload-file-info" 
                                        target="_blank" 
                                        data-toggle="tooltip" 
                                        data-placement="left" 
                                        title="Baixar Anexo">
                                        <i class="fa fa-cloud-download"></i>
                                    </a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Temporalidade</span></div>
            <div class="card-form-body">
                    <div class="row">
                        <div class="col-sm-12 col-lg-6 form-group">
                            <label for="data_inicial" class="control-label">Data de Início</label>
                            <div class="input-group date">
                                <input 
                                    type="text" 
                                    name="data_inicial" 
                                    id="data_inicial" 
                                    value="<?= formata_data($object['data_inicial']) ?>" 
                                    class="form-control data input required" />
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            </div>
                        </div>
                        <div class="col-sm-12 col-lg-6 form-group">
                            <label for="hora_inicial" class="control-label">Hora de Início</label>
                            <input 
                                type="text" 
                                name="hora_inicial" 
                                id="hora_inicial" 
                                value="<?= $object["hora_inicial"] ?>" 
                                class="form-control input hora" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-lg-6 form-group">
                            <label for="data_limite" class="control-label">Data de Término</label>
                            <div class="input-group date">
                                <input 
                                    type="text" 
                                    name="data_limite" 
                                    id="data_limite" 
                                    value="<?= formata_data($object['data_limite']) ?>" 
                                    class="form-control data input required" />
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            </div>
                        </div>
                        <div class="col-sm-12 col-lg-6 form-group">
                            <label for="hora_limite" class="control-label">Hora de Término</label>
                            <input 
                                type="text" 
                                name="hora_limite" 
                                id="hora_limite" 
                                value="<?= $object["hora_limite"] ?>" 
                                class="form-control input hora" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include "03-button.php"; ?>
        <?php include "04-javaScript.php"; ?>
    </form>
</div>
