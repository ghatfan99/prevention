<!DOCTYPE html>
<html lang="fr">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= esc($title ?? 'Prévention') ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">

        <a class="navbar-brand" href="<?= site_url('/') ?>">
            Prévention
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('/') ?>">
                        Accueil
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('/qcm') ?>">
                        QCM
                    </a>
                </li>

            </ul>

            <ul class="navbar-nav">

                <li class="nav-item">
<span class="navbar-text me-3">
<?= esc(session('auth.name') ?? session('auth.username')) ?>
</span>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('/dev/logout') ?>">
                        Déconnexion
                    </a>
                </li>

            </ul>

        </div>
    </div>
</nav>


<div class="container container-main">

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>

</div>


<script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>

</body>
</html>
