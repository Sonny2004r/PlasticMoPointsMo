<?= view('rvm/layouts/header', [
    'title' => 'Plastic Mo, Points Mo'
]) ?>

<div class="splash-screen">

    <div class="splash-content">

        <img
            src="<?= base_url('assets/rvm/csso.png') ?>"
            class="logo">

        <h1>Plastic Mo, Points Mo</h1>

        <h2>Reverse Vending Machine</h2>

        <p>
            Recycle Plastic Bottles
            <br>
            Earn Reward Points
        </p>

        <div class="loader">

            <div class="loader-bar"></div>

        </div>

        <span class="loading-text">

            Loading...

        </span>

    </div>

</div>

<script>

setTimeout(function(){

    window.location.href="<?= base_url('rvm/home') ?>";

},3000);

</script>

<?= view('rvm/layouts/footer') ?>