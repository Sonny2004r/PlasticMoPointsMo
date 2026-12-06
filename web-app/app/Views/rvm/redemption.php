<!-- =========================================================
     REDEMPTION MODAL (Touchscreen Optimized)
     ========================================================= -->
<?php
    // Count unpaid fines for this student
    $finesList   = $studentFines ?? [];
    $unpaidFines = array_filter($finesList, fn($f) => ($f['status'] ?? '') === 'unpaid');
    $unpaidCount = count($unpaidFines);
    $totalPenalty = array_sum(array_map(fn($f) => (int)($f['required_points'] ?? 0), $unpaidFines));
    $hasPending  = !empty($pendingRedemption);
?>

<style>
.swal2-container {
    z-index: 100000 !important;
}
</style>

<div class="rvm-modal-backdrop" id="redemptionModal" role="dialog" aria-modal="true" aria-labelledby="rdModalTitle">
    <div class="rvm-modal-dialog">

        <!-- Modal Header -->
        <div class="rvm-modal-header">
            <div class="rvm-modal-title-wrap">
                <div class="rvm-modal-icon-badge">🎁</div>
                <div>
                    <h3 class="rvm-modal-title" id="rdModalTitle">Redeem Points</h3>
                    <div class="rvm-modal-subtitle">Request points for fine deduction</div>
                </div>
            </div>
            <button type="button" 
                    class="rvm-modal-close-btn" 
                    onclick="closeRvmModal('redemptionModal')" 
                    aria-label="Close modal">
                ✕
            </button>
        </div>

        <!-- Modal Body -->
        <div class="rvm-modal-body">

            <!-- Points Display Card -->
            <div class="rvm-balance-card">
                <div class="rvm-balance-label">Available Points Balance</div>
                <div class="rvm-balance-num" id="modalPointsBalance">
                    <?= number_format($student['points_balance'] ?? 0) ?>
                    <span style="font-size: 18px; font-weight: 600; opacity: 0.9;">pts</span>
                </div>
            </div>

            <!-- Pending Request Notice -->
            <?php if ($hasPending): ?>
                <div style="background: linear-gradient(135deg, #fffbeb, #fef3c7); border-radius: 12px; padding: 14px 18px; margin-bottom: 18px; border-left: 4px solid #f59e0b;">
                    <div style="font-size: 13px; font-weight: 700; color: #b45309; margin-bottom: 4px;">
                        ⏳ Request Pending Approval
                    </div>
                    <div style="font-size: 12px; color: #78350f;">
                        You already have a pending redemption request of <strong><?= number_format($pendingRedemption['points_used']) ?> points</strong> (₱<?= number_format($pendingRedemption['points_used']) ?>) awaiting admin review.
                    </div>
                    <div style="font-size: 11px; color: #92400e; margin-top: 4px;">
                        Please wait for the administrator to approve or reject your current request before submitting another.
                    </div>
                </div>
            <?php elseif ($unpaidCount > 0): ?>
                <div style="background: linear-gradient(135deg, #fff3e0, #ffe0b2); border-radius: 12px; padding: 14px 18px; margin-bottom: 18px; border-left: 4px solid #e65100;">
                    <div style="font-size: 13px; font-weight: 700; color: #e65100; margin-bottom: 4px;">
                        ⚠️ You have <?= $unpaidCount ?> unpaid fine<?= $unpaidCount > 1 ? 's' : '' ?>
                    </div>
                    <div style="font-size: 12px; color: #bf360c;">
                        Total penalty: <strong><?= number_format($totalPenalty) ?> pts</strong> (₱<?= number_format($totalPenalty) ?>)
                    </div>
                    <div style="font-size: 11px; color: #8d6e63; margin-top: 4px;">
                        50 pts = ₱50 per missed login. Select the amount matching your fines.
                    </div>
                </div>
            <?php else: ?>
                <div style="background: linear-gradient(135deg, #e8f5e9, #c8e6c9); border-radius: 12px; padding: 14px 18px; margin-bottom: 18px; border-left: 4px solid #2e7d32;">
                    <div style="font-size: 13px; font-weight: 700; color: #2e7d32;">
                        ✅ You have no outstanding fines!
                    </div>
                    <div style="font-size: 12px; color: #388e3c; margin-top: 4px;">
                        Point redemption is available when you have fines to deduct.
                    </div>
                </div>
            <?php endif; ?>

            <!-- Redemption Form -->
            <form id="redemptionModalForm" autocomplete="off">
                <div class="rvm-input-group">
                    <label class="rvm-input-label" for="redeemPointsInput">Points to Redeem (multiples of 50):</label>
                    <input type="number" 
                           id="redeemPointsInput" 
                           name="points" 
                           class="rvm-modal-input" 
                           placeholder="50" 
                           required 
                           min="50" 
                           step="50"
                           max="<?= (int)($student['points_balance'] ?? 0) ?>"
                           inputmode="numeric"
                           <?= ($unpaidCount <= 0 || $hasPending) ? 'disabled' : '' ?>
                    >
                    <div style="font-size: 11px; color: #94a3b8; margin-top: 6px;">
                        Equivalent: ₱<span id="pesoEquivalent">0</span> fine deduction
                    </div>
                </div>

                <!-- Quick Selection Chips for Touchscreens (multiples of 50 only) -->
                <div class="rvm-quick-chips">
                    <button type="button" class="rvm-chip-btn" onclick="setRedeemAmount(50)" <?= ($unpaidCount <= 0 || $hasPending) ? 'disabled' : '' ?>>50 pts<br><small>₱50</small></button>
                    <button type="button" class="rvm-chip-btn" onclick="setRedeemAmount(100)" <?= ($unpaidCount <= 0 || $hasPending) ? 'disabled' : '' ?>>100 pts<br><small>₱100</small></button>
                    <button type="button" class="rvm-chip-btn" onclick="setRedeemAmount(150)" <?= ($unpaidCount <= 0 || $hasPending) ? 'disabled' : '' ?>>150 pts<br><small>₱150</small></button>
                    <button type="button" class="rvm-chip-btn" onclick="setRedeemAmount(200)" <?= ($unpaidCount <= 0 || $hasPending) ? 'disabled' : '' ?>>200 pts<br><small>₱200</small></button>
                </div>

                <div style="background: #e3f2fd; border-radius: 10px; padding: 12px 16px; margin-bottom: 16px; font-size: 12px; color: #1565C0;">
                    <strong>ℹ️ Note:</strong> Points and fines will <strong>not</strong> be automatically deducted. Your request will be sent to the admin dashboard, and points & fines will be deducted once approved.
                </div>

                <button type="submit" id="redeemModalSubmitBtn" class="rvm-btn-submit" <?= ($unpaidCount <= 0 || $hasPending) ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : '' ?>>
                    <?= $hasPending ? '⏳ Request Pending Review' : '📩 Request Redemption' ?>
                </button>
            </form>

        </div>

        <!-- Modal Footer -->
        <div class="rvm-modal-footer">
            <button type="button" 
                    class="rvm-btn-secondary" 
                    onclick="closeRvmModal('redemptionModal')">
                Cancel
            </button>
        </div>

    </div>
