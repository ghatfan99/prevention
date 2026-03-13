<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2 class="mb-4">
    <?= esc($content['title'] ?? 'Formation prévention') ?>
</h2>

<div class="card mb-4">

    <div class="card-body">

        <?= $content['body_html'] ?? '<p>Aucun contenu disponible.</p>' ?>

    </div>

</div>

<?php if (!empty($content['pdf_path'])): ?>

    <a href="<?= base_url($content['pdf_path']) ?>" class="btn btn-secondary">
        Consulter le PDF
    </a>

<?php endif; ?>

<hr>

<a href="<?= site_url('/qcm') ?>" class="btn btn-primary mt-3">
    Commencer le QCM
</a>

<?= $this->endSection() ?>
