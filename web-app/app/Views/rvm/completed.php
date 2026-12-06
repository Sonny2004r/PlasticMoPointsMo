<?= view('rvm/layouts/header', [
    'title' => 'Transaction Complete'
]) ?>


<div class="rvm-completed fade-in">


    <!-- =========================================
         TOP BAR
    ========================================== -->

    <div class="rvm-completed-topbar">

        <div class="rvm-completed-brand">

            <img
                src="<?= base_url('assets/rvm/csso.png') ?>"
                class="rvm-completed-logo"
            >

            <div class="rvm-completed-brand-text">
                PLASTIC MO, POINTS MO
            </div>

        </div>

    </div>


    <!-- =========================================
         MAIN CONTENT
    ========================================== -->

    <main class="rvm-completed-content">


        <!-- =====================================
             SUCCESS
        ====================================== -->

        <section class="rvm-completed-success">

            <div class="rvm-completed-icon">
                ✓
            </div>


            <h1>
                Transaction Complete!
            </h1>


            <p>
                Thank you for recycling.
            </p>

        </section>


        <!-- =====================================
             RESULTS
        ====================================== -->

        <section class="rvm-completed-results">


            <!-- BOTTLES -->

            <div class="rvm-completed-stat">

                <div class="rvm-completed-stat-label">
                    BOTTLES RECYCLED
                </div>

                <div
                    class="rvm-completed-stat-value"
                    id="finalBottleCount"
                >
                    0
                </div>

            </div>


            <!-- POINTS -->

            <div class="rvm-completed-stat rvm-completed-points">

                <div class="rvm-completed-stat-label">
                    POINTS EARNED
                </div>

                <div
                    class="rvm-completed-stat-value"
                    id="finalPoints"
                >
                    0
                </div>

            </div>


        </section>


        <!-- =====================================
             DONE BUTTON
        ====================================== -->

        <button
            id="doneButton"
            class="rvm-completed-done"
            onclick="returnToDashboard()"
        >

            <span class="rvm-completed-done-title">
                DONE ✓
            </span>

            <span class="rvm-completed-done-desc">
                Return to your dashboard
            </span>

        </button>


    </main>

</div>


<script>

/* ==========================================
   GET FINAL TRANSACTION DATA
========================================== */

const bottleCount =
    sessionStorage.getItem(
        "final_bottle_count"
    ) || 0;


const points =
    sessionStorage.getItem(
        "final_points"
    ) || 0;


/* ==========================================
   DISPLAY FINAL RESULTS
========================================== */

document.getElementById(
    "finalBottleCount"
).innerText = bottleCount;


document.getElementById(
    "finalPoints"
).innerText = points;


/* ==========================================
   RETURN TO DASHBOARD
========================================== */

function returnToDashboard()
{
    /*
    ------------------------------------------
    Clear temporary transaction information
    ------------------------------------------
    */

    sessionStorage.removeItem(
        "final_bottle_count"
    );

    sessionStorage.removeItem(
        "final_points"
    );


    /*
    ------------------------------------------
    Return to dashboard
    ------------------------------------------
    */

    window.location.href =
        "<?= site_url('rvm/dashboard') ?>";
}

</script>


<?= view('rvm/layouts/footer') ?>