<!-- =========================================================
     MY FINES MODAL (Touchscreen Optimized)
     ========================================================= -->
<?php
    $finesList   = $studentFines ?? [];
    $unpaidFines = array_filter($finesList, fn($f) => ($f['status'] ?? '') === 'unpaid');
    $paidFines   = array_filter($finesList, fn($f) => ($f['status'] ?? '') === 'paid');
    $totalPenalty = array_sum(array_map(fn($f) => (int)($f['required_points'] ?? 0), $unpaidFines));
?>
<div class="rvm-modal-backdrop" id="finesModal" role="dialog" aria-modal="true" aria-labelledby="finesModalTitle">
    <div class="rvm-modal-dialog">

        <!-- Modal Header -->
        <div class="rvm-modal-header">
            <div class="rvm-modal-title-wrap">
                <div class="rvm-modal-icon-badge" style="background: #fff3e0; color: #e65100;">⚠️</div>
                <div>
                    <h3 class="rvm-modal-title" id="finesModalTitle">My Fines</h3>
                    <div class="rvm-modal-subtitle">Event absences & penalty points</div>
                </div>
            </div>
            <button type="button"
                    class="rvm-modal-close-btn"
                    onclick="closeRvmModal('finesModal')"
                    aria-label="Close modal">
                ✕
            </button>
        </div>

        <!-- Modal Body -->
        <div class="rvm-modal-body">

            <!-- Summary Card -->
            <?php if (count($unpaidFines) > 0): ?>
                <div class="rvm-fines-summary-warning">
                    <div class="rvm-balance-label">Total Outstanding Penalty</div>
                    <div class="rvm-balance-num"><?= number_format($totalPenalty) ?> <span style="font-size: 18px; font-weight: 600; opacity: 0.9;">pts</span></div>
                    <div style="margin-top: 6px; font-size: 13px; opacity: 0.85;">
                        <?= count($unpaidFines) ?> unpaid fine<?= count($unpaidFines) > 1 ? 's' : '' ?> remaining
                    </div>
                </div>
            <?php else: ?>
                <div class="rvm-fines-summary-success">
                    <div style="font-size: 36px; margin-bottom: 6px;">✅</div>
                    <div style="font-size: 18px; font-weight: 800;">All Clear!</div>
                    <div style="font-size: 13px; opacity: 0.85; margin-top: 4px;">You have no outstanding fines.</div>
                </div>
            <?php endif; ?>

            <!-- Fines Table -->
            <?php if (!empty($finesList)): ?>
                <table class="rvm-history-table">
                    <thead>
                        <tr>
                            <th>Fine / Event</th>
                            <th style="text-align: center;">Penalty</th>
                            <th style="text-align: right;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($finesList as $fine): ?>
                            <?php $isUnpaid = ($fine['status'] ?? '') === 'unpaid'; ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: #1e293b;">
                                        <?= esc($fine['fine_name'] ?? 'Unknown Fine') ?>
                                    </div>
                                    <div style="font-size: 12px; color: #94a3b8;">
                                        <?php if (!empty($fine['event_date'])): ?>
                                            <?= date('M d, Y', strtotime($fine['event_date'])) ?>
                                            <?php if (!empty($fine['event_type'])): ?>
                                                · <?= esc($fine['event_type']) ?>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($fine['remarks'])): ?>
                                        <div style="font-size: 11px; color: #64748b; margin-top: 3px; font-style: italic;">
                                            <?= esc($fine['remarks']) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: center;">
                                    <span class="rvm-pts-badge <?= $isUnpaid ? 'rvm-pts-redeemed' : 'rvm-pts-earned' ?>">
                                        <?= number_format((int)($fine['required_points'] ?? 0)) ?> pts
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <span class="rvm-pts-badge <?= $isUnpaid ? 'rvm-fine-status-unpaid' : 'rvm-fine-status-paid' ?>">
                                        <?= $isUnpaid ? 'Unpaid' : 'Paid' ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="rvm-empty-state">
                    <div class="rvm-empty-state-icon">🎉</div>
                    <div class="rvm-empty-state-title">No fines recorded</div>
                    <div style="font-size: 13px;">Keep attending events to stay fine-free!</div>
                </div>
            <?php endif; ?>

        </div>

        <!-- Modal Footer -->
        <div class="rvm-modal-footer">
            <button type="button"
                    class="rvm-btn-secondary"
                    onclick="closeRvmModal('finesModal')">
                Close
            </button>
        </div>

    </div>
</div>
