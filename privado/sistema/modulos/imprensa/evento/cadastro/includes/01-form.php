<div class="conteudo">
    <form id="form-cadastro" action="" enctype="multipart/form-data" method="post">
        <div class="card-form">
            <div class="card-form-topico"><span>&nbsp;Informações Gerais</span></div>
            <div class="card-form-body">
                <div class="row">
                    <div class="col-sm-4 form-group">
                        <label for="data" class="control-label">Data</label>
                        <div class="input-group date">
                            <input
                                    type="text"
                                    name="data"
                                    id="data"
                                    value="<?= $object['data'] == '0000-00-00 00:00:00' ? '' : formata_data($object['data']) ?>"
                                    class="form-control data input required"
                                    required />
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                    </div>
                    <div class="col-sm-8 form-group">
                        <label for="local" class="control-label">Local</label>
                        <input
                                type="text"
                                name="local"
                                id="local"
                                value="<?= $object['local'] ?>"
                                class="form-control input required"
                                required
                                placeholder="Informe o local..." />
                    </div>
                    <div class="col-sm-4 form-group">
                        <label for="valor_evento" class="control-label">Valor</label>
                        <input
                                type="text"
                                name="valor_evento"
                                id="valor_evento"
                                value="<?= $object['valor'] ?>"
                                class="form-control input"
                                placeholder="Informe o valor..." />
                    </div>
                    <div class="col-sm-8 form-group">
                        <label for="titulo" class="control-label">Título</label>
                        <input
                                type="text"
                                name="titulo"
                                id="titulo"
                                value="<?= $object['titulo'] ?>"
                                class="form-control input required"
                                required
                                placeholder="Informe o título..." />
                    </div>
                    <div class="col-sm-12 form-group">
                        <label for="artigo" class="control-label">Artigo</label>
                        <textarea
                            name="artigo"
                            id="artigo"
                            class="form-control editor"><?= $object['artigo'] ?></textarea>
                    </div>
                    <div class="col-sm-12 form-group">
                        <label for="observacao" class="control-label">Observação</label>
                        <textarea
                            name="observacao"
                            id="observacao"
                            class="form-control"><?= $object['observacao'] ?></textarea>
                    </div>
                </div>
                

                <div class="col-sm-12 form-group">
                    <div class="row" style="display:flex; align-items:end;">
                        <div class="col-xs-12 col-md-6" style="padding-left:0px;">
                            <label for="foto" class="control-label">Foto Principal</label>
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
                                <td class="text-center">
                                <input type="text"
                                       class="form-control input" 
                                       readonly 
                                       value="<?= empty($object['foto']) ? '' : $object['foto'] ?>"
                                       placeholder="Selecione uma Foto Principal.." />
                            </div>
                        </td>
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
                <div class="col-sm-12 form-group">
                    <label for="destaque">
                        <!-- <span> Galeria destaque -->
                            
                    <input 
                        type="checkbox" 
                        class="marcar" 
                        id="destaque"
                        name="destaque[]" 
                        value="<?= $object['destaque'];  ?>"
                        <?= $object['destaque'] == 'S' ? 'checked' : '' ?> />&nbsp;Galeria Destaque
                        </span>
                    </div>
                    </label>
            </div>
        </div>

        <div class="card-form">
            <div class="card-form-topico"><span> Galeria de Fotos</span></div>
            <div class="card-form-body">
                <?php  include "$root/privado/sistema/classes/galerias/foto.php"; ?>
            </div>
        </div>

        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Galeria de Vídeos</span></div>
            <div class="card-form-body">
                <?php include "$root/privado/sistema/classes/galerias/video.php"; ?>
            </div>
        </div>

        <?php include "03-button.php"; ?>
        <?php include "04-javaScript.php"; ?>
    </form>
</div>
