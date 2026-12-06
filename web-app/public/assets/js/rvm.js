/**
 * ==============================================================================
 * PLASTIC MO, POINTS MO - RVM KIOSK TOUCH ENGINE & LOGIC
 * Optimized for portrait kiosk touchscreens with zero-latency tactile feedback
 * ==============================================================================
 */

let studentID = "";
let autoSubmitTimer = null;
let isSubmitting = false;

/* ==============================================================================
   AUDIO FEEDBACK (Commercial Kiosk Synthesizer - 0ms Latency)
   ============================================================================== */
function playKioskClickSound(type = 'tap') {
    try {
        const AudioContextClass = window.AudioContext || window.webkitAudioContext;
        if (!AudioContextClass) return;

        if (!window._kioskAudioCtx) {
            window._kioskAudioCtx = new AudioContextClass();
        }

        if (window._kioskAudioCtx.state === 'suspended') {
            window._kioskAudioCtx.resume();
        }

        const ctx = window._kioskAudioCtx;
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();

        osc.connect(gain);
        gain.connect(ctx.destination);

        const now = ctx.currentTime;

        if (type === 'tap') {
            // Soft tactile blip (ATM style)
            osc.type = 'sine';
            osc.frequency.setValueAtTime(560, now);
            osc.frequency.exponentialRampToValueAtTime(740, now + 0.04);
            gain.gain.setValueAtTime(0.04, now);
            gain.gain.exponentialRampToValueAtTime(0.001, now + 0.04);
            osc.start(now);
            osc.stop(now + 0.04);
        } else if (type === 'ok' || type === 'success') {
            // Cheerful ascending confirmation chime
            osc.type = 'sine';
            osc.frequency.setValueAtTime(520, now);
            osc.frequency.exponentialRampToValueAtTime(1040, now + 0.12);
            gain.gain.setValueAtTime(0.06, now);
            gain.gain.exponentialRampToValueAtTime(0.001, now + 0.12);
            osc.start(now);
            osc.stop(now + 0.12);
        } else if (type === 'error') {
            // Low error warble
            osc.type = 'triangle';
            osc.frequency.setValueAtTime(320, now);
            osc.frequency.linearRampToValueAtTime(190, now + 0.15);
            gain.gain.setValueAtTime(0.07, now);
            gain.gain.exponentialRampToValueAtTime(0.001, now + 0.15);
            osc.start(now);
            osc.stop(now + 0.15);
        }
    } catch (e) {
        // AudioContext not permitted or supported; continue silently
    }
}

/* ==============================================================================
   TOUCH RIPPLE ENGINE
   ============================================================================== */
function createKioskRipple(e, target) {
    if (!target) return;
    target.classList.add('rvm-ripple-target');

    const rect = target.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const ripple = document.createElement('span');
    ripple.className = 'rvm-touch-ripple';
    ripple.style.width = ripple.style.height = `${size}px`;

    const clientX = e.clientX || (e.touches && e.touches[0] ? e.touches[0].clientX : rect.left + rect.width / 2);
    const clientY = e.clientY || (e.touches && e.touches[0] ? e.touches[0].clientY : rect.top + rect.height / 2);

    ripple.style.left = `${clientX - rect.left - size / 2}px`;
    ripple.style.top = `${clientY - rect.top - size / 2}px`;

    target.appendChild(ripple);

    setTimeout(() => {
        if (ripple.parentNode) {
            ripple.parentNode.removeChild(ripple);
        }
    }, 450);
}

// Global touch/pointer listener for all buttons and kiosk actions
document.addEventListener('pointerdown', function(e) {
    const btn = e.target.closest('button, .menu-btn, .logout-btn, .start-btn, .rvm-start-button, .rvm-back-home-btn, .rvm-modal-close-btn, .instr-chip-btn, .instr-step-card');
    if (btn) {
        createKioskRipple(e, btn);
        if (!btn.hasAttribute('data-no-sound')) {
            playKioskClickSound('tap');
        }
    }
}, { passive: true });

