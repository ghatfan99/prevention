<!-- footer wrapper-->
<div class="footer_wrapper d-flex justify-content-center p-2">
    <ul class="list-inline">
        <li class="list-inline-item"><span class="nav-link"><?php echo translate('gscop'); ?></span></li>
        <li class="list-inline-item"><span class="nav-link">-</span></li>
        <li class="list-inline-item"><span class="nav-link"><?php echo translate('templateapplication'); ?></span></li>
        <li class="list-inline-item"><span class="nav-link">-</span></li>
        <li class="list-inline-item"><span class="nav-link"><?php echo translate('version') . ' ' . getReleaseApp('version'); ?></span></li>
        <li class="list-inline-item"><span class="nav-link">-</span></li>
        <li class="list-inline-item"><a class="nav-link text-info" href="<?php echo base_url() . "home/show_homegenerique/about"; ?>"><?php echo translate('apropos'); ?></a></li>
        <li class="list-inline-item"><span class="nav-link">-</span></li>
        <li class="list-inline-item"><?php echo translate('languepreferee'); ?></li>
        <li class="list-inline-item"><a class="nav-link text-info" href="#" onclick="setCookieLang('<?php echo getCookieNameLanguage(); ?>', 'fr');"><?php echo translate('francaisorigin'); ?></a></li>
        <li class="list-inline-item"><a class="nav-link text-info" href="#" onclick="setCookieLang('<?php echo getCookieNameLanguage(); ?>', 'en');"><?php echo translate('anglaisorigin'); ?></a></li>
    </ul>
</div>


<!-- Global JS -->
<script src="<?php echo base_url() ?>asset/node_modules/jquery/dist/jquery.min.js"></script>
<script src="<?php echo base_url() ?>js/default_script.js"></script>

<!-- Bootstrap JS -->
<script src="<?php echo base_url() ?>asset/node_modules/@popperjs/core/dist/umd/popper.js"></script>
<script src="<?php echo base_url() ?>asset/node_modules/bootstrap/dist/js/bootstrap.bundle.js"></script>

<!-- summernote js -->
<script src="<?php echo base_url() ?>asset/summernote-0.8/summernote-bs4.min.js"></script>

<!-- jquery-ui-1.13.2 -->
<script src="<?php echo base_url() ?>asset/jquery-ui-1.13.2/jquery-ui.js"></script>
<script src="<?php echo base_url() ?>asset/jquery-ui-1.13.2/ui/i18n/datepicker-fr.js"></script>

</body>
</html>