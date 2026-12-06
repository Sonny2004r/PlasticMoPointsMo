<?= view('rvm/layouts/header', [
    'title' => 'Waiting for Bottle'
]) ?>

<div class="rvm-waiting fade-in">

    <!-- TOP BAR -->
    <div class="rvm-waiting-topbar">

        <div class="rvm-waiting-brand">

            <img
                src="<?= base_url('assets/rvm/csso.png') ?>"
                class="rvm-waiting-logo"
            >

            <div class="rvm-waiting-brand-text">
                PLASTIC MO, POINTS MO
            </div>

        </div>

    </div>

    <!-- MAIN CONTENT -->
    <main class="rvm-waiting-content">

        <!-- STATUS -->
        <section
            class="rvm-waiting-status status-ready"
            id="machineStatus"
        >

            <div
                class="rvm-waiting-status-icon"
                id="statusIcon"
            >
                ♻️
            </div>

            <h1 id="statusTitle">
                Ready to Recycle
            </h1>

            <p id="statusMessage">
                Please insert your plastic bottle.
            </p>

        </section>

        <!-- BOTTLES + POINTS -->
        <section class="rvm-waiting-stats">

            <div class="rvm-waiting-stat">

                <div class="rvm-waiting-stat-label">
                    Bottles
                </div>

                <div
                    class="rvm-waiting-stat-value"
                    id="bottleCount"
                >
                    0
                </div>

            </div>

            <div class="rvm-waiting-stat">

                <div class="rvm-waiting-stat-label">
                    Points
                </div>

                <div
                    class="rvm-waiting-stat-value"
                    id="points"
                >
                    0
                </div>

            </div>

        </section>

        <!-- TIMER -->
        <div class="rvm-waiting-timer">

            <span class="rvm-waiting-timer-label">
                Time Remaining
            </span>

            <span
                class="rvm-waiting-timer-value"
                id="timer"
            >
                60
            </span>

            <span class="rvm-waiting-timer-label">
                seconds
            </span>

        </div>

        <!-- FINISH -->
        <button
            id="finishButton"
            class="rvm-waiting-finish"
            onclick="finishTransaction()"
        >

            <span class="rvm-waiting-finish-title">
                FINISH TRANSACTION
            </span>

            <span class="rvm-waiting-finish-desc">
                I'm done recycling
            </span>

        </button>

    </main>

</div>

<script>

/* ==========================================
   Transaction Session
========================================== */

const sessionID =
    <?= json_encode(session('current_session_id')) ?>;


/* ==========================================
   Timer Settings
========================================== */

const INACTIVITY_TIMEOUT = 60;

let timeRemaining = INACTIVITY_TIMEOUT;

let timerInterval = null;

let sessionInterval = null;

let machineStatusInterval = null;


/* ==========================================
   Bottle Tracking
========================================== */

let lastBottleCount = 0;


/* ==========================================
   Finishing State
========================================== */

let finishing = false;


/* ==========================================
   Visual Machine Status
========================================== */

let currentMachineStatus = "READY";

let rejectionMessageTimeout = null;

const REJECTION_MESSAGE_DURATION = 3000;

function setVisualStatus(
    status,
    title,
    message,
    icon
)
{
    const container =
        document.getElementById("machineStatus");

    const statusTitle =
        document.getElementById("statusTitle");

    const statusMessage =
        document.getElementById("statusMessage");

    const statusIcon =
        document.getElementById("statusIcon");


    if (statusTitle)
    {
        statusTitle.innerText = title;
    }


    if (statusMessage)
    {
        statusMessage.innerText = message;
    }


    if (statusIcon)
    {
        statusIcon.innerText = icon;
    }


    if (container)
    {
        container.classList.remove(
            "status-ready",
            "status-accepted",
            "status-metal"
        );


        if (status === "METAL")
        {
            container.classList.add(
                "status-metal"
            );
        }
        else if (status === "ACCEPTED")
        {
            container.classList.add(
                "status-accepted"
            );
        }
        else
        {
            container.classList.add(
                "status-ready"
            );
        }
    }


    currentMachineStatus = status;
}

function showReadyStatus()
{
    setVisualStatus(
        "READY",
        "Ready to Recycle",
        "Please insert your plastic bottle.",
        "♻️"
    );
}

function showBottleAcceptedStatus()
{
    setVisualStatus(
        "ACCEPTED",
        "Bottle Accepted!",
        "You may insert another bottle.",
        "✓"
    );
}

function showMetalStatus()
{
    setVisualStatus(
        "METAL",
        "Metal Detected",
        "Please remove the metal item.",
        "⚠️"
    );
}

function showRejectedStatus()
{
    setVisualStatus(
        "REJECTED",
        "Invalid Material",
        "Please insert a clear plastic bottle.",
        "❌"
    );
}