/* ==============================================================================
   SMOOTH KIOSK PAGE NAVIGATION INTERCEPTOR
   ============================================================================== */
document.addEventListener('click', function(e) {
    const link = e.target.closest('a.menu-btn, a.start-btn, a.rvm-start-button, a.rvm-back-home-btn');
    if (link && link.href && !link.target && !e.ctrlKey && !e.metaKey) {
        const href = link.href;
        e.preventDefault();

        const screen = document.querySelector('.dashboard-card, .student-card, .rvm-home-content, .welcome-card');
        if (screen) {
            screen.classList.add('kiosk-exit-anim');
        } else {
            document.body.classList.add('fade-out');
        }

        setTimeout(() => {
            window.location.href = href;
        }, 220);
    }
});

/* ==============================================================================
   STUDENT ID DISPLAY & KEYPAD LOGIC
   ============================================================================== */
function updateDisplay() {
    const displayEl = document.getElementById("studentDisplay");
    if (!displayEl) return;

    let display = "__-____";

    for (let i = 0; i < studentID.length; i++) {
        if (i < 2) {
            display = display.substring(0, i) + studentID[i] + display.substring(i + 1);
        } else {
            let pos = i + 1;
            display = display.substring(0, pos) + studentID[i] + display.substring(pos + 1);
        }
    }

    displayEl.innerHTML = display;

    // Visual feedback when fully entered
    if (studentID.length === 6) {
        displayEl.classList.add('ready-submit');
        // Auto-appear / auto-submit with smooth delay
        clearTimeout(autoSubmitTimer);
        autoSubmitTimer = setTimeout(() => {
            if (!isSubmitting) {
                submitID();
            }
        }, 280);
    } else {
        displayEl.classList.remove('ready-submit');
        clearTimeout(autoSubmitTimer);
    }

    // Update Interactive Instructions display below
    updateInteractiveInstructions();
}

function updateInteractiveInstructions() {
    // 1. Update live digit tracker pills
    for (let i = 0; i < 6; i++) {
        const pill = document.getElementById(`instrDigit${i}`);
        if (pill) {
            if (i < studentID.length) {
                pill.classList.add('filled');
                pill.textContent = studentID[i];
            } else {
                pill.classList.remove('filled');
                pill.textContent = '•';
            }
        }
    }

    // 2. Update dynamic status banner
    const banner = document.getElementById('instrStatusBanner');
    if (banner) {
        if (studentID.length === 0) {
            banner.className = 'instr-status-banner';
            banner.innerHTML = '<span>👉 Touch any number on the keypad above to begin entering your Student ID.</span>';
        } else if (studentID.length < 6) {
            banner.className = 'instr-status-banner';
            banner.innerHTML = `<span>⌨️ Entering ID: <strong>${studentID.length} of 6 digits entered</strong> (e.g. 23-0950)</span>`;
        } else {
            banner.className = 'instr-status-banner ready';
            banner.innerHTML = '<span>⚡ <strong>6 Digits Complete!</strong> Verifying and logging in automatically...</span>';
        }
    }

    // 3. Update step cards active status
    const step1 = document.getElementById('instrStepCard1');
    const step2 = document.getElementById('instrStepCard2');

    if (step1 && step2) {
        if (studentID.length < 6) {
            step1.classList.add('active');
            step1.classList.remove('completed');
            step2.classList.remove('active');
        } else {
            step1.classList.remove('active');
            step1.classList.add('completed');
            step2.classList.add('active');
        }
    }
}

function pressKey(num) {
    if (isSubmitting || studentID.length >= 6) return;

    clearTimeout(autoSubmitTimer);
    studentID += num;

    const msgEl = document.getElementById("message");
    if (msgEl) msgEl.innerHTML = "";

    updateDisplay();
}

