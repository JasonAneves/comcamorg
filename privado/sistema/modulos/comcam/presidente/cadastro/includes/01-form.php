<div class="conteudo">
    <form id="form-cadastro" action="" enctype="multipart/form-data" method="post">
        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Resumo Geral</span></div>
            <div class="card-form-body">
                <div class="row">
                    <div class="col-sm-12 form-group">
                        <label for="nome" class="control-label">Nome</label>
                            <input 
                                type="text" 
                                name="nome" 
                                id="nome" 
                                value="<?= $object['nome'] ?>" 
                                class="form-control input required" 
                                placeholder="Informe um Nome..."
                                required />
                    </div>
                    <div class="col-sm-12 form-group">
                        <label for="cidade" class="control-label">Cidade</label>
                            <input 
                                type="text" 
                                name="cidade" 
                                id="cidade" 
                                value="<?= $object['cidade'] ?>" 
                                class="form-control input required" 
                                placeholder="Informe uma cidade..." />
                    </div>
                    
                    <div class="col-sm-12 form-group">
                        <label for="mandato" class="control-label">Mandato</label>
                            <input 
                                type="text" 
                                name="mandato" 
                                id="mandato" 
                                value="<?= $object['mandato'] ?>" 
                                class="form-control input required" 
                                placeholder="Informe uma Mandato..." />
                    </div>
                    <div class="col-sm-12 form-group">
                        <label for="email" class="control-label">E-mail</label>
                            <input 
                                type="email" 
                                name="email" 
                                id="email" 
                                value="<?= $object['email'] ?>" 
                                class="form-control input" 
                                placeholder="Informe uma E-mail..." />
                    </div>
                    <div class="col-sm-12 form-group">
                        <div class="row" style="display:flex; align-items:end;">
                            <div class="col-xs-12 col-md-12">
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
            
        


    

        <?php include "03-button.php"; ?>
        <?php include "04-javaScript.php"; ?>
    </form>
</div>
