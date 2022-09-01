<div class="conteudo">
    <form id="form-cadastro" action="" enctype="multipart/form-data" method="post">
        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Resumo Geral</span></div>
            <div class="card-form-body">
                <div class="col-sm-12 form-group">
                    <label for="email" class="control-label">Email</label>
                    <input type="email" name="email" id="email" value="<?= $object['email'] ?>" class="form-control input required" placeholder="Informe um Email..." required />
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
                <div class="col-sm-12 form-group">
                    <label for="nome" class="control-label">Nome</label>
                    <input type="text" name="nome" id="nome" value="<?= $object['nome'] ?>" class="form-control input required" placeholder="Informe um nome..." required />
                </div>

                <div class="col-sm-12 form-group">
                    <label for="cargo" class="control-label">cargo</label>
                    <input type="text" name="cargo" id="cargo" value="<?= $object['cargo'] ?>" class="form-control input required" placeholder="Informe um cargo Prefeito..." required />
                </div>

                <div class="card-form">
                    <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Artigo</span></div>
                    <div class="card-form-body">
                        <div class="row">
                            <div class="col-sm-12 form-group">
                                <textarea name="artigo" id="artigo" class="form-control editor" required><?= $object['artigo'] ?>
                                    </textarea>
                            </div>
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