</div>

<script>
let currentStudentPoints = <?= (int)($student['points_balance'] ?? 0) ?>;
let hasUnpaidFines = <?= $unpaidCount > 0 ? 'true' : 'false' ?>;
let isPendingRequest = <?= $hasPending ? 'true' : 'false' ?>;

function setRedeemAmount(amount) {
    if (!hasUnpaidFines || isPendingRequest) return;
    const input = document.getElementById('redeemPointsInput');
    if (amount > currentStudentPoints) {
        // Round down to nearest 50
        let maxAllowed = Math.floor(currentStudentPoints / 50) * 50;
        input.value = maxAllowed > 0 ? maxAllowed : '';
    } else {
        input.value = amount;
    }
    updatePesoEquivalent();
    input.focus();
}

function updatePesoEquivalent() {
    const input = document.getElementById('redeemPointsInput');
    const pesoSpan = document.getElementById('pesoEquivalent');
    const val = parseInt(input.value, 10);
    pesoSpan.textContent = (!isNaN(val) && val > 0) ? Number(val).toLocaleString() : '0';
}

// Listen for manual input changes
document.getElementById('redeemPointsInput').addEventListener('input', updatePesoEquivalent);

document.getElementById('redemptionModalForm').addEventListener('submit', function(e) {
    e.preventDefault();

    if (isPendingRequest) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: 'Request Pending',
                text: 'You already have a pending redemption request awaiting admin approval.',
                confirmButtonColor: '#1565C0'
            });
        }
        return;
    }

    if (!hasUnpaidFines) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'info',
                title: 'No Fines to Clear',
                text: 'You don\'t have any outstanding fines to redeem points for.',
                confirmButtonColor: '#1565C0'
            });
        }
        return;
    }

    const btn = document.getElementById('redeemModalSubmitBtn');
    const input = document.getElementById('redeemPointsInput');
    const amount = parseInt(input.value, 10);

    if (isNaN(amount) || amount < 50) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Amount',
                text: 'Minimum redemption is 50 points (₱50 per missed login).',
                confirmButtonColor: '#1565C0'
            });
        } else {
            alert('Minimum redemption is 50 points.');
        }
        return;
    }

    if (amount % 50 !== 0) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Amount',
                text: 'Points must be in multiples of 50 (50 pts = ₱50 per missed login).',
                confirmButtonColor: '#1565C0'
            });
        } else {
            alert('Points must be in multiples of 50.');
        }
        return;
    }

    if (amount > currentStudentPoints) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Insufficient Points',
                text: 'You cannot redeem more points than your available balance.',
                confirmButtonColor: '#1565C0'
            });
        } else {
            alert('Insufficient points balance.');
        }
        return;
    }

    // Smooth UI: Close the redemption modal first so the confirmation popup is front and center!
    closeRvmModal('redemptionModal');

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: 'question',
            title: 'Confirm Redemption Request?',
            html: `You are requesting to redeem <strong>${amount} points</strong> (₱${Number(amount).toLocaleString()}) for fine clearance.<br><br>This will notify the admin so they can approve your fine deduction.`,
            showCancelButton: true,
            confirmButtonColor: '#1565C0',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Yes, Submit Request',
            cancelButtonText: 'Cancel',
            allowOutsideClick: false
        }).then((result) => {
            if (result.isConfirmed) {
                submitRedemptionRequest(amount, btn, input);
            } else {
                // If canceled, smoothly reopen the redemption modal
                openRvmModal('redemptionModal');
            }
        });
    } else {
        if (confirm(`Submit redemption request for ${amount} points?`)) {
            submitRedemptionRequest(amount, btn, input);
        } else {
            openRvmModal('redemptionModal');
        }
    }
});