function showRejectedStatusTemporarily()
{
    showRejectedStatus();

    if (rejectionMessageTimeout !== null)
    {
        clearTimeout(rejectionMessageTimeout);
    }

    rejectionMessageTimeout = setTimeout(function()
    {
        rejectionMessageTimeout = null;

        if (
            currentMachineStatus === "REJECTED" ||
            currentMachineStatus === "METAL"
        )
        {
            showReadyStatus();
        }

    }, REJECTION_MESSAGE_DURATION);
}


function showErrorStatus()
{
    setVisualStatus(
        "ERROR",
        "System Error",
        "Please try again or ask for assistance.",
        "⚠️"
    );
}


/* ==========================================
   Reset Timer
========================================== */

function resetTimer()
{
    timeRemaining = INACTIVITY_TIMEOUT;

    updateTimerDisplay();
}


/* ==========================================
   Update Timer Display
========================================== */

function updateTimerDisplay()
{
    document.getElementById("timer").innerText =
        timeRemaining;
}


/* ==========================================
   Start Timer
========================================== */

function startTimer()
{
    if (timerInterval !== null)
    {
        clearInterval(timerInterval);
    }

    timerInterval = setInterval(function()
    {
        if (finishing)
        {
            return;
        }

        timeRemaining--;

        updateTimerDisplay();


        if (timeRemaining <= 0)
        {
            clearInterval(timerInterval);

            finishTransaction(true);
        }

    }, 1000);
}


/* ==========================================
   Check Machine Status (Polling)
========================================== */

function updateMachineStatus()
{
    if (finishing)
    {
        return;
    }


    fetch(
        '<?= site_url('api/machine-status') ?>'
    )
    .then(response =>
    {
        if (!response.ok)
        {
            throw new Error(
                "HTTP Error: " +
                response.status
            );
        }

        return response.json();
    })
    .then(data =>
    {
        /*
        --------------------------------------
        METAL
        --------------------------------------
        */

        if (data.machine_status === "METAL")
        {
            showRejectedStatusTemporarily();
            return;
        }

        if (data.machine_status === "REJECTED")
        {
            showRejectedStatusTemporarily();
            return;
        }


        if (data.machine_status === "ERROR")
        {
            showErrorStatus();
            return;
        }

        if (data.machine_status === "PLASTIC")
        {
            showBottleAcceptedStatus();
            return;
        }

        /*
        --------------------------------------
        READY
        --------------------------------------
        */

        if (
            currentMachineStatus === "ACCEPTED" ||
            currentMachineStatus === "PLASTIC" ||
            currentMachineStatus === "PROCESSING" ||
            currentMachineStatus === "ERROR" ||
            currentMachineStatus === "REJECTED" ||
            currentMachineStatus === "METAL"
        )
        {
            return;
        }

        showReadyStatus();
    })
    .catch(error =>
    {
        console.error(
            "Machine status error:",
            error
        );
    });
}


/* ==========================================
   Check Active Transaction
========================================== */

function checkActiveSession()
{
    if (finishing)
    {
        return;
    }


    fetch(
        "<?= site_url('api/check-session') ?>"
    )
    .then(response =>
    {
        if (!response.ok)
        {
            throw new Error(
                "HTTP Error: " + response.status
            );
        }

        return response.json();
    })
    .then(data =>
{
    console.log(
        "Session:",
        data
    );

        /*
        --------------------------------------
        No active transaction
        --------------------------------------
        */

        if (data.status !== "ACTIVE")
        {
            return;
        }


        /*
        --------------------------------------
        Get bottle count
        --------------------------------------
        */

        const bottleCount =
            parseInt(data.bottle_count) || 0;


        /*
        --------------------------------------
        Get points
        --------------------------------------
        */

        const points =
            parseInt(data.points) || 0;


        /*
        --------------------------------------
        Update display
        --------------------------------------
        */

        document.getElementById(
            "bottleCount"
        ).innerText = bottleCount;


        document.getElementById(
            "points"
        ).innerText = points;


        /*
        --------------------------------------
        Detect new bottle
        --------------------------------------
        */

        if (bottleCount > lastBottleCount)
        {
            console.log(
                "New bottle detected."
            );


            lastBottleCount =
                bottleCount;


            /*
            Reset inactivity timer
            */

            resetTimer();


            /*
            Update visual status
            */

            showBottleAcceptedStatus();
        }


        /*
        --------------------------------------
        Initial state
        --------------------------------------
        */

        if (
            lastBottleCount === 0 &&
            bottleCount === 0 &&
            currentMachineStatus !== "METAL" &&
            currentMachineStatus !== "REJECTED" &&
            currentMachineStatus !== "ERROR" &&
            currentMachineStatus !== "PROCESSING"
        )
        {
            showReadyStatus();
        }

    })
    .catch(error =>
    {
        console.error(
            "Session check error:",
            error
        );
    });
}


