<style>
    /* ============================================
       MATCHES FINES PAGE HEADER EXACTLY
       ============================================ */
    .fine-card-header {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        padding: 1rem 1.25rem !important;
        flex-wrap: nowrap !important;
    }
    .fine-card-header .card-title {
        margin: 0 !important;
        font-size: 1.05rem;
        font-weight: 700;
    }
    .fine-card-header-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-left: auto !important;
    }

    /* Row hover highlight */
    #transactionTable tr {
        transition: background-color 0.2s, box-shadow 0.2s;
    }
    #transactionTable tr:hover {
        background-color: #f0f7ff !important;
        box-shadow: inset 4px 0 0 #3b82f6;
        cursor: pointer;
    }
    #transactionTable tr.tx-flagged-row {
        background-color: #fff8f8 !important;
        border-left: 3px solid #ef4444;
    }
    #transactionTable tr.tx-flagged-row:hover {
        background-color: #fee2e2 !important;
        box-shadow: inset 4px 0 0 #dc2626;
    }
</style>

<?= view('layouts/header', [
    'title' => 'Transactions',
    'css'   => 'transactions.css'
]) ?>

<?= view('layouts/navbar') ?>
<?= view('layouts/sidebar') ?>

<div class="content-wrapper tx-page">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="h4 mb-0">Transaction Management</h1>
            <p class="text-muted small mb-0">
                Record and monitor all recyclable bottle transactions.
            </p>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <!-- Statistics -->
            <div class="row">
                <div class="col-xl col-lg-4 col-6 mb-3">
                    <div class="tx-stat-card">
                        <div class="tx-stat-icon primary">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                        <div>
                            <div class="tx-stat-value"><?= count($transactions) ?></div>
                            <div class="tx-stat-label">Total Transactions</div>
                        </div>
                    </div>
                </div>

                <div class="col-xl col-lg-4 col-6 mb-3">
                    <div class="tx-stat-card">
                        <div class="tx-stat-icon success">
                            <i class="fas fa-recycle"></i>
                        </div>
                        <div>
                            <div class="tx-stat-value">
                                <?= array_sum(array_column($transactions, 'bottle_count')) ?>
                            </div>
                            <div class="tx-stat-label">Total Bottles</div>
                        </div>
                    </div>
                </div>

                <div class="col-xl col-lg-4 col-6 mb-3">
                    <div class="tx-stat-card">
                        <div class="tx-stat-icon info">
                            <i class="fas fa-star"></i>
                        </div>
                        <div>
                            <div class="tx-stat-value">
                                <?= array_sum(array_column($transactions, 'points_earned')) ?>
                            </div>
                            <div class="tx-stat-label">Total Points Awarded</div>
                        </div>
                    </div>
                </div>

                <div class="col-xl col-lg-6 col-6 mb-3">
                    <div class="tx-stat-card">
                        <div class="tx-stat-icon warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <div class="tx-stat-value">
                                <?= count(array_filter($transactions, function ($t) {
                                    return $t['sync_status'] == 'Completed';
                                })) ?>
                            </div>
                            <div class="tx-stat-label">Completed Sync</div>
                        </div>
                    </div>
                </div>

                <div class="col-xl col-lg-6 col-12 mb-3">
                    <div class="tx-stat-card">
                        <div class="tx-stat-icon danger">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div>
                            <div class="tx-stat-value text-danger">
                                <?= count(array_filter($transactions, function ($t) {
                                    return (!empty($t['has_invalid_items']) && (int)$t['has_invalid_items'] > 0)
                                        || (!empty($t['invalid_item_count']) && (int)$t['invalid_item_count'] > 0);
                                })) ?>
                            </div>
                            <div class="tx-stat-label">Security Alerts (Invalid)</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transaction List Card -->
            <div class="card">
                <div class="card-header fine-card-header">
                    <h3 class="card-title mb-0">Transaction List</h3>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Transaction & Student</th>
                                    <th>Bottles</th>
                                    <th>Points</th>
                                    <th>Security Check</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Capture Images</th>
                                </tr>
                            </thead>
                            <tbody id="transactionTable">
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
                                            <?php if (!empty($transaction['created_at'])): ?>
                                                <?= date('M d, Y h:i A', strtotime($transaction['created_at'])) ?>
                                            <?php else: ?>
                                                <span class="text-danger small">No date set</span>
                                            <?php endif; ?>
                                        </td>

                                        <td>
    <?php if (!empty($transaction['bin_images'])): ?>

        <?php foreach ($transaction['bin_images'] as $image): ?>

            <button
    type="button"
    class="btn btn-outline-primary btn-sm mb-1"
    data-toggle="modal"
    data-target="#binImageModal"
    data-image-url="<?= site_url('dashboard/bin-image/' . $image['image_id']) ?>"
    data-session="<?= esc($image['session_id']) ?>"
    data-image-id="<?= esc($image['image_id']) ?>"
    data-date="<?= esc($image['captured_at']) ?>"
    data-status="<?= esc($image['review_status']) ?>"
>
    <i class="fas fa-eye mr-1"></i>
    View Image
</button>

        <?php endforeach; ?>

        <?php if (count($transaction['bin_images']) > 1): ?>
            <span class="badge badge-info">
                <?= count($transaction['bin_images']) ?> images
            </span>
        <?php endif; ?>

    <?php else: ?>

        <span class="text-muted small">
            <i class="fas fa-image mr-1"></i>
            No Image
        </span>

    <?php endif; ?>
</td>

                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                       <td colspan="7" class="text-center py-4 text-muted">
                                            <i class="fas fa-inbox fa-2x mb-2 d-block text-gray-300"></i>
                                            No transactions found.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>



<!-- Bin Image Preview Modal -->
<div class="modal fade" id="binImageModal" tabindex="-1" role="dialog"
     aria-labelledby="binImageModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="binImageModalLabel">
                    <i class="fas fa-camera mr-2"></i>
                    Captured Bin Image
                </h5>

                <button type="button" class="close" data-dismiss="modal"
                        aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <div class="text-center mb-3">
                    <img
                        id="modalBinImage"
                        src=""
                        alt="Captured collection bin"
                        class="img-fluid rounded shadow-sm"
                        style="max-height: 65vh; object-fit: contain;"
                    >
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-3 mb-2">
                        <strong>Image ID</strong>
                        <div id="modalImageID">-</div>
                    </div>

                    <div class="col-md-3 mb-2">
                        <strong>Session ID</strong>
                        <div id="modalSessionID">-</div>
                    </div>

                    <div class="col-md-3 mb-2">
                        <strong>Captured</strong>
                        <div id="modalCaptureDate">-</div>
                    </div>

                    <div class="col-md-3 mb-2">
                        <strong>Review Status</strong>
                        <div id="modalReviewStatus">-</div>
                    </div>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                        data-dismiss="modal">
                    Close
                </button>
            </div>

        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    $('#binImageModal').on('show.bs.modal', function (event) {

        const button = $(event.relatedTarget);

        const imageURL = button.data('image-url');

        $('#modalBinImage').attr('src', imageURL);

        $('#modalImageID').text(button.data('image-id'));
        $('#modalSessionID').text(button.data('session'));
        $('#modalCaptureDate').text(button.data('date'));
        $('#modalReviewStatus').text(button.data('status'));
    });

    $('#binImageModal').on('hidden.bs.modal', function () {
        $('#modalBinImage').attr('src', '');
    });

});
</script>


<?= view('layouts/footer') ?>