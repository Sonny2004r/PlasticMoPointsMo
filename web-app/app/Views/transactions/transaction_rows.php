<?php if (!empty($transactions)): ?>
    <?php foreach ($transactions as $transaction): ?>
    <?php 
        $isFlagged = (!empty($transaction['has_invalid_items']) && (int)$transaction['has_invalid_items'] > 0) 
                     || (!empty($transaction['invalid_item_count']) && (int)$transaction['invalid_item_count'] > 0);
        $invalidCount = (int)($transaction['invalid_item_count'] ?? 0);
        if ($isFlagged && $invalidCount === 0) {
            $invalidCount = 1;
        }
    ?>
    <tr class="<?= $isFlagged ? 'tx-flagged-row' : '' ?>">
        <td>
            <div class="d-flex align-items-center justify-content-between">
                <strong><?= esc($transaction['student_id']) ?></strong>
                <?php if ($isFlagged): ?>
                    <span class="badge badge-danger text-uppercase px-2 py-1" style="font-size: 0.65rem; letter-spacing: 0.05em; border-radius: 4px;">
                        <i class="fas fa-shield-alt mr-1"></i>Security Flag
                    </span>
                <?php endif; ?>
            </div>
            <span class="text-muted">
                <?= esc($transaction['first_name']) ?>
                <?= esc($transaction['last_name']) ?>
            </span>
            <div class="text-muted mt-1" style="font-size: 0.73rem; font-family: SFMono-Regular, Menlo, Monaco, Consolas, monospace;" title="Transaction UID">
                <i class="fas fa-fingerprint mr-1 text-secondary"></i>UID: <?= esc($transaction['transaction_uuid']) ?>
            </div>
        </td>
        <td>
            <span class="badge badge-pill-neutral">
                <?= esc($transaction['bottle_count']) ?> Bottle(s)
            </span>
        </td>
        <td>
            <span class="badge badge-pill-success">
                <?= esc($transaction['points_earned']) ?> pts
            </span>
        </td>
        <td>
            <?php if ($isFlagged): ?>
                <span class="badge badge-danger px-2 py-1" style="border-radius: 6px; font-weight: 600; font-size: 0.85rem;" title="Student inserted invalid material in this transaction">
                    <i class="fas fa-exclamation-triangle mr-1"></i> Invalid Material
                    <span class="badge badge-light text-danger ml-1 font-weight-bold" style="font-size: 0.8rem;"><?= $invalidCount ?> Rejected</span>
                </span>
                <br>
                <small class="text-danger font-weight-bold" style="font-size: 0.72rem;">
                    <i class="fas fa-ban mr-1"></i>Material Rejected by Machine
                </small>
            <?php else: ?>
                <span class="badge badge-success px-2 py-1" style="border-radius: 6px; font-weight: 500; font-size: 0.85rem;">
                    <i class="fas fa-check-circle mr-1"></i> Clean (0 Invalid)
                </span>
            <?php endif; ?>
        </td>
        <td>
            <?php if ($transaction['sync_status'] == 'synced'): ?>
                <span class="badge badge-pill-success">Synced</span>
            <?php else: ?>
                <span class="badge badge-pill-warning">Completed</span>
            <?php endif; ?>
        </td>
        <td class="text-muted">
            <?= date('M d, Y h:i A', strtotime($transaction['created_at'])) ?>
        </td>
    </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="6" class="text-center py-4 text-muted">
            <i class="fas fa-inbox fa-2x mb-2 d-block text-gray-300"></i>
            No transactions found.
        </td>
    </tr>
<?php endif; ?>
