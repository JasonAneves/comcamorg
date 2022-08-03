<div class="conteudo">
    <form id="form-cadastro" action="" enctype="multipart/form-data" method="post">
        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Resumo Geral</span></div>
            <div class="card-form-body">

                <div class="col-sm-12 form-group">
                    <label for="titulo" class="control-label">Título</label>
                    <input type="text" name="titulo" id="titulo" value="<?= $object['titulo'] ?>" class="form-control input required" placeholder="Informe um título..." required />
                </div>

                <div class="col-sm-12 form-group">
                    <label for="endereco" class="control-label">Endereço</label>
                    <input type="text" name="endereco" id="endereco" value="<?= $object['endereco'] ?>" class="form-control input required" placeholder="Informe um Endereço..." required />
                </div>
                <div class="col-sm-12 form-group">
                    <label for="cep" class="control-label">Cep</label>
                    <input type="text" name="cep" id="cep" value="<?= $object['cep'] ?>" class="form-control input required" placeholder="Informe um Cep..." required />
                </div>
                <div class="col-sm-12 form-group">
                    <label for="telefone" class="control-label">Telefone</label>
                    <input type="text" name="telefone" id="telefone" value="<?= $object['telefone'] ?>" class="form-control input telefone required" placeholder="Informe um Telefone..." required />
                </div>
                <div class="col-sm-12 form-group">
                    <label for="email" class="control-label">Email</label>
                    <input type="email" name="email" id="email" value="<?= $object['email'] ?>" class="form-control input required" placeholder="Informe um Email..." required />
                </div>
                <div class="col-sm-12 form-group">
                    <label for="site" class="control-label">Site</label>
                    <input type="text" name="site" id="site" value="<?= $object['site'] ?>" class="form-control input required" placeholder="Informe um Site..." required />
                </div>
                <div class="col-sm-12 form-group">
                    <div class="row" style="display:flex; align-items:end;">
                        <div class="col-xs-12 col-md-6">
                            <label for="brasao" class="control-label">Brasão do Municipio</label>
                            <div class="input-group">
                                <span class="input-group-btn">
                                    <span class="btn btn-primary btn-file input">
                                        <i class="fa fa-folder-open"></i> Selecionar&hellip;
                                        <input type="file" name="brasao" id="brasao" <?= (!$object['brasao']) ? 'required' : '' ?> />
                                    </span>
                                </span>
                                <input type="text" class="form-control input" readonly value="<?= empty($object['brasao']) ? '' : $object['brasao'] ?>" placeholder="Selecione uma Foto..." />
                            </div>
                        </div>
                        <div class="">
                            <?php if (!empty($object['brasao'])) { ?>
                                <a href="<?= $CAMINHOIMG ?>/<?= $object['brasao'] ?>" class="btn btn-info btn-upload-file-info" target="_blank" data-toggle="tooltip" data-placement="left" title="Baixar Anexo">
                                    <i class="fa fa-cloud-download"></i>
                                </a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 form-group">
                    <label for="prefeito" class="control-label">Prefeito</label>
                    <input type="text" name="prefeito" id="prefeito" value="<?= $object['prefeito'] ?>" class="form-control input required" placeholder="Informe um Prefeito..." required />
                </div>
                <div class="col-sm-12 form-group">
                    
                        <label for="prefeito_sexo" class="control-label">Sexo do Prefeito</label>
                        <div class="form-check">
                            <?php if($object['prefeito_sexo'] == ""){ ?>
                                <input type="radio" name="prefeito_sexo" id="masculino" value="M" checked>
                                <label for="masculino">Masculino</label>
                            <?php } else { ?>
                                <input type="radio" name="prefeito_sexo" id="masculino" value="M" <?php echo ($object['prefeito_sexo'] == "M") ? "checked" : null; ?>>
                                <label for="masculino">Masculino</label>
                            <?php }?>
                            <input type="radio" name="prefeito_sexo" id="feminino" value="F" <?php echo ($object['prefeito_sexo'] == "F") ? "checked" : null; ?>>
                            <label for="feminino">Feminino</label>
                        </div>
                    
                </div>

                <div class="col-sm-12 form-group">
                    <div class="row" style="display:flex; align-items:end;">
                        <div class="col-xs-12 col-md-6">
                            <label for="prefeito_foto" class="control-label">Foto do Prefeito</label>
                            <div class="input-group">
                                <span class="input-group-btn">
                                    <span class="btn btn-primary btn-file input">
                                        <i class="fa fa-folder-open"></i> Selecionar&hellip;
                                        <input type="file" name="prefeito_foto" id="prefeito_foto" <?= (!$object['prefeito_foto']) ? 'required' : '' ?> />
                                    </span>
                                </span>
                                <input type="text" class="form-control input" readonly value="<?= empty($object['prefeito_foto']) ? '' : $object['prefeito_foto'] ?>" placeholder="Selecione uma Foto..." />
                            </div>
                        </div>
                        <div class="">
                            <?php if (!empty($object['prefeito_foto'])) { ?>
                                <a href="<?= $CAMINHOIMG ?>/<?= $object['prefeito_foto'] ?>" class="btn btn-info btn-upload-file-info" target="_blank" data-toggle="tooltip" data-placement="left" title="Baixar Anexo">
                                    <i class="fa fa-cloud-download"></i>
                                </a>
                            <?php } ?>
                        </div>
                    </div>
                </div>


                <div class="col-sm-12 form-group">
                    <label for="vice" class="control-label">Vice Prefeito</label>
                    <input type="text" name="vice" id="vice" value="<?= $object['vice'] ?>" class="form-control input required" placeholder="Informe um Vice Prefeito..." required />
                </div>
                <div class="col-sm-12 form-group">
                            <label for="vice_sexo" class="control-label">Sexo do Vice Prefeito</label>
                            <div class="form-check">
                            <?php if($object['vice_sexo'] == ""){ ?>
                                <input type="radio" name="vice_sexo" id="masculino" value="M" checked>
                                <label for="masculino">Masculino</label>
                            <?php } else { ?>
                                <input type="radio" name="vice_sexo" id="masculino" value="M" <?php echo ($object['vice_sexo'] == "M") ? "checked" : null; ?>>
                                <label for="masculino">Masculino</label>
                            <?php }?>
                            <input type="radio" name="vice_sexo" id="feminino" value="F" <?php echo ($object['vice_sexo'] == "F") ? "checked" : null; ?>>
                            <label for="feminino">Feminino</label>
                        </div>
                </div>

                <div class="col-sm-12 form-group">
                    <div class="row" style="display:flex; align-items:end;">
                        <div class="col-xs-12 col-md-6">
                            <label for="vice_foto" class="control-label">Foto do Vice Prefeito</label>
                            <div class="input-group">
                                <span class="input-group-btn">
                                    <span class="btn btn-primary btn-file input">
                                        <i class="fa fa-folder-open"></i> Selecionar&hellip;
                                        <input type="file" name="vice_foto" id="vice_foto" <?= (!$object['vice_foto']) ? 'required' : '' ?> />
                                    </span>
                                </span>
                                <input type="text" class="form-control input" readonly value="<?= empty($object['vice_foto']) ? '' : $object['vice_foto'] ?>" placeholder="Selecione uma Foto..." />
                            </div>
                        </div>
                        <div class="">
                            <?php if (!empty($object['vice_foto'])) { ?>
                                <a href="<?= $CAMINHOIMG ?>/<?= $object['vice_foto'] ?>" class="btn btn-info btn-upload-file-info" target="_blank" data-toggle="tooltip" data-placement="left" title="Baixar Anexo">
                                    <i class="fa fa-cloud-download"></i>
                                </a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 form-group">
                    <label for="localizacao" class="control-label">Localização</label>
                    <input type="text" name="localizacao" id="localizacao" value="<?= $object['localizacao'] ?>" class="form-control input required" placeholder="Informe um localizacao..." required />
                </div>
                <div class="col-sm-12 form-group">
                    <div class="row" style="display:flex; align-items:end;">
                        <div class="col-xs-12 col-md-6">
                            <label for="mapa" class="control-label">Mapa</label>
                            <div class="input-group">
                                <span class="input-group-btn">
                                    <span class="btn btn-primary btn-file input">
                                        <i class="fa fa-folder-open"></i> Selecionar&hellip;
                                        <input type="file" name="mapa" id="mapa" <?= (!$object['mapa']) ? 'required' : '' ?> />
                                    </span>
                                </span>
                                <input type="text" class="form-control input" readonly value="<?= empty($object['mapa']) ? '' : $object['mapa'] ?>" placeholder="Selecione uma Foto..." />
                            </div>
                        </div>
                        <div class="">
                            <?php if (!empty($object['mapa'])) { ?>
                                <a href="<?= $CAMINHOIMG ?>/<?= $object['mapa'] ?>" class="btn btn-info btn-upload-file-info" target="_blank" data-toggle="tooltip" data-placement="left" title="Baixar Anexo">
                                    <i class="fa fa-cloud-download"></i>
                                </a>
                            <?php } ?>
                        </div>
                    </div>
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