function submitRedemptionRequest(amount, btn, input) {
    btn.disabled = true;
    btn.innerText = 'Submitting...';

    const formData = new FormData();
    formData.append('points', amount);

    fetch('<?= site_url('rvm/processRedemption') ?>', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            input.value = '';
            updatePesoEquivalent();

            // Mark as pending locally
            isPendingRequest = true;

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'Request Submitted!',
                    html: `Your redemption request for <strong>${amount} points</strong> (₱${Number(amount).toLocaleString()}) has been sent to the admin dashboard.<br><br><small style="color: #64748b;">The admin will review and deduct your points & fines upon approval.</small>`,
                    confirmButtonColor: '#1565C0',
                    confirmButtonText: 'OK'
                }).then(() => {
                    // Refresh dashboard so state and buttons reflect the pending status
                    window.location.href = "<?= site_url('rvm/dashboard') ?>";
                });
            } else {
                alert(`Redemption request for ${amount} points submitted! Waiting for admin approval.`);
                window.location.href = "<?= site_url('rvm/dashboard') ?>";
            }
        } else {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Request Failed',
                    text: data.message || 'Unable to submit redemption request.',
                    confirmButtonColor: '#1565C0'
                }).then(() => {
                    openRvmModal('redemptionModal');
                });
            } else {
                alert(data.message || 'Unable to submit redemption request.');
                openRvmModal('redemptionModal');
            }
        }
    })
    .catch(err => {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'A connection error occurred. Please try again.',
                confirmButtonColor: '#1565C0'
            }).then(() => {
                openRvmModal('redemptionModal');
            });
        } else {
            alert('A connection error occurred.');
            openRvmModal('redemptionModal');
        }
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerText = '📩 Request Redemption';
    });
}
</script>