function clearID() {
    if (isSubmitting) return;

    clearTimeout(autoSubmitTimer);
    studentID = "";

    const displayEl = document.getElementById("studentDisplay");
    if (displayEl) {
        displayEl.classList.remove('ready-submit', 'verifying', 'rvm-shake');
    }

    const msgEl = document.getElementById("message");
    if (msgEl) msgEl.innerHTML = "";

    updateDisplay();
}

async function submitID() {
    if (isSubmitting) return;
    clearTimeout(autoSubmitTimer);

    const displayEl = document.getElementById("studentDisplay");
    const msgEl = document.getElementById("message");

    if (studentID.length !== 6) {
        playKioskClickSound('error');
        if (msgEl) msgEl.innerHTML = "Please enter a valid Student ID.";
        if (displayEl) {
            displayEl.classList.remove('rvm-shake');
            void displayEl.offsetWidth; // Force reflow
            displayEl.classList.add('rvm-shake');
        }
        return;
    }

    isSubmitting = true;
    playKioskClickSound('ok');

    if (msgEl) msgEl.innerHTML = "";
    if (displayEl) {
        displayEl.classList.add('verifying');
    }

    let formatted = studentID.substring(0, 2) + "-" + studentID.substring(2);

    const verifyUrl = window.RVM_VERIFY_URL || "/rvm/verify";
    const dashboardUrl = window.RVM_DASHBOARD_URL || "/rvm/dashboard";

    try {
        const response = await fetch(verifyUrl, {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "student_id=" + encodeURIComponent(formatted)
        });

        const result = await response.json();

        if (result.success) {
            playKioskClickSound('success');
            const card = document.querySelector('.student-card');
            const instrCard = document.querySelector('.student-instructions-card');
            if (card) {
                card.classList.add('kiosk-exit-anim');
            }
            if (instrCard) {
                instrCard.classList.add('kiosk-exit-anim');
            }
            if (!card && !instrCard) {
                document.body.classList.add("fade-out");
            }

            setTimeout(() => {
                window.location.href = dashboardUrl;
            }, 220);
        } else {
            isSubmitting = false;
            playKioskClickSound('error');

            if (displayEl) {
                displayEl.classList.remove('verifying');
                displayEl.classList.remove('rvm-shake');
                void displayEl.offsetWidth;
                displayEl.classList.add('rvm-shake');
            }

            if (msgEl) {
                msgEl.innerHTML = result.message || "Student ID Not Found.";
            }

            const banner = document.getElementById('instrStatusBanner');
            if (banner) {
                banner.className = 'instr-status-banner';
                banner.innerHTML = `<span>⚠️ <strong>${result.message || 'ID Not Found'}</strong>. Tap the red "C" button to re-enter.</span>`;
            }
        }
    } catch (err) {
        isSubmitting = false;
        playKioskClickSound('error');

        if (displayEl) {
            displayEl.classList.remove('verifying');
        }

        if (msgEl) {
            msgEl.innerHTML = "Network error. Please try again.";
        }
    }
}

/* ==============================================================================
   INTERACTIVE INSTRUCTIONS HELP DIALOGS / CLICKS
   ============================================================================== */
function focusKeypad() {
    const card = document.querySelector('.student-card');
    if (card) {
        card.scrollIntoView({ behavior: 'smooth', block: 'start' });
        const displayEl = document.getElementById('studentDisplay');
        if (displayEl) {
            displayEl.classList.add('ready-submit');
            setTimeout(() => displayEl.classList.remove('ready-submit'), 600);
        }
    }
}

