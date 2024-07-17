<?php

use Config\Services;
?>

<div class="h-95-custom bg-custom">
    <div class="d-flex align-items-center justify-content-center h-95-custom">
        <div class="user_card">
            <div class="d-flex justify-content-center">
                <div class="brand_logo_container d-flex align-items-center justify-content-center">
                    <span class="text-shadow-custom title_logo fw-bold text-custom-primary"><?php echo translate("templateapplication"); ?></span>
                    <span class="brand_logo_img"> <span class="brand_logo"> </span> </span>
                </div>
            </div>
            <div class="d-flex justify-content-center form_container">
                <form method="post" action="<?= base_url('home/set_loggin') ?>" onsubmit="return validLoggin(this);" name="formauthentification" class="needs-validation" novalidate>

                    <?php
                    //CAS
                    if (Services::checkCasAuthentication() === true) {
                        $accesscasvalue = getRandomHash() . time();
                        $newdata = [
                            'accesscas' =>  $accesscasvalue
                        ];
                        $basesession->set($newdata);
                    ?>
                        <div class="input-group mb-4 login_container">
                            <input type="hidden" name="accesscas" class="form-control input_user" value="" required>
                            <button onclick="validAccessCas('formauthentification','<?php echo $accesscasvalue; ?>')" type="button" name="buttonaccesscas" class="btn login_btn_visitor mt-3"><?php echo translate("connexionparcas"); ?></button>
                        </div>
                        <div class="text-center text-dark text-shadow-custom mb-2">
                            <?php
                            if (defined('ENVIRONMENT') && strtolower(ENVIRONMENT) == 'development') {
                            ?>
                                <span class="text-danger" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" data-bs-title="<?php echo translate("textldapcourccircuite"); ?>."><i class="icon-attention"></i> <?php echo translate("attentionwarning"); ?></span>
                            <?php
                            } //fin if
                            ?>
                            <?php echo translate("authentificationparldap"); ?> / <?php echo translate("local"); ?>
                        </div>

                    <?php
                    }
                    ?>

                    <div class="input-group mb-3">
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="icon-user"></i></span>
                        </div>
                        <input type="text" name="identifiant" id="identifiant" class="form-control input_user" value="" placeholder="<?php echo translate("identifiant"); ?>" required>
                        <div class="invalid-feedback">
                            <span class="bg-danger text-white p-1 rounded"><?php echo translate("saisirvotre"); ?> - <?php echo translate("identifiant"); ?>!</span>
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="icon-key"></i></span>
                        </div>
                        <input type="password" name="motdepasse" id="motdepasse" class="form-control input_pass" value="" placeholder="<?php echo translate("motdepasse"); ?>" required>
                        <div class="invalid-feedback">
                            <span class="bg-danger text-white p-1 rounded"><?php echo translate("saisirvotre"); ?> - <?php echo translate("motdepasse"); ?>!</span>
                        </div>
                    </div>
                    <div class="text-center mt-3 mb-5 login_container">
                        <?php
                        $log_csrf_token = getRandomHash() . time();
                        $newdata = [
                            'log_csrf_token' =>  $log_csrf_token
                        ];
                        $basesession->set($newdata);
                        ?>
                        <input type="hidden" name="log_csrf_token" class="form-control input_user" value="<?php echo $log_csrf_token; ?>" required>
                        <button type="submit" name="button" id="buttonconnexion" class="btn login_btn"><?php echo translate("connexion"); ?></button>
                    </div>

                    <?php
                    if (isset($errormessage) && !empty($errormessage) && !is_null($errormessage)) {
                        $texterror = ($errormessage == 'errorserver' && isset($_COOKIE['errorserver_message'])) ? $_COOKIE['errorserver_message'] : translate($errormessage);
                        $textmessage = $texterror . ' <br> ' . translate("echecoperation") . ' !';
                        $typeAlert = 'danger';
                    ?>
                        <div class="alert-fadeout text-center alert alert-<?php echo $typeAlert; ?>" role="alert">
                            <?php echo $textmessage; ?>
                        </div>
                    <?php
                    } //fin if
                    ?>
                </form>
            </div>
            <div class="d-flex justify-content-center text-center text-custom-primary text-shadow-custom">
                <?php echo translate("textedescriptiontemplateapplication"); ?>
            </div>
        </div>
    </div>
</div>