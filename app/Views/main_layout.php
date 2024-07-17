<!-- debut bloc entete -->
<div class="container-fluid bg-header-center p-2 text-white d-flex justify-content-between align-items-center">
    <a class="navbar-brand fw-bold" href="<?php echo base_url(); ?>">
       <span class="bg-white border rounded-pill pt-2 pb-2 me-2"><span class="brand_logo_img_loggin"> <span class="brand_logo_loggin "> </span> </span></span> 
        <?php echo translate('templateapplication'); ?>
    </a>

    <?php
    if (isset($_SESSION['role'])) {
        $display = true;
    ?>
        <div class="d-flex justify-content-end">
            <div class="btn-group">
                
                <button type="button" class="btn btn-custom-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <?php
                    if (isset($_SESSION['name']) && isset($_SESSION['firstname'])) {
                    ?>
                        <span class="m-5"> <?php echo $_SESSION['name'] . ' ' . $_SESSION['firstname']; ?> </span>
                    <?php
                    } else {
                    ?>
                        <span class="m-5">Nom Prénom Visiteur</span>
                    <?php
                    }
                    ?>

                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#">Action</a></li>
                    <li><a class="dropdown-item" href="#">Autre action</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item" href="<?= url_to('home_logout') ?>"><?php echo translate('deconnexion'); ?></a></li>
                </ul>
            </div>
        </div>
    <?php
    } //fin else
    ?>
</div>
<!-- fin bloc entete -->

<?php
if (isset($_SESSION['role'])) {
    $display = true;
?>
    <!-- début bloc si l'utilisateur est authentifié -->

    <!-- wrapper -->
    <div class="wrapper">
        <!-- Sidebar  -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <!-- <h5>G-SCOP Framework</h5> -->
            </div>

            <ul class="list-unstyled components">
                <!-- <p>Dummy Heading</p> -->
                <li class="active">
                    <a href="#homeSubmenu" data-toggle="collapse" data-bs-toggle="collapse" href="#homeSubmenu" aria-expanded="false" aria-controls="homeSubmenu" class="dropdown-toggle"><i class="icon-home"></i> Home</a>
                    <ul class="collapse list-unstyled" id="homeSubmenu">
                        <li>
                            <a href="#">Home 1</a>
                        </li>
                        <li>
                            <a href="#">Home 2</a>
                        </li>
                        <li>
                            <a href="#">Home 3</a>
                        </li>
                    </ul>
                </li>
                <li class="active">
                    <a href="#pageSubmenu" data-toggle="collapse" data-bs-toggle="collapse" href="#pageSubmenu" aria-expanded="false" aria-controls="pageSubmenu" class="dropdown-toggle"><i class="icon-chart-bar"></i> Page</a>
                    <ul class="collapse list-unstyled" id="pageSubmenu">
                        <li>
                            <a href="#">Page 1</a>
                        </li>
                        <li>
                            <a href="#">Page 2</a>
                        </li>
                        <li>
                            <a href="#">Page 3</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="#"><i class="icon-info-circled"></i> About</a>
                </li>
                <li>
                    <a href="#"><i class="icon-folder"></i> Portfolio</a>
                </li>
                <li>
                    <a href="#"><i class="icon-phone"></i> Contact</a>
                </li>
            </ul>
        </nav>

        <!-- Page Content  -->
        <div id="content">

            <!-- debut navbar -->
            <nav class="navbar navbar-expand-lg bg-body-tertiary">
                <div class="container-fluid">
                    <!-- <a class="navbar-brand" href="#">Navbar</a> -->
                    <button type="button" id="sidebarCollapse" class="btn">
                        <i class="icon-align-left"></i>
                        <span></span>
                    </button>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="#">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Features</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Pricing</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link disabled" aria-disabled="true">Disabled</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
            <!-- fin navbar -->

            <!-- début page centrale -->
            <div id="content-main" class="ml-2 mr-2 mt-2">
                <!-- commont var user by default_jquery.js -->
                <form action="">
                    <input type="hidden" id="base_url" value="<?= base_url() ?>">
                </form>
                <span id="chargemaincontent" class="loaderimg"></span>
                <div id="zonemaincontent">
                    <?= $this->renderSection('content') ?>
                </div>
            </div>
            <!-- fin page centrale -->

        </div>
    </div>
    <!-- fin bloc si l'utilisateur est authentifié -->
<?php
} else {
?>
    <!-- début bloc si l'utilisateur n'est pas authentifié -->

    <?= $this->renderSection('content') ?>

    <!-- fin bloc si l'utilisateur n'est pas authentifié -->
<?php
} //fin else
?>