function showIDFormatInfo() {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Student ID Format',
            html: `
                <div style="text-align: left; padding: 6px; font-size: 15px; color: #1e293b;">
                    <p style="margin-bottom: 12px;">Your Student ID is a 6-digit number formatted as <strong>YY-XXXX</strong>:</p>
                    <div style="background: #eff6ff; border-left: 4px solid #2563eb; padding: 12px 14px; border-radius: 8px; margin-bottom: 14px;">
                        <div>• <strong>23</strong> = Enrolled Academic Year (e.g., 2023)</div>
                        <div>• <strong>0950</strong> = Your 4-digit student sequence number</div>
                        <div style="margin-top: 8px; font-weight: 700; color: #1d4ed8;">Result on screen: 23-0950</div>
                    </div>
                    <p style="margin: 0; font-size: 13px; color: #64748b;">
                        Just type the numbers on the keypad. The dash (-) is added automatically!
                    </p>
                </div>
            `,
            icon: 'info',
            confirmButtonText: 'Understood',
            confirmButtonColor: '#1565C0',
            customClass: {
                popup: 'rvm-swal-popup',
                confirmButton: 'rvm-swal-confirm-btn'
            }
        });
    }
}

function showTypoTip() {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Clear & Re-enter',
            html: `
                <div style="text-align: left; padding: 6px; font-size: 15px; color: #1e293b;">
                    <p>Made a mistake while typing?</p>
                    <div style="background: #fef2f2; border-left: 4px solid #ef4444; padding: 12px 14px; border-radius: 8px; margin-bottom: 12px;">
                        Touch the red <strong>[ C ]</strong> button on the bottom left of the keypad to reset your ID display and type again.
                    </div>
                </div>
            `,
            icon: 'question',
            confirmButtonText: 'Got It',
            confirmButtonColor: '#1565C0',
            customClass: {
                popup: 'rvm-swal-popup',
                confirmButton: 'rvm-swal-confirm-btn'
            }
        });
    }
}

function showNeedHelpInfo() {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Account Help',
            html: `
                <div style="text-align: left; padding: 6px; font-size: 15px; color: #1e293b;">
                    <p style="margin-bottom: 10px;">If the kiosk says <strong>Student ID Not Found</strong>:</p>
                    <div style="background: #f8fafc; border: 1.5px solid #e2e8f0; padding: 12px 14px; border-radius: 12px; margin-bottom: 12px;">
                        <div>1. Double-check your 6-digit student number.</div>
                        <div style="margin-top: 6px;">2. Ensure you are an officially registered student in the system.</div>
                        <div style="margin-top: 6px;">3. Approach the <strong>CSSO Officers</strong> or Admin to register your student record.</div>
                    </div>
                </div>
            `,
            icon: 'info',
            confirmButtonText: 'Close',
            confirmButtonColor: '#1565C0',
            customClass: {
                popup: 'rvm-swal-popup',
                confirmButton: 'rvm-swal-confirm-btn'
            }
        });
    }
}

function showAutoLoginTip() {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Instant Auto-Login',
            text: 'You do not even have to press OK! As soon as you enter the 6th digit, the system automatically checks your student record and opens your dashboard.',
            icon: 'success',
            confirmButtonText: 'Awesome!',
            confirmButtonColor: '#10B981',
            customClass: {
                popup: 'rvm-swal-popup',
                confirmButton: 'rvm-swal-confirm-btn'
            }
        });
    }
}

function showDashboardFeatures() {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'What You Can Do',
            html: `
                <div style="text-align: left; padding: 4px; font-size: 14px; color: #1e293b;">
                    <p style="margin-bottom: 8px;">Once logged in to your Student Dashboard:</p>
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <div style="background: #eff6ff; padding: 10px 12px; border-radius: 8px;">🍼 <strong>Insert Bottles:</strong> Deposit empty plastic bottles into the RVM machine.</div>
                        <div style="background: #ecfdf5; padding: 10px 12px; border-radius: 8px;">⭐ <strong>Earn Points:</strong> Receive 5 points for every recycled bottle.</div>
                        <div style="background: #fef3c7; padding: 10px 12px; border-radius: 8px;">📜 <strong>Clear Fines:</strong> Offset unpaid departmental fines using your earned points.</div>
                    </div>
                </div>
            `,
            icon: 'info',
            confirmButtonText: 'Got It',
            confirmButtonColor: '#1565C0',
            customClass: {
                popup: 'rvm-swal-popup',
                confirmButton: 'rvm-swal-confirm-btn'
            }
        });
    }
}