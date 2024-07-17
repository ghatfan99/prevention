<?= $this->extend('main_layout'); ?>
<?= $this->section('content'); ?>

<!-- ########## -->

<div class="h-100 p-2">
    <div class="">
        <h5 class="text-custom-primary"><?php echo translate("apropos"); ?></h5>
        <hr class="hr-custom">
    </div>
    <div>
        L'application <span class="fw-bold"> <?php echo translate('templateapplication'); ?> </span> est un modèle de template de logiciel pour G-SCOP.
    </div>
</div>

<!-- ########## -->

<?= $this->endSection(); ?>