/* ==========================================
   Finish Transaction
========================================== */

function finishTransaction(
    autoFinish = false
)
{
    /*
    Prevent multiple requests.
    */

    if (finishing)
    {
        return;
    }


    finishing = true;


    /*
    Stop timer.
    */

    if (timerInterval !== null)
    {
        clearInterval(timerInterval);

        timerInterval = null;
    }


    /*
    Stop session checking.
    */

    if (sessionInterval !== null)
    {
        clearInterval(sessionInterval);

        sessionInterval = null;
    }

    /*
    Stop machine status checking.
    */

    if (machineStatusInterval !== null)
    {
        clearInterval(machineStatusInterval);

        machineStatusInterval = null;
    }

    /*
    Get button.
    */

    const button =
        document.getElementById(
            "finishButton"
        );


    /*
    Update status message.
    */

    if (autoFinish)
    {
        document.getElementById(
            "statusMessage"
        ).innerText =
            "Time expired. Finishing transaction...";
    }
    else
    {
        document.getElementById(
            "statusMessage"
        ).innerText =
            "Finishing transaction, please wait...";
    }


    /*
    Disable button.
    */

    button.disabled = true;


    button.innerHTML = `
        <span class="rvm-waiting-finish-title">
            PROCESSING...
        </span>

        <span class="rvm-waiting-finish-desc">
            Saving transaction details
        </span>
    `;


    /*
    ========================================
    Send Finish Request
    ========================================
    */

    const formData =
        new FormData();


    formData.append(
        "session_id",
        sessionID
    );


    fetch(
        "<?= site_url('rvm/finish-transaction') ?>",
        {
            method: "POST",
            body: formData
        }
    )
    .then(response =>
    {
        if (!response.ok)
        {
            throw new Error(
                "HTTP Error: " + response.status
            );
        }

        return response.json();
    })
    .then(async data =>
    {
        console.log(
            "Finish response:",
            data
        );

        // ====================================
        // SUCCESS
        // ====================================

        if (data.success === true)
        {
            console.log(
                "Transaction successfully finished."
            );

            // Save final transaction data
            sessionStorage.setItem(
                "final_bottle_count",
                data.bottle_count
            );

            sessionStorage.setItem(
                "final_points",
                data.points
            );

            // Trigger ESP32-CAM
            const completedSessionID = data.session_id;

            if (completedSessionID)
            {
                const cameraURL =
                    "http://192.168.254.106/capture-and-upload?session_id=" +
                    encodeURIComponent(completedSessionID);

                try
                {
                    console.log(
                        "Triggering ESP32-CAM for session:",
                        completedSessionID
                    );

                    await fetch(cameraURL, {
                        method: "GET",
                        mode: "no-cors",
                        cache: "no-store"
                    });

                    console.log(
                        "ESP32-CAM request completed."
                    );
                }
                catch (cameraError)
                {
                    console.error(
                        "ESP32-CAM trigger failed:",
                        cameraError
                    );
                }
            }
            else
            {
                console.error(
                    "Camera trigger skipped: Missing session ID."
                );
            }

            // Redirect to completed page
            window.location.replace(
                "<?= site_url('rvm/completed') ?>"
            );

            return;
        }

        // ====================================
        // FAILED
        // ====================================

        alert(
            data.message ||
            "Unable to finish transaction."
        );

        finishing = false;

        button.disabled = false;

        button.innerHTML = `
            <span class="rvm-waiting-finish-title">
                FINISH TRANSACTION
            </span>

            <span class="rvm-waiting-finish-desc">
                I'm done recycling
            </span>
        `;

        startTimer();

        sessionInterval = setInterval(
            checkActiveSession,
            2000
        );
    })
    .catch(error =>
    {
        console.error(
            "Finish error:",
            error
        );

        alert(
            "Unable to finish transaction."
        );

        finishing = false;

        button.disabled = false;

        button.innerHTML = `
            <span class="rvm-waiting-finish-title">
                FINISH TRANSACTION
            </span>

            <span class="rvm-waiting-finish-desc">
                I'm done recycling
            </span>
        `;

        startTimer();

        sessionInterval = setInterval(
            checkActiveSession,
            2000
        );
    });
}


/* ==========================================
   Initialize
========================================== */

    document.addEventListener(
        "DOMContentLoaded",
        function()
        {
            resetTimer();

            startTimer();

            showReadyStatus();

            checkActiveSession();

            sessionInterval =
                setInterval(
                    checkActiveSession,
                    2000
                );

            updateMachineStatus();

            machineStatusInterval =
        setInterval(
            updateMachineStatus,
            1000
        );
        }
    );

</script>

<?= view('rvm/layouts/footer') ?>