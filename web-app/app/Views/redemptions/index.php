<?= view('layouts/header', [
    'title' => 'Redemptions',
    'css'   => 'redemptions.css'
]) ?>

<?= view('layouts/navbar') ?>
<?= view('layouts/sidebar') ?>

<style>
    /* ============================================
       FIX ACTION BUTTON ALIGNMENT IN TABLE
       ============================================ */
    .rd-action-cell {
        white-space: nowrap;
        text-align: right;
    }
    .rd-action-cell .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 95px;
        margin: 2px 0;
        font-weight: 600;
    }
    .rd-action-cell .btn i { font-size: 0.85rem; }

    .rd-action-status {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
        font-weight: 700;
    }
    .rd-action-flex {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 6px;
    }
    @media (min-width: 992px) {
        .rd-action-flex {
            flex-direction: row;
            justify-content: flex-end;
        }
    }

    /* ============================================
       SMOOTH REAL-TIME SEARCH
       ============================================ */
    .rd-search { position: relative; }
    .rd-search .form-control {
        border-radius: 12px 0 0 12px;
        transition: box-shadow 0.2s, border-color 0.2s;
    }
    .rd-search .form-control:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.12);
    }
    .rd-search .btn { border-radius: 0 12px 12px 0; }

    .rd-table-row { transition: background-color 0.2s, box-shadow 0.2s; cursor: pointer; }
    .rd-table-row.rd-hidden { display: none !important; }

    .rd-table-row:hover {
        background-color: #f0fdf4 !important;
        box-shadow: inset 4px 0 0 #10b981;
    }
    .rd-table-row.row-pending:hover {
        background-color: #fffbeb !important;
        box-shadow: inset 4px 0 0 #f59e0b;
    }
    .rd-table-row.row-rejected:hover {
        background-color: #fef2f2 !important;
        box-shadow: inset 4px 0 0 #dc2626;
    }

    #rdNoResultsRow td { background: #fafbfc; }

    /* ============================================
       HIGHLIGHT MATCHED SEARCH TEXT
       ============================================ */
    .rd-highlight {
        background: #fef3c7;
        color: #78350f;
        padding: 0 3px;
        border-radius: 3px;
        font-weight: 700;
    }

    /* ============================================
       STUDENT CELL
       ============================================ */
    .rd-student-cell .rd-student-name {
        font-weight: 700;
        color: #0f172a;
        font-size: 0.98rem;
        line-height: 1.25;
    }
    .rd-student-cell .rd-student-id {
        color: #64748b;
        font-weight: 700;
        font-size: 0.82rem;
    }
    .rd-student-cell .rd-student-remarks {
        color: #94a3b8;
        font-style: italic;
        font-size: 0.8rem;
    }

    /* ============================================
       COMPACT VIEW MODAL STYLES (ADAPTIVE COLORS)
       ============================================ */
    .view-avatar-sm {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg, #10b981, #059669);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        color: #fff;
        font-size: 1rem;
        overflow: hidden;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
        transition: background 0.25s, box-shadow 0.25s;
    }
    .view-avatar-sm.pending {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        box-shadow: 0 4px 10px rgba(245, 158, 11, 0.3);
    }
    .view-avatar-sm.rejected {
        background: linear-gradient(135deg, #dc2626, #991b1b);
        box-shadow: 0 4px 10px rgba(220, 38, 38, 0.3);
    }

    .view-section-title-sm {
        font-size: 0.7rem;
        font-weight: 800;
        color: #10b981;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin: 12px 0 6px 0;
        padding-bottom: 4px;
        border-bottom: 1px solid #ecfdf5;
        transition: color 0.25s, border-color 0.25s;
    }
    .view-section-title-sm:first-child { margin-top: 0; }
    .view-section-title-sm.pending {
        color: #d97706;
        border-bottom-color: #fef3c7;
    }
    .view-section-title-sm.rejected {
        color: #dc2626;
        border-bottom-color: #fee2e2;
    }

    .view-row-sm {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 6px 0;
        border-bottom: 1px dashed #f1f5f9;
    }
    .view-row-sm:last-child { border-bottom: none; }
    .view-label-sm {
        font-size: 0.78rem;
        font-weight: 600;
        color: #64748b;
        flex-shrink: 0;
    }
    .view-value-sm {
        font-size: 0.85rem;
        font-weight: 700;
        color: #0f172a;
        text-align: right;
        margin-left: 16px;
        word-break: break-word;
    }

    #viewRedemptionModal .modal-header {
        background: linear-gradient(135deg, #10b981, #059669) !important;
        transition: background 0.25s;
    }
    #viewRedemptionModal .modal-header.pending {
        background: linear-gradient(135deg, #f59e0b, #d97706) !important;
    }
    #viewRedemptionModal .modal-header.rejected {
        background: linear-gradient(135deg, #dc2626, #991b1b) !important;
    }

    #viewRedemptionModal .modal-content {
        animation: rdFadeSlideUp 0.25s ease;
    }
    @keyframes rdFadeSlideUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ============================================
       ENHANCED REPORT MODAL
       ============================================ */
    #rdReportModal .modal-content {
        border-radius: 18px;
        overflow: hidden;
        border: none;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
        animation: rdReportFadeSlide 0.3s ease;
    }
    @keyframes rdReportFadeSlide {
        from { opacity: 0; transform: translateY(15px) scale(0.98); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    .rd-report-modal-header {
        background: linear-gradient(135deg, #10b981, #059669);
        padding: 20px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }
    .rd-report-modal-header::before {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 160px;
        height: 160px;
        background: rgba(255,255,255,0.08);
        border-radius: 50%;
    }
    .rd-report-modal-header::after {
        content: '';
        position: absolute;
        bottom: -60px;
        right: 40px;
        width: 100px;
        height: 100px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }
    .rd-report-header-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: rgba(255,255,255,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        color: #fff;
        flex-shrink: 0;
        backdrop-filter: blur(4px);
    }
    .rd-report-header-text h5 {
        color: #fff;
        font-weight: 800;
        font-size: 1.05rem;
        margin: 0;
        line-height: 1.2;
    }
    .rd-report-header-text small {
        color: rgba(255,255,255,0.85);
        font-size: 0.78rem;
    }
    .rd-report-close-btn {
        background: rgba(255,255,255,0.15);
        border: none;
        width: 34px;
        height: 34px;
        border-radius: 10px;
        color: #fff;
        font-size: 1.3rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.2s;
        z-index: 2;
    }
    .rd-report-close-btn:hover {
        background: rgba(255,255,255,0.3);
        color: #fff;
    }

    .rd-report-filter-panel {
        background: #f8fafc;
        border-radius: 14px;
        padding: 20px 22px;
        border: 1px solid #f1f5f9;
        margin-bottom: 18px;
    }
    .rd-report-filter-label {
        font-size: 0.72rem;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
        display: block;
    }
    .rd-report-filter-select {
        border-radius: 10px !important;
        border: 1px solid #e2e8f0 !important;
        height: 42px !important;
        font-size: 0.88rem !important;
        font-weight: 600 !important;
        padding: 8px 12px !important;
        color: #1e293b !important;
        background-color: #fff !important;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .rd-report-filter-select:focus {
        border-color: #10b981 !important;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15) !important;
    }

    .rd-report-generate-btn {
        background: linear-gradient(135deg, #10b981, #059669);
        border: none;
        color: #fff;
        font-weight: 700;
        border-radius: 10px;
        padding: 10px 22px;
        font-size: 0.88rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: transform 0.15s, box-shadow 0.2s;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        height: 42px;
    }
    .rd-report-generate-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
        color: #fff;
    }

    .rd-report-pdf-btn {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        border: none;
        color: #fff;
        font-weight: 700;
        border-radius: 10px;
        padding: 10px 22px;
        font-size: 0.88rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        height: 42px;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25);
    }
    .rd-report-pdf-btn:hover {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(220, 38, 38, 0.35);
        color: #fff;
    }

    .rd-report-print-btn {
        background: #fff;
        border: 1.5px solid #10b981;
        color: #059669;
        font-weight: 700;
        border-radius: 10px;
        padding: 10px 22px;
        font-size: 0.88rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        height: 42px;
    }
    .rd-report-print-btn:hover {
        background: #ecfdf5;
        color: #047857;
        border-color: #059669;
    }

    .rd-report-output-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #f1f5f9;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }
    .rd-report-output-header {
        padding: 16px 20px;
        background: linear-gradient(135deg, #ecfdf5, #d1fae5);
        border-bottom: 1px solid #a7f3d0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }
    .rd-report-output-header h6 {
        margin: 0;
        font-weight: 800;
        color: #065f46;
        font-size: 0.95rem;
    }
    .rd-report-output-header small {
        color: #475569;
        font-size: 0.76rem;
    }
    .rd-report-count-badge {
        background: #fff;
        color: #065f46;
        font-weight: 800;
        font-size: 0.78rem;
        padding: 5px 14px;
        border-radius: 20px;
        border: 1px solid #a7f3d0;
    }

    .rd-report-empty-state {
        text-align: center;
        padding: 60px 20px;
    }
    .rd-report-empty-state i {
        font-size: 3rem;
        color: #cbd5e1;
        margin-bottom: 14px;
    }
    .rd-report-empty-state h6 {
        font-weight: 700;
        color: #475569;
        margin-bottom: 4px;
    }
    .rd-report-empty-state small {
        color: #94a3b8;
    }
</style>

<div class="content-wrapper rd-page">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="h4 mb-0">Redemption Requests</h1>
            <p class="text-muted small mb-0">
                Review and approve student point redemption requests.
            </p>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <!-- Statistics -->
            <div class="row">
                <div class="col-lg-3 col-6 mb-3">
                    <div class="rd-stat-card">
                        <div class="rd-stat-icon primary"><i class="fas fa-gift"></i></div>
                        <div>
                            <div class="rd-stat-value"><?= count($redemptions) ?></div>
                            <div class="rd-stat-label">Total Requests</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6 mb-3">
                    <div class="rd-stat-card">
                        <div class="rd-stat-icon warning"><i class="fas fa-hourglass-half"></i></div>
                        <div>
                            <div class="rd-stat-value">
                                <?= count(array_filter($redemptions, function ($r) { return $r['status'] == 'pending'; })) ?>
                            </div>
                            <div class="rd-stat-label">Pending Requests</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6 mb-3">
                    <div class="rd-stat-card">
                        <div class="rd-stat-icon success"><i class="fas fa-check-circle"></i></div>
                        <div>
                            <div class="rd-stat-value">
                                <?= count(array_filter($redemptions, function ($r) { return $r['status'] == 'approved'; })) ?>
                            </div>
                            <div class="rd-stat-label">Approved</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6 mb-3">
                    <div class="rd-stat-card">
                        <div class="rd-stat-icon" style="background: #fef2f2; color: #dc2626;"><i class="fas fa-times-circle"></i></div>
                        <div>
                            <div class="rd-stat-value">
                                <?= count(array_filter($redemptions, function ($r) { return $r['status'] == 'rejected'; })) ?>
                            </div>
                            <div class="rd-stat-label">Rejected</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6 mb-3">
                    <div class="rd-stat-card">
                        <div class="rd-stat-icon info"><i class="fas fa-star"></i></div>
                        <div>
                            <div class="rd-stat-value">
                                <?php
                                    $approvedPoints = array_sum(array_map(function ($r) {
                                        return $r['status'] == 'approved' ? $r['points_used'] : 0;
                                    }, $redemptions));
                                    echo number_format($approvedPoints);
                                ?>
                            </div>
                            <div class="rd-stat-label">Points Cleared</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Redemption List -->
            <div class="card">
                <div class="card-header rd-card-header">
                    <h3 class="card-title mb-0">Redemption List</h3>
                    <div class="rd-card-header-actions" style="gap:0.5rem;">
                        <button type="button" class="btn btn-success btn-sm" id="btnOpenRdReport">
                            <i class="fas fa-file-alt mr-1"></i> Report
                        </button>
                        <button type="button"
                                class="btn btn-primary btn-sm px-3 shadow-sm"
                                style="border-radius:8px;"
                                data-toggle="modal"
                                data-target="#newRedemptionModal">
                            <i class="fas fa-plus mr-1"></i> New Redemption
                        </button>
                    </div>
                </div>

                <div class="card-body">

                    <form class="input-group mb-3 rd-search" method="get" action="<?= base_url('redemptions') ?>" onsubmit="return false;">
                        <input
                            type="text"
                            id="rdSearchInput"
                            class="form-control"
                            name="search"
                            placeholder="Search Student or Fine..."
                            value="<?= esc($search ?? '') ?>"
                            autocomplete="off">
                        <div class="input-group-append">
                            <button class="btn" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="rdTable">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Fine Target</th>
                                    <th width="140">Points Used</th>
                                    <th width="120">Status</th>
                                    <th width="220" class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody id="rdTableBody">
                                <?php if (!empty($redemptions)): ?>
                                    <?php foreach ($redemptions as $redemption): ?>
                                        <?php
                                            $searchString = strtolower(esc(
                                                ($redemption['student_id'] ?? '') . ' ' .
                                                ($redemption['first_name'] ?? '') . ' ' .
                                                ($redemption['last_name'] ?? '') . ' ' .
                                                ($redemption['fine_name'] ?? '') . ' ' .
                                                ($redemption['status'] ?? '') . ' ' .
                                                ($redemption['remarks'] ?? '')
                                            ));

                                            $rowData = [
                                                'student_id'    => $redemption['student_id'] ?? '',
                                                'student_name'  => trim(($redemption['first_name'] ?? '') . ' ' . ($redemption['last_name'] ?? '')),
                                                'student_photo' => $redemption['student_photo'] ?? '',
                                                'fine_name'     => $redemption['fine_name'] ?? 'Missed Login Penalty',
                                                'event_date'    => !empty($redemption['event_date']) ? date('F d, Y', strtotime($redemption['event_date'])) : '',
                                                'event_type'    => $redemption['event_type'] ?? '',
                                                'points_used'   => $redemption['points_used'] ?? 0,
                                                'status'        => $redemption['status'] ?? 'pending',
                                                'remarks'       => $redemption['remarks'] ?? '',
                                                'redemption_id' => $redemption['redemption_id'] ?? '',
                                                'requested_at'  => !empty($redemption['created_at']) ? date('F d, Y h:i A', strtotime($redemption['created_at'])) : '',
                                                'approved_at'   => !empty($redemption['approved_at']) ? date('F d, Y h:i A', strtotime($redemption['approved_at'])) : '',
                                            ];

                                            $rowClass = '';
                                            if ($redemption['status'] === 'rejected') {
                                                $rowClass = 'row-rejected';
                                            } elseif ($redemption['status'] === 'pending') {
                                                $rowClass = 'row-pending';
                                            }
                                        ?>
                                        <tr class="rd-table-row <?= $rowClass ?>"
                                            data-search="<?= $searchString ?>"
                                            data-row='<?= htmlspecialchars(json_encode($rowData), ENT_QUOTES, "UTF-8") ?>'
                                            onclick="openRedemptionViewModal(this)">
                                            <td class="rd-student-cell">
                                                <div class="rd-student-name">
                                                    <?= esc($redemption['first_name']) ?>
                                                    <?= esc($redemption['last_name']) ?>
                                                </div>
                                                <div class="rd-student-id">
                                                    <?= esc($redemption['student_id']) ?>
                                                </div>
                                                <?php if (!empty($redemption['remarks'])): ?>
                                                    <div class="rd-student-remarks">
                                                        <?= esc($redemption['remarks']) ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>

                                            <td><?= esc($redemption['fine_name'] ?? 'Missed Login Fine') ?></td>

                                            <td>
                                                <span class="badge badge-pill-neutral">
                                                    <?= number_format($redemption['points_used']) ?> pts (₱<?= number_format($redemption['points_used']) ?>)
                                                </span>
                                            </td>

                                            <td>
                                                <?php if ($redemption['status'] == 'approved'): ?>
                                                    <span class="badge badge-pill-success">Approved</span>
                                                <?php elseif ($redemption['status'] == 'rejected'): ?>
                                                    <span class="badge badge-pill-danger">Rejected</span>
                                                <?php else: ?>
                                                    <span class="badge badge-pill-warning">Pending</span>
                                                <?php endif; ?>
                                            </td>

                                            <td class="rd-action-cell" onclick="event.stopPropagation();">
                                                <?php if ($redemption['status'] == 'pending'): ?>
                                                    <div class="rd-action-flex">
                                                        <button type="button"
                                                                class="btn btn-sm btn-outline-success"
                                                                onclick="openApproveModal(<?= $redemption['redemption_id'] ?>, '<?= esc($redemption['first_name'].' '.$redemption['last_name']) ?>', <?= $redemption['points_used'] ?>)">
                                                            <i class="fas fa-check mr-1"></i> Approve
                                                        </button>
                                                        <button type="button"
                                                                class="btn btn-sm btn-outline-danger"
                                                                onclick="openRejectModal(<?= $redemption['redemption_id'] ?>, '<?= esc($redemption['first_name'].' '.$redemption['last_name']) ?>', <?= $redemption['points_used'] ?>)">
                                                            <i class="fas fa-times mr-1"></i> Reject
                                                        </button>
                                                    </div>
                                                <?php elseif ($redemption['status'] == 'approved'): ?>
                                                    <span class="rd-action-status text-success small">
                                                        <i class="fas fa-check-circle"></i> Approved
                                                    </span>
                                                <?php else: ?>
                                                    <span class="rd-action-status text-danger small">
                                                        <i class="fas fa-times-circle"></i> Rejected
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr id="rdEmptyRow">
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            No redemption requests found.
                                        </td>
                                    </tr>
                                <?php endif; ?>

                                <tr id="rdNoResultsRow" style="display: none;">
                                    <td colspan="5" class="text-center py-5">
                                        <i class="fas fa-search fa-3x mb-3 text-muted" style="opacity: 0.3;"></i>
                                        <h6 class="text-muted font-weight-bold">No records match your search.</h6>
                                        <small class="text-muted">Try searching by student ID, name, or fine event.</small>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </section>
</div>

<!-- ============================================
     VIEW REDEMPTION DETAILS MODAL (3-COLOR ADAPTIVE)
     ============================================ -->
<div class="modal fade" id="viewRedemptionModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 520px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">

            <div class="modal-header border-0 py-3 px-4" id="rdv_header">
                <div class="d-flex align-items-center">
                    <i class="fas fa-gift mr-2" id="rdv_header_icon" style="font-size: 1.2rem; opacity: 0.9;"></i>
                    <div>
                        <h6 class="modal-title font-weight-bold mb-0" id="rdv_header_title"
                            style="color: #fff; font-size: 1rem;">
                            Redemption Details
                        </h6>
                    </div>
                </div>
                <button type="button" class="close text-white ml-auto" data-dismiss="modal" aria-label="Close"
                        style="opacity: 0.9; font-size: 1.5rem; line-height: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body p-0 bg-white">
                <div class="d-flex align-items-center px-4 py-3"
                     style="background: #f8fafc; border-bottom: 1px solid #f1f5f9;">
                    <div class="view-avatar-sm mr-3" id="rdv_avatar"></div>
                    <div class="flex-grow-1">
                        <div class="font-weight-bold text-dark" style="font-size: 0.98rem;" id="rdv_student_name">—</div>
                        <small class="text-muted d-block font-weight-bold" id="rdv_student_id">—</small>
                        <div id="rdv_status">—</div>
                    </div>
                </div>

                <div class="px-4 py-3">
                    <div class="view-section-title-sm" id="rdv_section_1">Redemption</div>

                    <div class="view-row-sm">
                        <span class="view-label-sm">Fine Event</span>
                        <span class="view-value-sm" id="rdv_fine_name">—</span>
                    </div>
                    <div class="view-row-sm">
                        <span class="view-label-sm">Event Date</span>
                        <span class="view-value-sm" id="rdv_event_date">—</span>
                    </div>
                    <div class="view-row-sm">
                        <span class="view-label-sm">Duration</span>
                        <span class="view-value-sm" id="rdv_event_type">—</span>
                    </div>
                    <div class="view-row-sm">
                        <span class="view-label-sm">Points Used</span>
                        <span class="view-value-sm text-primary" id="rdv_points_used">—</span>
                    </div>
                    <div class="view-row-sm">
                        <span class="view-label-sm">Amount</span>
                        <span class="view-value-sm text-success" id="rdv_amount">—</span>
                    </div>
                    <div class="view-row-sm">
                        <span class="view-label-sm">Redemption ID</span>
                        <span class="view-value-sm" id="rdv_id">—</span>
                    </div>

                    <div class="view-section-title-sm" id="rdv_section_2">Timeline</div>

                    <div class="view-row-sm">
                        <span class="view-label-sm">Requested On</span>
                        <span class="view-value-sm" id="rdv_requested_at">—</span>
                    </div>
                    <div class="view-row-sm">
                        <span class="view-label-sm" id="rdv_processed_label">Processed On</span>
                        <span class="view-value-sm" id="rdv_approved_at">—</span>
                    </div>

                    <div class="view-section-title-sm" id="rdv_section_3">Remarks</div>
                    <div class="view-row-sm">
                        <span class="view-value-sm text-muted font-italic w-100 text-left" id="rdv_remarks" style="margin-left: 0;">—</span>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light border-0 py-2 px-4">
                <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4 font-weight-bold"
                        data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
/* ============================================
   REAL-TIME SEARCH + HIGHLIGHT
   ============================================ */
document.addEventListener("DOMContentLoaded", function () {
    const input = document.getElementById('rdSearchInput');
    const rows  = document.querySelectorAll('.rd-table-row');
    const noRes = document.getElementById('rdNoResultsRow');

    if (!input) return;

    rows.forEach(row => {
        row.querySelectorAll('td').forEach(td => {
            if (!td.hasAttribute('data-original')) {
                td.setAttribute('data-original', td.innerHTML);
            }
        });
    });

    function escapeRegex(str) {
        return str.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    function highlightCell(cell, term) {
        cell.innerHTML = cell.getAttribute('data-original');
        if (!term) return;

        const walker = document.createTreeWalker(cell, NodeFilter.SHOW_TEXT, null, false);
        const textNodes = [];
        let node;

        while ((node = walker.nextNode())) {
            if (node.nodeValue.trim() !== '' && new RegExp(escapeRegex(term), 'i').test(node.nodeValue)) {
                textNodes.push(node);
            }
        }

        textNodes.forEach(node => {
            const span = document.createElement('span');
            span.innerHTML = node.nodeValue.replace(
                new RegExp('(' + escapeRegex(term) + ')', 'gi'),
                '<span class="rd-highlight">$1</span>'
            );
            node.parentNode.replaceChild(span, node);
        });
    }

    input.addEventListener('input', function () {
        const q = this.value.toLowerCase().trim();
        let visible = 0;

        rows.forEach(row => {
            const haystack = (row.getAttribute('data-search') || '').toLowerCase();

            if (haystack.includes(q)) {
                row.classList.remove('rd-hidden');
                visible++;
                const cells = row.querySelectorAll('td');
                cells.forEach((cell, index) => {
                    if (index < 4) highlightCell(cell, q);
                });
            } else {
                row.classList.add('rd-hidden');
                row.querySelectorAll('td').forEach(cell => {
                    if (cell.hasAttribute('data-original')) {
                        cell.innerHTML = cell.getAttribute('data-original');
                    }
                });
            }
        });

        if (q === '') {
            rows.forEach(row => {
                row.querySelectorAll('td').forEach(cell => {
                    if (cell.hasAttribute('data-original')) {
                        cell.innerHTML = cell.getAttribute('data-original');
                    }
                });
            });
        }

        if (noRes) {
            noRes.style.display = (visible === 0 && rows.length > 0) ? '' : 'none';
        }
    });
});

/* ============================================
   VIEW REDEMPTION DETAILS MODAL — 3-COLOR THEME
   ============================================ */
function openRedemptionViewModal(row) {
    const data = JSON.parse(row.getAttribute('data-row'));
    const status = data.status || 'pending';

    const isPending  = (status === 'pending');
    const isApproved = (status === 'approved');
    const isRejected = (status === 'rejected');

    const els = {
        header:    document.getElementById('rdv_header'),
        s1:        document.getElementById('rdv_section_1'),
        s2:        document.getElementById('rdv_section_2'),
        s3:        document.getElementById('rdv_section_3'),
        avatar:    document.getElementById('rdv_avatar'),
        icon:      document.getElementById('rdv_header_icon'),
        title:     document.getElementById('rdv_header_title'),
    };

    ['pending', 'rejected'].forEach(cls => {
        els.header.classList.remove(cls);
        els.s1.classList.remove(cls);
        els.s2.classList.remove(cls);
        els.s3.classList.remove(cls);
        els.avatar.classList.remove(cls);
    });

    if (isPending) {
        els.header.classList.add('pending');
        els.s1.classList.add('pending');
        els.s2.classList.add('pending');
        els.s3.classList.add('pending');
        els.avatar.classList.add('pending');
    } else if (isRejected) {
        els.header.classList.add('rejected');
        els.s1.classList.add('rejected');
        els.s2.classList.add('rejected');
        els.s3.classList.add('rejected');
        els.avatar.classList.add('rejected');
    }

    if (isPending) {
        els.icon.className = 'fas fa-hourglass-half mr-2';
        els.title.textContent = 'Pending Redemption Details';
    } else if (isRejected) {
        els.icon.className = 'fas fa-times-circle mr-2';
        els.title.textContent = 'Rejected Redemption Details';
    } else {
        els.icon.className = 'fas fa-check-circle mr-2';
        els.title.textContent = 'Approved Redemption Details';
    }

    const avatar = els.avatar;
    if (data.student_photo) {
        avatar.innerHTML = '<img src="<?= base_url('uploads/students/') ?>/' + data.student_photo + '" style="width:100%; height:100%; object-fit:cover;">';
    } else {
        const initials = (data.student_name || 'S T').split(' ').map(s => s.charAt(0)).join('').slice(0, 2).toUpperCase();
        avatar.textContent = initials;
    }

    document.getElementById('rdv_student_name').textContent = data.student_name || '—';
    document.getElementById('rdv_student_id').textContent   = data.student_id || '—';

    const statusMap = {
        pending:  '<span class="badge badge-pill-warning mt-1">Pending</span>',
        approved: '<span class="badge badge-pill-success mt-1">Approved</span>',
        rejected: '<span class="badge badge-pill-danger mt-1">Rejected</span>'
    };
    document.getElementById('rdv_status').innerHTML = statusMap[status] || statusMap.pending;

    document.getElementById('rdv_fine_name').textContent   = data.fine_name || '—';
    document.getElementById('rdv_event_date').textContent  = data.event_date || 'No date set';
    document.getElementById('rdv_event_type').textContent  = data.event_type || '—';
    document.getElementById('rdv_points_used').textContent = (data.points_used || 0) + ' pts';
    document.getElementById('rdv_amount').textContent      = '₱' + parseFloat(data.points_used || 0).toFixed(2);
    document.getElementById('rdv_id').textContent          = data.redemption_id ? ('#' + data.redemption_id) : '—';

    document.getElementById('rdv_requested_at').textContent = data.requested_at || '—';

    const processedLabel = document.getElementById('rdv_processed_label');
    const processedValue = document.getElementById('rdv_approved_at');

    if (isRejected) {
        processedLabel.textContent = 'Rejected On';
        processedValue.className = 'view-value-sm text-danger';
        processedValue.textContent = data.approved_at || '—';
    } else if (isApproved) {
        processedLabel.textContent = 'Approved On';
        processedValue.className = 'view-value-sm text-success';
        processedValue.textContent = data.approved_at || '—';
    } else {
        processedLabel.textContent = 'Processed On';
        processedValue.className = 'view-value-sm text-warning';
        processedValue.textContent = 'Awaiting admin action';
    }

    const remarksEl = document.getElementById('rdv_remarks');
    if (isRejected && data.remarks) {
        remarksEl.className = 'view-value-sm text-danger font-italic w-100 text-left';
        remarksEl.textContent = data.remarks;
    } else {
        remarksEl.className = 'view-value-sm text-muted font-italic w-100 text-left';
        remarksEl.textContent = data.remarks || 'No remarks';
    }

    $('#viewRedemptionModal').modal('show');
}

/* ============================================
   APPROVE MODAL
   ============================================ */
function openApproveModal(id, studentName, points) {
    document.getElementById('approveStudentName').innerText = studentName;
    document.getElementById('approvePoints').innerText = points;
    document.getElementById('approveForm').action = '<?= base_url('redemptions/approve/') ?>/' + id;
    $('#approveRedemptionModal').modal('show');
}

/* ============================================
   REJECT MODAL
   ============================================ */
function openRejectModal(id, studentName, points) {
    document.getElementById('rejectStudentName').innerText = studentName;
    document.getElementById('rejectPoints').innerText = points;
    document.getElementById('rejectRemarks').value = '';
    document.getElementById('rejectForm').action = '<?= base_url('redemptions/reject/') ?>/' + id;
    $('#rejectRedemptionModal').modal('show');
}
</script>

<!-- APPROVE REDEMPTION MODAL -->
<div class="modal fade" id="approveRedemptionModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <form id="approveForm" method="post" action="">
                <?= csrf_field() ?>
                <div class="modal-header bg-success text-white border-0 py-3">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-check-circle mr-2"></i> Approve Redemption Request
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body p-4 bg-white">
                    <p class="text-dark mb-3">
                        Are you sure you want to <strong class="text-success">approve</strong> the redemption request for
                        <strong id="approveStudentName"></strong>
                        (<span id="approvePoints" class="font-weight-bold"></span> points)?
                    </p>
                    <div class="alert alert-warning py-2 small mb-0">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        This will <b>deduct</b> the points from the student's balance and
                        <b>clear</b> their outstanding fines.
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 py-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 font-weight-bold">
                        <i class="fas fa-check mr-1"></i> Confirm Approval
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- REJECT REDEMPTION MODAL -->
<div class="modal fade" id="rejectRedemptionModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <form id="rejectForm" method="post" action="">
                <?= csrf_field() ?>
                <div class="modal-header bg-danger text-white border-0 py-3">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-times-circle mr-2"></i> Reject Redemption Request
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body p-4 bg-white">
                    <p class="text-dark mb-3">
                        Are you sure you want to reject the redemption request for
                        <strong id="rejectStudentName"></strong>
                        (<span id="rejectPoints" class="font-weight-bold"></span> points)?
                    </p>
                    <div class="form-group mb-0">
                        <label for="rejectRemarks" class="font-weight-bold text-muted small text-uppercase">
                            Reason / Remarks (visible to student):
                        </label>
                        <textarea class="form-control" name="remarks" id="rejectRemarks" rows="3"
                                  placeholder="e.g. Please approach the office to verify missed login."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 py-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 font-weight-bold">
                        Confirm Rejection
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= view('redemptions/create_modal') ?>

<!-- ============================================
     ENHANCED REDEMPTION REPORT MODAL
     ============================================ -->
<div class="modal fade" id="rdReportModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">

            <div class="rd-report-modal-header">
                <div class="d-flex align-items-center">
                    <div class="rd-report-header-icon mr-3">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="rd-report-header-text">
                        <h5>Redemption Report</h5>
                        <small>Generate and print redemption records by status and period</small>
                    </div>
                </div>
                <button type="button" class="rd-report-close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body p-4">

                <!-- ============================================
                     FILTER PANEL (matches Students layout)
                     ============================================ -->
                <div class="rd-report-filter-panel">
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <label class="rd-report-filter-label" for="rdReportStatus">
                                <i class="fas fa-filter mr-1 text-muted"></i> Status
                            </label>
                            <select id="rdReportStatus" class="form-control rd-report-filter-select">
                                <option value="">All Statuses</option>
                                <option value="approved">Approved</option>
                                <option value="pending">Pending</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="rd-report-filter-label" for="rdReportSemester">
                                <i class="fas fa-calendar-alt mr-1 text-muted"></i> Semester
                            </label>
                            <select id="rdReportSemester" class="form-control rd-report-filter-select">
                                <option value="1ST SEMESTER" selected>1st Semester</option>
                                <option value="2ND SEMESTER">2nd Semester</option>
                                <option value="SUMMER">Summer</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="rd-report-filter-label" for="rdReportAcademicYear">
                                <i class="fas fa-calendar-check mr-1 text-muted"></i> Academic Year
                            </label>
                            <input type="text"
                                   id="rdReportAcademicYear"
                                   class="form-control rd-report-filter-select"
                                   value="2025-2026"
                                   placeholder="e.g. 2025-2026"
                                   autocomplete="off">
                        </div>
                    </div>

                    <!-- Action buttons row (below filters) -->
                    <div class="row mt-2">
                        <div class="col-12 d-flex justify-content-end" style="gap:0.5rem;">
                            <button type="button" class="rd-report-generate-btn" id="btnGenerateRdReport">
                                <i class="fas fa-bolt"></i> Generate
                            </button>
                            <button type="button" class="rd-report-pdf-btn" id="btnPdfRdReport" style="display:none;">
                                <i class="fas fa-file-pdf"></i> Save as PDF
                            </button>
                            <button type="button" class="rd-report-print-btn" id="btnPrintRdReport" style="display:none;">
                                <i class="fas fa-print"></i> Print
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Report Output -->
                <div id="rdReportOutput" style="display:none;">
                    <div class="rd-report-output-card">
                        <div class="rd-report-output-header">
                            <div>
                                <h6 id="rdReportTitle">Redemption Report</h6>
                                <small id="rdReportSubtitle"></small>
                            </div>
                            <span class="rd-report-count-badge" id="rdReportCount"></span>
                        </div>

                        <div class="d-flex flex-wrap px-3 py-2" style="background:#f8fafc; gap:16px; border-bottom:1px solid #f1f5f9;">
                            <div class="text-center" style="min-width:100px;">
                                <div class="font-weight-bold text-dark" id="rdSumTotal" style="font-size:1.1rem;">0</div>
                                <div class="text-muted" style="font-size:0.7rem; font-weight:700; text-transform:uppercase;">Total</div>
                            </div>
                            <div class="text-center" style="min-width:100px;">
                                <div class="font-weight-bold text-success" id="rdSumApproved" style="font-size:1.1rem;">0</div>
                                <div class="text-muted" style="font-size:0.7rem; font-weight:700; text-transform:uppercase;">Approved</div>
                            </div>
                            <div class="text-center" style="min-width:100px;">
                                <div class="font-weight-bold text-warning" id="rdSumPending" style="font-size:1.1rem;">0</div>
                                <div class="text-muted" style="font-size:0.7rem; font-weight:700; text-transform:uppercase;">Pending</div>
                            </div>
                            <div class="text-center" style="min-width:100px;">
                                <div class="font-weight-bold text-danger" id="rdSumRejected" style="font-size:1.1rem;">0</div>
                                <div class="text-muted" style="font-size:0.7rem; font-weight:700; text-transform:uppercase;">Rejected</div>
                            </div>
                            <div class="text-center" style="min-width:120px;">
                                <div class="font-weight-bold text-primary" id="rdSumPoints" style="font-size:1.1rem;">0</div>
                                <div class="text-muted" style="font-size:0.7rem; font-weight:700; text-transform:uppercase;">Points Redeemed</div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="rdReportTable" style="font-size:0.875rem;">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Redemption ID</th>
                                        <th>Student ID</th>
                                        <th>Student Name</th>
                                        <th>Fine</th>
                                        <th>Points Used</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody id="rdReportTableBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="rdReportEmpty" style="display:none;">
                    <div class="rd-report-empty-state">
                        <i class="fas fa-gift"></i>
                        <h6>No redemptions match the selected filters</h6>
                        <small>Try adjusting your status filter.</small>
                    </div>
                </div>

                <div id="rdReportInitialEmpty">
                    <div class="rd-report-empty-state">
                        <i class="fas fa-file-alt"></i>
                        <h6>Ready to generate a report</h6>
                        <small>Pick a status filter above, then click <b>Generate</b>.</small>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
// ============================================
// REDEMPTION REPORT MODAL
// ============================================
(function () {
    var allRedemptions = <?= json_encode(array_map(function($r) {
        return [
            'redemption_id' => $r['redemption_id'],
            'student_id'    => $r['student_id'],
            'first_name'    => $r['first_name'] ?? '',
            'last_name'     => $r['last_name'] ?? '',
            'fine_name'     => $r['fine_name'] ?? 'N/A',
            'points_used'   => $r['points_used'],
            'status'        => $r['status'],
            'created_at'    => $r['created_at'] ?? '',
            'approved_at'   => $r['approved_at'] ?? '',
            'remarks'       => $r['remarks'] ?? '',
        ];
    }, $redemptions)) ?>;

    var filteredRedemptions = [];

    document.getElementById('btnOpenRdReport').addEventListener('click', function () {
        document.getElementById('rdReportOutput').style.display       = 'none';
        document.getElementById('rdReportEmpty').style.display        = 'none';
        document.getElementById('rdReportInitialEmpty').style.display = 'block';
        document.getElementById('btnPrintRdReport').style.display     = 'none';
        document.getElementById('btnPdfRdReport').style.display       = 'none';
        $('#rdReportModal').modal('show');
    });

    document.getElementById('btnGenerateRdReport').addEventListener('click', function () {
        var statusFilter = document.getElementById('rdReportStatus').value.trim();

        var filtered = allRedemptions.filter(function (r) {
            return !statusFilter || r.status === statusFilter;
        });

        filteredRedemptions = filtered.slice();

        var tbody = document.getElementById('rdReportTableBody');
        tbody.innerHTML = '';

        document.getElementById('rdReportInitialEmpty').style.display = 'none';

        if (filtered.length === 0) {
            document.getElementById('rdReportOutput').style.display  = 'none';
            document.getElementById('rdReportEmpty').style.display   = 'block';
            document.getElementById('btnPrintRdReport').style.display = 'none';
            document.getElementById('btnPdfRdReport').style.display  = 'none';
            return;
        }

        var statusOrder = { approved: 1, pending: 2, rejected: 3 };
        filtered.sort(function (a, b) {
            var sa = statusOrder[a.status] || 4;
            var sb = statusOrder[b.status] || 4;
            if (sa !== sb) return sa - sb;
            return (a.created_at || '').localeCompare(b.created_at || '');
        });

        var countApproved = 0, countPending = 0, countRejected = 0, totalPoints = 0;
        filtered.forEach(function (r) {
            if (r.status === 'approved') { countApproved++; totalPoints += Number(r.points_used || 0); }
            else if (r.status === 'pending') countPending++;
            else if (r.status === 'rejected') countRejected++;
        });

        document.getElementById('rdSumTotal').textContent    = filtered.length;
        document.getElementById('rdSumApproved').textContent = countApproved;
        document.getElementById('rdSumPending').textContent  = countPending;
        document.getElementById('rdSumRejected').textContent = countRejected;
        document.getElementById('rdSumPoints').textContent   = totalPoints.toLocaleString();

        var currentStatus = null;
        var statusLabels = { approved: 'Approved', pending: 'Pending', rejected: 'Rejected' };
        var counter = 0;

        filtered.forEach(function (r) {
            if (r.status !== currentStatus) {
                currentStatus = r.status;
                var divider = document.createElement('tr');
                divider.style.background = '#f8fafc';
                divider.innerHTML = '<td colspan="8" style="padding:10px 18px; font-weight:800; font-size:0.82rem; letter-spacing:0.06em; text-transform:uppercase; color:' +
                    (r.status === 'approved' ? '#059669' : r.status === 'pending' ? '#d97706' : '#dc2626') +
                    '; border-top:2px solid ' +
                    (r.status === 'approved' ? '#d1fae5' : r.status === 'pending' ? '#fef3c7' : '#fee2e2') +
                    ';"><i class="fas ' +
                    (r.status === 'approved' ? 'fa-check-circle' : r.status === 'pending' ? 'fa-hourglass-half' : 'fa-times-circle') +
                    ' mr-2"></i>' + (statusLabels[r.status] || r.status) + '</td>';
                tbody.appendChild(divider);
            }

            counter++;
            var statusBadge = '';
            if (r.status === 'approved') statusBadge = '<span class="badge badge-pill-success">Approved</span>';
            else if (r.status === 'pending') statusBadge = '<span class="badge badge-pill-warning">Pending</span>';
            else statusBadge = '<span class="badge badge-pill-danger">Rejected</span>';

            var dateStr = '';
            if (r.created_at) {
                var d = new Date(r.created_at);
                dateStr = d.toLocaleDateString('en-PH', { year:'numeric', month:'short', day:'numeric' });
            }

            var tr = document.createElement('tr');
            tr.innerHTML =
                '<td>' + counter + '</td>' +
                '<td>#' + r.redemption_id + '</td>' +
                '<td>' + r.student_id + '</td>' +
                '<td>' + r.first_name + ' ' + r.last_name + '</td>' +
                '<td>' + r.fine_name + '</td>' +
                '<td class="text-right">' + Number(r.points_used || 0).toLocaleString() + '</td>' +
                '<td>' + statusBadge + '</td>' +
                '<td>' + dateStr + '</td>';
            tbody.appendChild(tr);
        });

        var parts = [];
        if (statusFilter) parts.push('Status: ' + statusFilter.charAt(0).toUpperCase() + statusFilter.slice(1));
        document.getElementById('rdReportTitle').textContent    = parts.length ? parts.join(' | ') : 'All Redemptions';
        document.getElementById('rdReportSubtitle').textContent = 'Generated: ' + new Date().toLocaleDateString('en-PH', { year:'numeric', month:'long', day:'numeric' });
        document.getElementById('rdReportCount').textContent    = filtered.length + ' record' + (filtered.length !== 1 ? 's' : '');

        document.getElementById('rdReportEmpty').style.display    = 'none';
        document.getElementById('rdReportOutput').style.display   = 'block';
        document.getElementById('btnPrintRdReport').style.display = 'inline-flex';
        document.getElementById('btnPdfRdReport').style.display   = 'inline-flex';
    });

    // ============================================
    // SHARED FUNCTION: Redemption Report (Print / Save as PDF)
    // ============================================
    function generateRedemptionReportPDF(isPdfMode) {
        var semester     = (document.getElementById('rdReportSemester').value || '1ST SEMESTER').trim();
        var academicYear = (document.getElementById('rdReportAcademicYear').value || '2025-2026').trim();

        var printDateTime = new Date().toLocaleString('en-PH', {
            year: 'numeric', month: 'long', day: 'numeric',
            hour: '2-digit', minute: '2-digit', hour12: true
        });

        var reportRows = (filteredRedemptions && filteredRedemptions.length > 0)
                            ? filteredRedemptions.slice()
                            : allRedemptions.slice();

        var statusOrder = { approved: 1, pending: 2, rejected: 3 };
        reportRows.sort(function(a, b) {
            var sa = statusOrder[a.status] || 4;
            var sb = statusOrder[b.status] || 4;
            if (sa !== sb) return sa - sb;
            return (a.created_at || '').localeCompare(b.created_at || '');
        });

        var letterSpace = function(str) {
            return str.split('').join(' ');
        };

        var sumApproved = 0, sumPending = 0, sumRejected = 0, sumPoints = 0;
        reportRows.forEach(function(r) {
            if (r.status === 'approved') { sumApproved++; sumPoints += Number(r.points_used || 0); }
            else if (r.status === 'pending') sumPending++;
            else if (r.status === 'rejected') sumRejected++;
        });

        var statusLabelMap = { approved: 'Approved', pending: 'Pending', rejected: 'Rejected' };
        var rowsHtml    = '';
        var currentStat = null;
        var counter     = 0;

        reportRows.forEach(function(r) {
            if (r.status !== currentStat) {
                currentStat = r.status;
                var sLabel = statusLabelMap[r.status] || r.status;
                rowsHtml +=
                    '<tr class="status-divider-row">' +
                    '  <td colspan="8" class="status-divider-cell">' + letterSpace(sLabel) + '</td>' +
                    '</tr>';
            }

            counter++;
            var statusText  = (statusLabelMap[r.status] || r.status);
            var statusClass = r.status === 'approved' ? 'status-approved' : (r.status === 'pending' ? 'status-pending' : 'status-rejected');

            var dateStr = '';
            if (r.created_at) {
                var d = new Date(r.created_at);
                dateStr = d.toLocaleDateString('en-PH', { year:'numeric', month:'short', day:'numeric' });
            }

            rowsHtml +=
                '<tr>' +
                '  <td class="num-col">' + counter + '.</td>' +
                '  <td class="id-col">#' + (r.redemption_id || '') + '</td>' +
                '  <td class="studentid-col">' + (r.student_id || '') + '</td>' +
                '  <td class="name-col">' + ((r.last_name || '') + ', ' + (r.first_name || '')) + '</td>' +
                '  <td class="fine-col">' + (r.fine_name || '') + '</td>' +
                '  <td class="points-col">' + Number(r.points_used || 0).toLocaleString() + '</td>' +
                '  <td class="status-col ' + statusClass + '">' + statusText + '</td>' +
                '  <td class="date-col">' + dateStr + '</td>' +
                '</tr>';
        });

        var reportTableHtml =
            '<table class="reg-table">' +
            '  <thead>' +
            '    <tr>' +
            '      <th class="num-col">#</th>' +
            '      <th class="id-col">REDEMPTION ID</th>' +
            '      <th class="studentid-col">STUDENT ID</th>' +
            '      <th class="name-col">NAME</th>' +
            '      <th class="fine-col">FINE</th>' +
            '      <th class="points-col">POINTS USED</th>' +
            '      <th class="status-col">STATUS</th>' +
            '      <th class="date-col">DATE</th>' +
            '    </tr>' +
            '  </thead>' +
            '  <tbody>' +
            rowsHtml +
            '  </tbody>' +
            '</table>';

        var summaryHtml =
            '<div class="summary-block">' +
            '  <div class="summary-row"><span class="summary-label">Total Redemptions:</span><span class="summary-value">' + reportRows.length + '</span></div>' +
            '  <div class="summary-row"><span class="summary-label">Approved:</span><span class="summary-value">' + sumApproved + '</span></div>' +
            '  <div class="summary-row"><span class="summary-label">Pending:</span><span class="summary-value">' + sumPending + '</span></div>' +
            '  <div class="summary-row"><span class="summary-label">Rejected:</span><span class="summary-value">' + sumRejected + '</span></div>' +
            '  <div class="summary-row"><span class="summary-label">Points Redeemed:</span><span class="summary-value">' + sumPoints.toLocaleString() + '</span></div>' +
            '</div>';

        var cpscUrl = '<?= base_url('assets/images/cpsc_logo.png') ?>';
        var cssoUrl = '<?= base_url('assets/images/csso.png') ?>';

        var win = window.open('', '_blank');

        win.document.write([
            '<!DOCTYPE html><html><head>',
            '<meta charset="UTF-8">',
            '<title>Redemption Report — CPSC CSSO</title>',
            '<style>',
            '  * { box-sizing: border-box; margin: 0; padding: 0; }',
            '  body { font-family: "Times New Roman", Times, serif; font-size: 11px; color: #111; padding: 70px 30px 22px 30px; }',

            '  .screen-toolbar {',
            '    position: fixed; top: 0; left: 0; right: 0;',
            '    background: #1e293b; color: #fff; padding: 12px 20px;',
            '    display: flex; align-items: center; justify-content: space-between;',
            '    font-family: Arial, sans-serif; z-index: 9999;',
            '    box-shadow: 0 2px 8px rgba(0,0,0,0.15);',
            '  }',
            '  .screen-toolbar .tb-left { display: flex; align-items: center; gap: 10px; }',
            '  .screen-toolbar .tb-title { font-size: 0.9rem; font-weight: 700; }',
            '  .screen-toolbar .tb-hint { font-size: 0.75rem; color: #94a3b8; }',
            '  .screen-toolbar button {',
            '    border: none; padding: 8px 18px; border-radius: 8px;',
            '    font-weight: 700; font-size: 0.85rem; cursor: pointer;',
            '    display: inline-flex; align-items: center; gap: 6px;',
            '    transition: all 0.2s;',
            '  }',
            '  .btn-download { background: #10b981; color: #fff; }',
            '  .btn-download:hover { background: #059669; }',
            '  .btn-print-now { background: #3b82f6; color: #fff; }',
            '  .btn-print-now:hover { background: #2563eb; }',
            '  .btn-close { background: #64748b; color: #fff; }',
            '  .btn-close:hover { background: #475569; }',

            '  .pdf-hint {',
            '    position: fixed; top: 70px; left: 50%; transform: translateX(-50%);',
            '    background: #eff6ff; border: 1px solid #93c5fd; color: #1e40af;',
            '    padding: 10px 20px; border-radius: 8px; font-family: Arial, sans-serif;',
            '    font-size: 12px; font-weight: 600; z-index: 9998;',
            '    box-shadow: 0 4px 12px rgba(0,0,0,0.1);',
            '    animation: hintPulse 1.5s ease-in-out infinite;',
            '  }',
            '  @keyframes hintPulse {',
            '    0%, 100% { transform: translateX(-50%) scale(1); }',
            '    50% { transform: translateX(-50%) scale(1.03); }',
            '  }',

            '  .lh-wrap { display: flex; align-items: center; justify-content: space-between; padding-bottom: 8px; margin-bottom: 10px; }',
            '  .lh-logo { width: 85px; height: 85px; object-fit: contain; flex-shrink: 0; }',
            '  .lh-center { flex: 1; text-align: center; padding: 0 12px; }',
            '  .lh-republic { font-size: 10px; color: #222; margin-bottom: 2px; font-family: Arial, sans-serif; }',
            '  .lh-school { font-size: 15px; font-weight: bold; color: #000; text-transform: uppercase; letter-spacing: 0.03em; line-height: 1.3; margin-bottom: 2px; font-family: Arial, sans-serif; }',
            '  .lh-campus { font-size: 10px; color: #333; font-family: Arial, sans-serif; margin-bottom: 6px; }',
            '  .sub-header { text-align: center; margin: 8px 0 4px 0; }',
            '  .sub-header .office { font-size: 12px; font-weight: bold; font-family: Arial, sans-serif; margin-bottom: 2px; }',
            '  .sub-header .main-campus { font-size: 10px; color: #333; font-family: Arial, sans-serif; font-weight: bold; margin-bottom: 2px; }',
            '  .sub-header .doc-title { font-size: 11px; font-weight: bold; font-family: Arial, sans-serif; margin-bottom: 2px; }',
            '  .sub-header .institute { font-size: 10px; font-weight: bold; font-family: Arial, sans-serif; margin-bottom: 2px; }',
            '  .sub-header .semester { font-size: 9.5px; color: #333; font-family: Arial, sans-serif; font-weight: bold; }',
            '  .top-divider { border-top: 1.5px solid #000; margin: 6px 0 10px 0; }',
            '  .report-title { text-align: center; font-size: 12px; font-weight: bold; font-family: Arial, sans-serif; letter-spacing: 0.15em; margin: 12px 0 12px 0; }',

            '  .summary-block { display: flex; justify-content: center; gap: 24px; margin: 10px 0 16px 0; padding: 10px 16px; border: 1px solid #ccc; border-radius: 6px; font-family: Arial, sans-serif; }',
            '  .summary-row { display: flex; flex-direction: column; align-items: center; gap: 2px; }',
            '  .summary-label { font-size: 8.5px; color: #555; font-weight: bold; text-transform: uppercase; letter-spacing: 0.03em; }',
            '  .summary-value { font-size: 14px; font-weight: bold; color: #111; }',

            '  .reg-table { width: 100%; border-collapse: collapse; margin-top: 6px; font-family: Arial, sans-serif; }',
            '  .reg-table thead th { background: #fff; border-top: 2px solid #000; border-bottom: 1.5px solid #000; font-size: 9.5px; font-weight: bold; text-transform: uppercase; padding: 8px 4px; text-align: left; letter-spacing: 0.03em; }',
            '  .reg-table tbody td { padding: 3px 4px; font-size: 10px; vertical-align: top; }',
            '  .num-col { width: 5%; }',
            '  .id-col { width: 12%; }',
            '  .studentid-col { width: 14%; }',
            '  .name-col { width: 20%; }',
            '  .fine-col { width: 16%; }',
            '  .points-col { width: 6%; text-align: center; }',
            '  .status-col { width: 8%; text-align: center; }',
            '  .date-col { width: 13%; }',
            '  .status-approved { color: #059669; font-weight: 600; }',
            '  .status-pending { color: #d97706; font-weight: 600; }',
            '  .status-rejected { color: #dc2626; font-weight: 600; }',
            '  @media print { .status-approved, .status-pending, .status-rejected { color: #000 !important; } }',
            '  .status-divider-row td.status-divider-cell { text-align: center; font-weight: bold; font-size: 11.5px; padding: 14px 4px 6px 4px; letter-spacing: 0.1em; }',

            '  .prepared-block { margin-top: 50px; display: flex; justify-content: flex-start; page-break-inside: avoid; }',
            '  .prepared-inner { text-align: left; min-width: 260px; }',
            '  .prepared-label { font-size: 11px; color: #222; margin-bottom: 36px; font-family: Arial, sans-serif; }',
            '  .prepared-name { font-size: 11px; font-weight: bold; font-family: Arial, sans-serif; text-transform: uppercase; border-top: 1px solid #111; padding-top: 3px; }',
            '  .prepared-sub { font-size: 10px; color: #333; margin-top: 1px; font-family: Arial, sans-serif; }',

            '  @media print {',
            '    body { padding: 10px 16px; }',
            '    .screen-toolbar, .pdf-hint { display: none !important; }',
            '    .lh-wrap { margin-bottom: 4px; }',
            '    .reg-table thead th { padding: 6px 4px; }',
            '  }',
            '</style>',
            '</head><body>',

            '<div class="screen-toolbar">',
            '  <div class="tb-left">',
            '    <span class="tb-title">📄 Redemption Report</span>',
            '    <span class="tb-hint">' + (isPdfMode ? 'Choose "Save as PDF" in the next dialog to save' : 'Ready to print') + '</span>',
            '  </div>',
            '  <div style="display:flex; gap:8px;">',
            (isPdfMode
                ? '<button class="btn-download" onclick="window.print()">💾 Save as PDF</button>'
                : '<button class="btn-print-now" onclick="window.print()">🖨️ Print</button>'
            ),
            '    <button class="btn-close" onclick="window.close()">✕ Close</button>',
            '  </div>',
            '</div>',

            (isPdfMode
                ? '<div class="pdf-hint">💡 In the print dialog, choose <b>Save as PDF</b> as the destination, then click Save.</div>'
                : ''
            ),

            '<div class="lh-wrap">',
            '  <img class="lh-logo" src="' + cpscUrl + '" alt="CPSC Logo">',
            '  <div class="lh-center">',
            '    <div class="lh-republic">Republic of the Philippines</div>',
            '    <div class="lh-school">Camiguin Polytechnic State College</div>',
            '    <div class="lh-campus">Balbagon, Mambajao, Camiguin</div>',
            '  </div>',
            '  <img class="lh-logo" src="' + cssoUrl + '" alt="CSSO Logo">',
            '</div>',

            '<div class="sub-header">',
            '  <div class="office">Office of the CSSO</div>',
            '  <div class="main-campus">Main Campus</div>',
            '  <div class="doc-title">Redemption Report</div>',
            '  <div class="institute">Institute of Engineering &amp; Computer Studies</div>',
            '  <div class="semester">' + semester + ', Academic Year ' + academicYear + '</div>',
            '</div>',

            '<div class="top-divider"></div>',
            '<div class="report-title">' + letterSpace('Redemption Records') + '</div>',
            summaryHtml,
            reportTableHtml,
            '<div class="prepared-block">',
            '  <div class="prepared-inner">',
            '    <div class="prepared-label">Prepared By:</div>',
            '    <div class="prepared-name">Signature over Printed Name</div>',
            '    <div class="prepared-sub">Date &amp; Time: ' + printDateTime + '</div>',
            '  </div>',
            '</div>',
            '</body></html>'
        ].join(''));
        win.document.close();
    }

    document.getElementById('btnPrintRdReport').addEventListener('click', function () {
        generateRedemptionReportPDF(false);
    });

    document.getElementById('btnPdfRdReport').addEventListener('click', function () {
        generateRedemptionReportPDF(true);
    });
}());
</script>

<?= view('layouts/footer') ?>