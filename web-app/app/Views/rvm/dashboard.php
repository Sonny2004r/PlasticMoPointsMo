<?= view('rvm/layouts/header', [
    'title' => 'Student Dashboard'
]) ?>

<?php
$student = $student ?? session('rvm_student');
?>

<div class="dashboard-screen fade-in">

    <div class="dashboard-card kiosk-enter-anim">

        <!-- ====================== -->
        <!-- Header -->
        <!-- ====================== -->

        <img src="<?= base_url('assets/rvm/csso.png') ?>" class="logo-small">

        <h2>Welcome!</h2>
        <p class="dashboard-subtitle">Plastic Mo, Points Mo</p>

        <!-- ====================== -->
        <!-- Student Card -->
        <!-- ====================== -->

        <div class="student-card-dash">

            <div class="student-avatar">

                <?php if(!empty($student['student_photo'])): ?>

                    <img src="<?= base_url('uploads/students/'.$student['student_photo']) ?>">

                <?php else: ?>

                    👤

                <?php endif; ?>

            </div>

            <div class="student-info">

                <h3>
                    <?= esc($student['first_name']) ?>
                    <?= esc($student['last_name']) ?>
                </h3>

                <p>

                    <?= esc($student['course']) ?>

                    •

                    Year <?= esc($student['year_level']) ?>

                    •

                    <?= esc($student['section']) ?>

                </p>

                <p>

                    Student ID :
                    <?= esc($student['student_id']) ?>

                </p>

            </div>

        </div>

        <!-- ====================== -->
        <!-- Points -->
        <!-- ====================== -->

        <div class="points-card">

            <div class="points-title">Current Points</div>
            <div class="points-value" id="dashboardPointsValue"><?= number_format($student['points_balance'] ?? 0) ?></div>

        </div>

        <!-- ====================== -->
        <!-- Buttons -->
        <!-- ====================== -->

        <div class="dashboard-buttons">

            <a href="<?= site_url('rvm/insert-plastic') ?>" class="menu-btn" style="text-decoration: none; display: block;">
                <div class="btn-title">
                    Insert Plastic Bottle
                </div>
                <div class="btn-desc">
                    Start recycling plastics
                </div>
            </a>

            <button type="button" class="menu-btn" onclick="openRvmModal('transactionsModal')">
                <div class="btn-title">
                    Transactions
                </div>
                <div class="btn-desc">
                    View your recycling history
                </div>
            </button>

                        <button type="button" class="menu-btn" onclick="openRvmModal('finesModal')">
                <div class="btn-title">
                    My Fines
                    <?php
                        $unpaidCount = 0;
                        if (!empty($studentFines)) {
                            foreach ($studentFines as $f) {
                                if (($f['status'] ?? '') === 'unpaid') $unpaidCount++;
                            }
                        }
                    ?>
                    <?php if ($unpaidCount > 0): ?>
                        <span class="rvm-btn-badge"><?= $unpaidCount ?></span>
                    <?php endif; ?>
                </div>
                <div class="btn-desc">
                    View your fines &amp; penalties
                </div>
            </button>
            
            <button type="button" class="menu-btn" onclick="openRvmModal('redemptionModal')">
                <div class="btn-title">
                    Redemption
                    <?php if (!empty($pendingRedemption)): ?>
                        <span class="rvm-btn-badge" style="background: #f59e0b; color: #fff;">Pending</span>
                    <?php endif; ?>
                </div>
                <div class="btn-desc">
                    <?= !empty($pendingRedemption) ? 'Request under review' : 'Redeem your earned points' ?>
                </div>
            </button>



            <button type="button" class="logout-btn" onclick="confirmLogout()" aria-label="End session and log out">
                <span class="logout-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                </span>
                <span>Log Out Session</span>
            </button>

        </div>

    </div>

</div>

<!-- =========================================================
     MODALS
     ========================================================= -->
<?= view('rvm/transactions', ['transactions' => $transactions ?? []]) ?>
<?= view('rvm/redemption', [
    'student'           => $student,
    'studentFines'      => $studentFines ?? [],
    'pendingRedemption' => $pendingRedemption ?? null
]) ?>
<?= view('rvm/fines', ['studentFines' => $studentFines ?? []]) ?>

<script>
function openRvmModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeRvmModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

