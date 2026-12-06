<?= view('rvm/layouts/header', [
    'title' => 'Student Login'
]) ?>

<div class="student-screen fade-in">

    <!-- =========================================================
         UPPER CARD: STUDENT ID KEYPAD (Main Kiosk Card)
         ========================================================= -->
    <div class="student-card kiosk-enter-anim">

        <img src="<?= base_url('assets/rvm/csso.png') ?>" class="logo-small" alt="CSSO Logo">

        <h1>Plastic Mo, Points Mo</h1>

        <h2>Enter Student ID</h2>

        <div id="studentDisplay" class="student-display" aria-live="polite">
            __-____
        </div>

        <p id="message" class="message"></p>

        <div class="keypad">

            <button type="button" onclick="pressKey('1')">1</button>
            <button type="button" onclick="pressKey('2')">2</button>
            <button type="button" onclick="pressKey('3')">3</button>

            <button type="button" onclick="pressKey('4')">4</button>
            <button type="button" onclick="pressKey('5')">5</button>
            <button type="button" onclick="pressKey('6')">6</button>

            <button type="button" onclick="pressKey('7')">7</button>
            <button type="button" onclick="pressKey('8')">8</button>
            <button type="button" onclick="pressKey('9')">9</button>

            <button type="button" class="clear-btn" onclick="clearID()" aria-label="Clear student ID">
                C
            </button>

            <button type="button" onclick="pressKey('0')">0</button>

            <button type="button" class="ok-btn" onclick="submitID()" aria-label="Submit student ID">
                OK
            </button>

        </div>

        <!-- Enlarger Back to Welcome Button -->
        <div class="student-card-footer">
            <a href="<?= site_url('rvm/home') ?>" class="rvm-back-home-btn" aria-label="Return to welcome screen">
                <span class="back-arrow">←</span>
                <span>Back to Welcome</span>
            </a>
        </div>

    </div>


    <!-- =========================================================
         LOWER DISPLAY: INTERACTIVE LOG-IN INSTRUCTIONS (In the space below)
         ========================================================= -->
    <div class="student-instructions-card kiosk-enter-anim">

        <div class="instructions-header">
            <div class="instructions-badge">📖 Kiosk Guide</div>
            <h3 class="instructions-title">How to Log In</h3>
            <p class="instructions-subtitle">Follow these 3 simple steps to access your RVM account</p>
        </div>

        <!-- Dynamic Live Status Banner -->
        <div class="instr-status-banner" id="instrStatusBanner">
            <span>👉 Touch any number on the keypad above to begin entering your Student ID.</span>
        </div>

        <!-- Live Digit Tracker -->
        <div class="instr-digit-tracker" id="instrDigitTracker">
            <span class="instr-tracker-label">ID Progress:</span>
            <div class="instr-digit-pill" id="instrDigit0">•</div>
            <div class="instr-digit-pill" id="instrDigit1">•</div>
            <span class="instr-digit-dash">-</span>
            <div class="instr-digit-pill" id="instrDigit2">•</div>
            <div class="instr-digit-pill" id="instrDigit3">•</div>
            <div class="instr-digit-pill" id="instrDigit4">•</div>
            <div class="instr-digit-pill" id="instrDigit5">•</div>
        </div>

        <!-- Interactive 3-Step Guide Grid -->
        <div class="instructions-steps-grid">

            <!-- Step 1 -->
            <div class="instr-step-card active" id="instrStepCard1" onclick="focusKeypad()">
                <div class="instr-step-top">
                    <div class="instr-step-num" id="instrStepNum1">1</div>
                    <div class="instr-step-icon">🔢</div>
                </div>
                <div class="instr-step-title">Enter Student ID</div>
                <div class="instr-step-desc">
                    Type your 6-digit ID number (e.g. <strong>23-0950</strong>) using the keypad above.
                </div>
            </div>

            <!-- Step 2 -->
            <div class="instr-step-card" id="instrStepCard2" onclick="showAutoLoginTip()">
                <div class="instr-step-top">
                    <div class="instr-step-num" id="instrStepNum2">2</div>
                    <div class="instr-step-icon">⚡</div>
                </div>
                <div class="instr-step-title">Instant Login</div>
                <div class="instr-step-desc">
                    The machine automatically logs you in on the 6th digit, or press the green <strong>OK</strong> button.
                </div>
            </div>

            <!-- Step 3 -->
            <div class="instr-step-card" id="instrStepCard3" onclick="showDashboardFeatures()">
                <div class="instr-step-top">
                    <div class="instr-step-num" id="instrStepNum3">3</div>
                    <div class="instr-step-icon">♻️</div>
                </div>
                <div class="instr-step-title">Recycle &amp; Earn</div>
                <div class="instr-step-desc">
                    Insert plastic bottles, view current points, clear school fines, or redeem exciting rewards.
                </div>
            </div>

        </div>

        <!-- Interactive Quick-Help Chips -->
        <div class="instructions-chips-row">
            <button type="button" class="instr-chip-btn" onclick="showIDFormatInfo()">
                <span>💡</span>
                <span>Format: 23-0950 (Year-Number)</span>
            </button>

            <button type="button" class="instr-chip-btn" onclick="showTypoTip()">
                <span>🔄</span>
                <span>Made a typo? Tap "C" to Clear</span>
            </button>

            <button type="button" class="instr-chip-btn" onclick="showNeedHelpInfo()">
                <span>❓</span>
                <span>Need Help? Account Guide</span>
            </button>
        </div>

    </div>

</div>

<script>
    window.RVM_VERIFY_URL = "<?= site_url('rvm/verify') ?>";
    window.RVM_DASHBOARD_URL = "<?= site_url('rvm/dashboard') ?>";
</script>

<?= view('rvm/layouts/footer') ?>