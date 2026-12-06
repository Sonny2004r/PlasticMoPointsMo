<?= view('layouts/header', ['title' => $title]) ?>
<?= view('layouts/navbar') ?>
<?= view('layouts/sidebar') ?>

<style>
    .cs-page {
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }
    .cs-stat-card {
        background: #fff;
        border-radius: 16px;
        padding: 22px 20px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
        display: flex;
        align-items: center;
        gap: 16px;
        border: 1px solid #f1f5f9;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .cs-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
    }
    .cs-stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }
    .cs-stat-icon.success { background: #ecfdf5; color: #059669; }
    .cs-stat-icon.primary { background: #eff6ff; color: #2563eb; }
    .cs-stat-icon.warning { background: #fffbeb; color: #d97706; }
    .cs-stat-icon.info    { background: #f0fdf4; color: #16a34a; }

    .cs-stat-val {
        font-size: 1.55rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }
    .cs-stat-lbl {
        font-size: 0.8rem;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-top: 2px;
    }

    .control-bar {
        background: #fff;
        border-radius: 16px;
        padding: 18px 22px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        margin-bottom: 24px;
        border: 1px solid #f1f5f9;
    }
    .search-wrapper {
        position: relative;
        max-width: 420px;
        width: 100%;
    }
    .search-wrapper i {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 15px;
    }
    .search-wrapper input {
        padding-left: 46px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        height: 46px;
        font-size: 0.95rem;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .search-wrapper input:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }
    .filter-pill {
        border-radius: 20px;
        padding: 6px 16px;
        font-weight: 700;
        font-size: 0.85rem;
    }

    .table-cleared th {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        font-weight: 700;
        border-top: none;
        padding: 16px 18px;
    }
    .table-cleared td {
        padding: 16px 18px;
        vertical-align: middle;
        border-top: 1px solid #f8fafc;
    }

    /* Clickable row + hover highlight */
    .cleared-row {
        cursor: pointer;
        transition: background-color 0.2s, box-shadow 0.2s;
    }
    .cleared-row:hover {
        background: #f0fdf4 !important;
        box-shadow: inset 4px 0 0 #10b981;
    }

    .badge-points {
        background: #eff6ff;
        color: #1d4ed8;
        font-weight: 700;
        font-size: 0.85rem;
        padding: 4px 10px;
        border-radius: 8px;
    }

    .badge-amount {
        background: #f0fdf4;
        color: #15803d;
        font-weight: 800;
        font-size: 0.95rem;
        padding: 4px 10px;
        border-radius: 8px;
    }

    /* Cleaner card header */
    .cs-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 22px 26px;
    }
    .cs-card-header h5 {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 800;
        color: #0f172a;
    }
    .cs-card-header small {
        color: #64748b;
    }

    /* ============================================
       HIGHLIGHT MATCHED SEARCH TEXT
       ============================================ */
    .cs-highlight {
        background: #fef3c7;
        color: #78350f;
        padding: 0 3px;
        border-radius: 3px;
        font-weight: 700;
    }

    .cleared-row.cs-hidden {
        display: none !important;
    }

    /* ============================================
       COMPACT VIEW MODAL STYLES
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
    }
    .view-section-title-sm:first-child {
        margin-top: 0;
    }

    .view-row-sm {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 6px 0;
        border-bottom: 1px dashed #f1f5f9;
    }
    .view-row-sm:last-child {
        border-bottom: none;
    }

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

    /* Smooth fade-slide for the modal */
    #viewClearedModal .modal-content {
        animation: fadeSlideUp 0.25s ease;
    }
    @keyframes fadeSlideUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="content-wrapper cs-page bg-light pb-5">

    <!-- PAGE HEADER -->
    <section class="content-header pt-4 pb-3">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h1 class="h3 font-weight-bold text-dark mb-1">
                        <i class="fas fa-user-check text-success mr-2"></i> Cleared Students List
                    </h1>
                    <p class="text-muted mb-0">
                        Historical log of student fines cleared and approved through point redemptions.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTENT BODY -->
    <section class="content">
        <div class="container-fluid">

            <!-- STATS ROW -->
            <div class="row mb-4">
                <div class="col-lg-3 col-6 mb-3">
                    <div class="cs-stat-card">
                        <div class="cs-stat-icon success">
                            <i class="fas fa-clipboard-check"></i>
                        </div>
                        <div>
                            <div class="cs-stat-val"><?= number_format($totalRecords) ?></div>
                            <div class="cs-stat-lbl">Clearance Records</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6 mb-3">
                    <div class="cs-stat-card">
                        <div class="cs-stat-icon info">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div>
                            <div class="cs-stat-val">₱<?= number_format($totalAmount, 2) ?></div>
                            <div class="cs-stat-lbl">Total Fines Deducted</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6 mb-3">
                    <div class="cs-stat-card">
                        <div class="cs-stat-icon warning">
                            <i class="fas fa-star"></i>
                        </div>
                        <div>
                            <div class="cs-stat-val"><?= number_format($totalPoints) ?> pts</div>
                            <div class="cs-stat-lbl">Points Redeemed</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6 mb-3">
                    <div class="cs-stat-card">
                        <div class="cs-stat-icon primary">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div>
                            <div class="cs-stat-val"><?= number_format($uniqueStudents) ?></div>
                            <div class="cs-stat-lbl">Students Cleared</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SEARCH & FILTER BAR -->
            <div class="control-bar d-flex flex-wrap align-items-center justify-content-between">
                <div class="search-wrapper">
                    <i class="fas fa-search"></i>
                    <input type="text" id="clearedSearchInput" class="form-control" placeholder="Search Student ID, Name, Fine, Admin..." autocomplete="off">
                </div>

                <div class="d-flex align-items-center mt-3 mt-md-0" style="gap: 8px;">
                    <span class="text-muted small font-weight-bold mr-2">YEAR LEVEL:</span>
                    <a href="<?= base_url('cleared-students') ?>"
                       class="filter-pill btn btn-sm <?= empty($currentYear) ? 'btn-success shadow-sm text-white' : 'btn-outline-secondary border-0' ?>">All</a>

                    <?php for($i=1; $i<=4; $i++): ?>
                        <a href="<?= base_url('cleared-students?year_level='.$i) ?>"
                           class="filter-pill btn btn-sm <?= $currentYear == $i ? 'btn-success shadow-sm text-white' : 'btn-outline-secondary border-0' ?>">
                            <?= $i . ($i==1?'st':($i==2?'nd':($i==3?'rd':'th'))) ?> Year
                        </a>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- CLEARED STUDENTS TABLE CARD -->
            <div class="card shadow-sm border-0" style="border-radius: 20px; overflow: hidden;">
                <div class="cs-card-header bg-white border-0">
                    <div>
                        <h5>Approved Clearance Log</h5>
                        <small>Showing all student fines cleared and timestamped upon admin approval</small>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-cleared mb-0" id="clearedTable">
                            <thead style="background: #fdfdfd; border-bottom: 2px solid #f1f5f9;">
                                <tr>
                                    <th>Student Details</th>
                                    <th>Fine Target</th>
                                    <th class="text-center">Points Used</th>
                                    <th class="text-center">Fine Deducted</th>
                                    <th>Date &amp; Time Approved</th>
                                    <th>Approved By</th>
                                </tr>
                            </thead>
                            <tbody id="clearedTableBody">
                                <?php if (!empty($clearedRecords)): ?>
                                    <?php foreach ($clearedRecords as $row): ?>
                                        <?php
                                            $searchString = strtolower(esc(
                                                $row['student_id'] . ' ' .
                                                $row['first_name'] . ' ' .
                                                $row['last_name'] . ' ' .
                                                ($row['fine_name'] ?? '') . ' ' .
                                                ($row['admin_first_name'] ?? '') . ' ' .
                                                ($row['admin_last_name'] ?? '') . ' ' .
                                                ($row['admin_username'] ?? '')
                                            ));

                                            $approvedTime  = !empty($row['approved_at']) ? strtotime($row['approved_at']) : strtotime($row['requested_at']);
                                            $formattedDate = date('M d, Y', $approvedTime);
                                            $formattedTime = date('h:i:s A', $approvedTime);
                                            $fullDateTime  = date('F d, Y h:i:s A', $approvedTime);

                                            $adminName = trim(($row['admin_first_name'] ?? '') . ' ' . ($row['admin_last_name'] ?? ''));
                                            if (empty($adminName)) {
                                                $adminName = $row['admin_username'] ?? 'Administrator';
                                            }

                                            $rowData = [
                                                'student_id'    => $row['student_id'] ?? '',
                                                'student_name'  => trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')),
                                                'course'        => $row['course'] ?? '',
                                                'year_level'    => $row['year_level'] ?? '',
                                                'student_photo' => $row['student_photo'] ?? '',
                                                'fine_name'     => $row['fine_name'] ?? 'Missed Login Penalty',
                                                'event_date'    => !empty($row['event_date']) ? date('F d, Y', strtotime($row['event_date'])) : '',
                                                'event_type'    => $row['event_type'] ?? '',
                                                'points_used'   => $row['points_used'] ?? 0,
                                                'remarks'       => $row['remarks'] ?? '',
                                                'approved_by'   => $adminName,
                                                'approved_when' => $fullDateTime,
                                                'redemption_id' => $row['redemption_id'] ?? '',
                                            ];
                                        ?>
                                        <tr class="cleared-row"
                                            data-search="<?= $searchString ?>"
                                            data-row='<?= htmlspecialchars(json_encode($rowData), ENT_QUOTES, "UTF-8") ?>'
                                            onclick="openClearedViewModal(this)">
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="mr-3" style="width: 44px; height: 44px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 12px; display: flex; align-items:center; justify-content:center; font-weight:bold; color:#fff; text-shadow: 0 1px 2px rgba(0,0,0,0.2); overflow: hidden; flex-shrink: 0;">
                                                        <?php if (!empty($row['student_photo'])): ?>
                                                            <img src="<?= base_url('uploads/students/' . $row['student_photo']) ?>" style="width:100%; height:100%; object-fit:cover;">
                                                        <?php else: ?>
                                                            <?= substr($row['first_name'] ?? 'S', 0, 1) . substr($row['last_name'] ?? 'T', 0, 1) ?>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div>
                                                        <div class="font-weight-bold text-dark" style="font-size: 0.98rem;">
                                                            <?= esc($row['first_name']) ?> <?= esc($row['last_name']) ?>
                                                        </div>
                                                        <small class="text-muted font-weight-bold">
                                                            <?= esc($row['student_id']) ?> • <?= esc($row['course']) ?> (Yr <?= esc($row['year_level']) ?>)
                                                        </small>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="font-weight-bold text-dark">
                                                    <?= esc($row['fine_name'] ?? 'Missed Login Penalty') ?>
                                                </div>
                                                <small class="text-muted">
                                                    <?php if (!empty($row['event_date'])): ?>
                                                        <?= date('M d, Y', strtotime($row['event_date'])) ?>
                                                        <?php if (!empty($row['event_type'])): ?>
                                                            · <?= esc($row['event_type']) ?>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        Fines Clearance
                                                    <?php endif; ?>
                                                </small>
                                            </td>

                                            <td class="text-center">
                                                <span class="badge-points">
                                                    <?= number_format($row['points_used']) ?> pts
                                                </span>
                                            </td>

                                            <td class="text-center">
                                                <span class="badge-amount">
                                                    -₱<?= number_format($row['points_used'], 2) ?>
                                                </span>
                                            </td>

                                            <td>
                                                <div class="font-weight-bold text-dark">
                                                    <i class="far fa-calendar-alt text-muted mr-1"></i> <?= $formattedDate ?>
                                                </div>
                                                <div class="small font-weight-bold text-success">
                                                    <i class="far fa-clock mr-1"></i> <?= $formattedTime ?>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="font-weight-bold text-dark small">
                                                    <i class="fas fa-user-shield text-primary mr-1"></i> <?= esc($adminName) ?>
                                                </div>
                                                <?php if (!empty($row['remarks'])): ?>
                                                    <small class="text-muted font-italic d-block mt-1" style="max-width: 180px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= esc($row['remarks']) ?>">
                                                        <?= esc($row['remarks']) ?>
                                                    </small>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="fas fa-inbox fa-3x mb-3 text-muted" style="opacity: 0.3;"></i>
                                            <h6 class="font-weight-bold">No cleared student records yet.</h6>
                                            <p class="small text-muted mb-0">When an administrator approves a redemption request, the cleared fines will be logged here.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <tr id="noResultsRow" style="display: none;">
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-search fa-3x mb-3 text-muted" style="opacity: 0.3;"></i>
                                        <h6 class="text-muted font-weight-bold">No records match your search query.</h6>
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
     VIEW CLEARED DETAILS MODAL (COMPACT)
     ============================================ -->
<div class="modal fade" id="viewClearedModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 520px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">

            <!-- Header -->
            <div class="modal-header border-0 py-3 px-4"
                 style="background: linear-gradient(135deg, #10b981, #059669); color: #fff;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-file-invoice mr-2" style="font-size: 1.2rem; opacity: 0.9;"></i>
                    <div>
                        <h6 class="modal-title font-weight-bold mb-0" style="color: #fff; font-size: 1rem;">
                            Clearance Details
                        </h6>
                    </div>
                </div>
                <button type="button" class="close text-white ml-auto" data-dismiss="modal" aria-label="Close"
                        style="opacity: 0.9; font-size: 1.5rem; line-height: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Body -->
            <div class="modal-body p-0 bg-white">

                <!-- Student Block -->
                <div class="d-flex align-items-center px-4 py-3"
                     style="background: #f8fafc; border-bottom: 1px solid #f1f5f9;">
                    <div class="view-avatar-sm mr-3" id="vc_avatar"></div>
                    <div class="flex-grow-1">
                        <div class="font-weight-bold text-dark" style="font-size: 0.98rem;" id="vc_student_name">—</div>
                        <small class="text-muted d-block font-weight-bold" id="vc_student_id">—</small>
                        <small class="text-muted" id="vc_student_course">—</small>
                    </div>
                </div>

                <!-- Details -->
                <div class="px-4 py-3">

                    <div class="view-section-title-sm">Fine Details</div>

                    <div class="view-row-sm">
                        <span class="view-label-sm">Fine Event</span>
                        <span class="view-value-sm" id="vc_fine_name">—</span>
                    </div>
                    <div class="view-row-sm">
                        <span class="view-label-sm">Event Date</span>
                        <span class="view-value-sm" id="vc_event_date">—</span>
                    </div>
                    <div class="view-row-sm">
                        <span class="view-label-sm">Duration</span>
                        <span class="view-value-sm" id="vc_event_type">—</span>
                    </div>

                    <div class="view-section-title-sm">Redemption</div>

                    <div class="view-row-sm">
                        <span class="view-label-sm">Points Used</span>
                        <span class="view-value-sm text-primary" id="vc_points_used">—</span>
                    </div>
                    <div class="view-row-sm">
                        <span class="view-label-sm">Amount Deducted</span>
                        <span class="view-value-sm text-success" id="vc_amount">—</span>
                    </div>
                    <div class="view-row-sm">
                        <span class="view-label-sm">Redemption ID</span>
                        <span class="view-value-sm" id="vc_redemption_id">—</span>
                    </div>

                    <div class="view-section-title-sm">Approval</div>

                    <div class="view-row-sm">
                        <span class="view-label-sm">Approved By</span>
                        <span class="view-value-sm" id="vc_approved_by">—</span>
                    </div>
                    <div class="view-row-sm">
                        <span class="view-label-sm">Approved On</span>
                        <span class="view-value-sm text-success" id="vc_approved_when">—</span>
                    </div>
                    <div class="view-row-sm">
                        <span class="view-label-sm">Remarks</span>
                        <span class="view-value-sm text-muted font-italic" id="vc_remarks">—</span>
                    </div>

                </div>
            </div>

            <!-- Footer -->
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
// ============================================
// VIEW CLEARED DETAILS MODAL
// ============================================
function openClearedViewModal(row) {
    const data = JSON.parse(row.getAttribute('data-row'));

    // Avatar
    const avatar = document.getElementById('vc_avatar');
    if (data.student_photo) {
        avatar.innerHTML = '<img src="<?= base_url('uploads/students/') ?>/' + data.student_photo + '" style="width:100%; height:100%; object-fit:cover;">';
    } else {
        const initials = (data.student_name || 'S T').split(' ').map(s => s.charAt(0)).join('').slice(0, 2).toUpperCase();
        avatar.textContent = initials;
    }

    // Student info
    document.getElementById('vc_student_name').textContent   = data.student_name || '—';
    document.getElementById('vc_student_id').textContent     = data.student_id || '—';
    document.getElementById('vc_student_course').textContent = (data.course || '—') + (data.year_level ? ' (Year ' + data.year_level + ')' : '');

    // Fine details
    document.getElementById('vc_fine_name').textContent  = data.fine_name || '—';
    document.getElementById('vc_event_date').textContent = data.event_date || 'No date set';
    document.getElementById('vc_event_type').textContent = data.event_type || '—';

    // Redemption details
    document.getElementById('vc_points_used').textContent  = (data.points_used || 0) + ' pts';
    document.getElementById('vc_amount').textContent        = '-₱' + parseFloat(data.points_used || 0).toFixed(2);
    document.getElementById('vc_redemption_id').textContent = data.redemption_id ? ('#' + data.redemption_id) : '—';

    // Approval info
    document.getElementById('vc_approved_by').textContent   = data.approved_by || '—';
    document.getElementById('vc_approved_when').textContent = data.approved_when || '—';
    document.getElementById('vc_remarks').textContent       = data.remarks || 'No remarks';

    $('#viewClearedModal').modal('show');
}

// ============================================
// REAL-TIME SEARCH + HIGHLIGHT
// ============================================
document.addEventListener("DOMContentLoaded", function () {
    const input   = document.getElementById('clearedSearchInput');
    const rows    = document.querySelectorAll('.cleared-row');
    const noRes   = document.getElementById('noResultsRow');

    if (!input) return;

    // Store original HTML per cell so we can restore cleanly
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
                '<span class="cs-highlight">$1</span>'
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
                row.classList.remove('cs-hidden');
                visible++;

                // Highlight matched text in first 5 cells (skip the last one for perf)
                const cells = row.querySelectorAll('td');
                cells.forEach((cell, index) => {
                    if (index < 6) highlightCell(cell, q);
                });
            } else {
                row.classList.add('cs-hidden');
                row.querySelectorAll('td').forEach(cell => {
                    if (cell.hasAttribute('data-original')) {
                        cell.innerHTML = cell.getAttribute('data-original');
                    }
                });
            }
        });

        // When search cleared, restore all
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
</script>

<?= view('layouts/footer') ?>