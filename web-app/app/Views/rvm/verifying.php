<?= view('rvm/layouts/header', [
    'title' => 'Verifying'
]) ?>

<div class="verify-screen fade-in">

    <div class="verify-card">

        <img src="<?= base_url('assets/rvm/csso.png') ?>" class="logo-small">

        <div class="loader-circle"></div>

        <h2>Verifying Student ID...</h2>

        <p>Please wait.</p>

    </div>

</div>

<?= view('rvm/layouts/footer') ?>