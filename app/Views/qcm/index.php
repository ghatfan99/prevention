<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2 class="mb-4">
    Questionnaire de prévention
</h2>

<form method="post" action="<?= site_url('/qcm/submit') ?>">

    <?= csrf_field() ?>

    <?php foreach ($questions as $index => $question): ?>

        <div class="qcm-question">

            <p>
                <strong>Question <?= $index + 1 ?> :</strong>
                <?= esc($question['question_text']) ?>
            </p>

            <?php foreach ($question['choices'] as $choice): ?>

                <div class="form-check">

                    <input
                        class="form-check-input"
                        type="radio"
                        name="answers[<?= $question['id'] ?>]"
                        value="<?= $choice['id'] ?>"
                        required
                    >

                    <label class="form-check-label">
                        <?= esc($choice['choice_text']) ?>
                    </label>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endforeach; ?>

    <div class="mb-3">

        <label class="form-label">
            Signature (Nom Prénom)
        </label>

        <input
            type="text"
            name="signature_text"
            class="form-control"
            required
        >

    </div>

    <button class="btn btn-success">
        Valider le QCM
    </button>

</form>

<?= $this->endSection() ?>