// Close when clicking outside dialog
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('rvm-modal-backdrop')) {
        e.target.classList.remove('active');
        document.body.style.overflow = '';
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const activeModal = document.querySelector('.rvm-modal-backdrop.active');
        if (activeModal) {
            activeModal.classList.remove('active');
            document.body.style.overflow = '';
        }
    }
});

// Auto-open modal if URL query param exists (?modal=transactions or ?modal=redemption)
const urlParams = new URLSearchParams(window.location.search);
if (urlParams.get('modal') === 'transactions') {
    openRvmModal('transactionsModal');
} else if (urlParams.get('modal') === 'redemption') {
    openRvmModal('redemptionModal');
}

// =========================================================
// NOTIFICATIONS FOR APPROVED OR REJECTED REDEMPTIONS
// =========================================================
document.addEventListener('DOMContentLoaded', function() {
    <?php if (!empty($redemptionNotifications)): ?>
        <?php foreach ($redemptionNotifications as $notif): ?>
            <?php if ($notif['status'] === 'approved'): ?>
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: '🎉 Redemption Request Approved!',
                        html: `<div style="text-align: left; padding: 4px; font-size: 14px; color: #1e293b;">
                            <p style="margin-bottom: 12px;">Good news! Your points redemption request has been <strong>approved</strong> by the admin.</p>
                            <div style="background: #ecfdf5; border-left: 4px solid #10b981; padding: 12px 14px; border-radius: 8px; margin-bottom: 12px;">
                                <div>• Points Deducted: <strong><?= number_format($notif['points_used']) ?> pts</strong></div>
                                <div>• Fine Clearance: <strong>₱<?= number_format($notif['points_used']) ?></strong></div>
                                <?php if (!empty($notif['fine_name'])): ?>
                                    <div>• Fine: <strong><?= esc($notif['fine_name']) ?></strong></div>
                                <?php endif; ?>
                            </div>
                            <p style="margin: 0; font-size: 12px; color: #059669; font-weight: 600;">
                                Your points balance and student fines have been updated!
                            </p>
                        </div>`,
                        confirmButtonColor: '#10B981',
                        confirmButtonText: 'Great, thanks!'
                    });
                }
            <?php elseif ($notif['status'] === 'rejected'): ?>
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: '❌ Redemption Request Rejected',
                        html: `<div style="text-align: left; padding: 4px; font-size: 14px; color: #1e293b;">
                            <p style="margin-bottom: 12px;">Your points redemption request for <strong><?= number_format($notif['points_used']) ?> points</strong> was <strong>rejected</strong> by the admin.</p>
                            <?php if (!empty($notif['remarks'])): ?>
                                <div style="background: #fef2f2; border-left: 4px solid #ef4444; padding: 12px 14px; border-radius: 8px; margin-bottom: 12px; color: #991b1b;">
                                    <strong>Admin Remarks:</strong><br><?= esc($notif['remarks']) ?>
                                </div>
                            <?php endif; ?>
                            <p style="margin: 0; font-size: 12px; color: #64748b;">
                                No points were deducted from your account. Please approach the administrator if you have questions.
                            </p>
                        </div>`,
                        confirmButtonColor: '#1565C0',
                        confirmButtonText: 'Understood'
                    });
                }
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
});

function confirmLogout() {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Log out?',
            text: 'Are you sure you want to end your recycling session?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#DC2626',
            cancelButtonColor: '#64748B',
            confirmButtonText: 'Yes, Log Out',
            cancelButtonText: 'Stay Logged In',
            customClass: {
                popup: 'rvm-swal-popup',
                confirmButton: 'rvm-swal-confirm-btn',
                cancelButton: 'rvm-swal-cancel-btn'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const card = document.querySelector('.dashboard-card');
                if (card) {
                    card.classList.add('kiosk-exit-anim');
                } else {
                    document.body.classList.add('fade-out');
                }
                setTimeout(() => {
                    window.location.href = "<?= site_url('rvm/logout') ?>";
                }, 220);
            }
        });
    } else {
        if (confirm('Are you sure you want to end your session?')) {
            document.body.classList.add('fade-out');
            setTimeout(() => {
                window.location.href = "<?= site_url('rvm/logout') ?>";
            }, 220);
        }
    }
}
</script>

<?= view('rvm/layouts/footer') ?>