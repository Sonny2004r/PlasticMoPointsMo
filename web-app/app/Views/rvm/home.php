<?= view('rvm/layouts/header', [
    'title' => 'Welcome'
]) ?>

<div class="rvm-home fade-in">

    <!-- =====================================
         TOP BAR
         ===================================== -->

    <header class="rvm-topbar">

        <div class="rvm-brand">

            <img
                src="<?= base_url('assets/rvm/csso.png') ?>"
                alt="CSO Logo"
                class="rvm-logo">

            <div class="rvm-brand-text">

                <strong>PLASTIC MO, POINTS MO</strong>

                <span>Reverse Vending Machine</span>

            </div>

        </div>

        <div class="rvm-topbar-right">

            <div class="rvm-clock" id="rvmClock">

                <span class="rvm-time" id="rvmTime">--:--</span>

                <span class="rvm-date" id="rvmDate">-- ---- ----</span>

            </div>

            <div class="rvm-status">

                <span class="status-dot"></span>

                SYSTEM READY

            </div>

        </div>

    </header>


    <!-- =====================================
         MAIN HOME CONTENT — single hero, no card
         ===================================== -->

    <main class="rvm-home-content">

        <div class="recycle-symbol">
            ♻
        </div>

        <h1>
            Recycle Today.
            <br>
            <span>Earn Points.</span>
        </h1>

        <p class="rvm-lede">
            Turn your plastic bottles into points
            and help keep our CAMPUS clean.
        </p>

        
        <div class="rvm-cta-wrap">

            <button
                class="rvm-start-button"
                onclick="goNext()">

                <span>
                    START
                </span>

                <span class="start-arrow">
                    →
                </span>

            </button>

            <p class="rvm-cta-caption">
                Tap START and enter your Student ID to begin
            </p>

        </div>

    </main>


    <!-- =====================================
         BOTTOM BAR
         ===================================== -->

    <footer class="rvm-home-footer">

        <div>
            ♻ Plastic Recycling
        </div>

        <div>
            1 Bottle = 5 Points
        </div>

        <div class="rvm-footer-hint">
            Touch START to begin
            <span class="hint-arrow">→</span>
        </div>

    </footer>

</div>


<script>

function goNext()
{
    document.body.classList.add("fade-out");

    setTimeout(function()
    {
        window.location.href = "<?= base_url('rvm/student-id') ?>";

    }, 400);
}

function updateClock()
{
    var now = new Date();

    var timeEl = document.getElementById('rvmTime');
    var dateEl = document.getElementById('rvmDate');

    if (!timeEl || !dateEl) return;

    timeEl.textContent = now.toLocaleTimeString('en-PH', {
        hour: '2-digit',
        minute: '2-digit'
    });

    dateEl.textContent = now.toLocaleDateString('en-PH', {
        weekday: 'long',
        month: 'long',
        day: 'numeric'
    });
}

updateClock();
setInterval(updateClock, 1000 * 30);

</script>

<?= view('rvm/layouts/footer') ?>