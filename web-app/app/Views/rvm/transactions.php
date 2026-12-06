<!-- =========================================================
     TRANSACTIONS MODAL (Touchscreen Optimized)
     ========================================================= -->
<div class="rvm-modal-backdrop" id="transactionsModal" role="dialog" aria-modal="true" aria-labelledby="txModalTitle">
    <div class="rvm-modal-dialog">

        <!-- Modal Header -->
        <div class="rvm-modal-header">
            <div class="rvm-modal-title-wrap">
                <div class="rvm-modal-icon-badge">📋</div>
                <div>
                    <h3 class="rvm-modal-title" id="txModalTitle">Transaction History</h3>
                    <div class="rvm-modal-subtitle">Your recent recycling and points activity</div>
                </div>
            </div>
            <button type="button" 
                    class="rvm-modal-close-btn" 
                    onclick="closeRvmModal('transactionsModal')" 
                    aria-label="Close modal">
                ✕
            </button>
        </div>

        <!-- Modal Body -->
        <div class="rvm-modal-body">
            <?php if (!empty($transactions)): ?>
                <table class="rvm-history-table">
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th style="text-align: center;">Bottles</th>
                            <th style="text-align: right;">Points</th>
                        </tr>
                    </thead>
                    <tbody id="transactionsTableBody">
                        <?php foreach ($transactions as $t): ?>
                            <?php 
                                $points = (int)($t['points_earned'] ?? 0);
                                $isRedeem = $points < 0 || ($t['bottle_count'] == 0 && $points <= 0);
                            ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: #1e293b;">
                                        <?= date('M d, Y', strtotime($t['created_at'])) ?>
                                    </div>
                                    <div style="font-size: 12px; color: #94a3b8;">
                                        <?= date('h:i A', strtotime($t['created_at'])) ?>
                                    </div>
                                </td>
                                <td style="text-align: center; font-weight: 700;">
                                    <?php if ((int)$t['bottle_count'] > 0): ?>
                                         <?= esc($t['bottle_count']) ?>
                                    <?php else: ?>
                                        <span style="color: #94a3b8;">—</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: right;">
                                    <?php if ($points >= 0): ?>
                                        <span class="rvm-pts-badge rvm-pts-earned">+<?= $points ?> pts</span>
                                    <?php else: ?>
                                        <span class="rvm-pts-badge rvm-pts-redeemed"><?= $points ?> pts</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="rvm-empty-state">
                    <div class="rvm-empty-state-icon">♻️</div>
                    <div class="rvm-empty-state-title">No transactions yet</div>
                    <div style="font-size: 13px;">Start recycling bottles to earn your first points!</div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Modal Footer -->
        <div class="rvm-modal-footer">
            <button type="button" 
                    class="rvm-btn-secondary" 
                    onclick="closeRvmModal('transactionsModal')">
                Close
            </button>
        </div>

    </div>
</div>