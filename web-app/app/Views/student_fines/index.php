<?= view('layouts/header', ['title' => $title]) ?>
<?= view('layouts/navbar') ?>
<?= view('layouts/sidebar') ?>

<style>
    .control-bar {
        background: #fff;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        margin-bottom: 25px;
    }
    .search-wrapper {
        position: relative;
        max-width: 400px;
        width: 100%;
    }
    .search-wrapper i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        z-index: 10;
    }
    .search-wrapper input {
        padding-left: 45px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        height: 48px;
        font-size: 1rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .search-wrapper input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }
    .filter-pill {
        border-radius: 10px;
        font-weight: 600;
        padding: 8px 16px;
        font-size: 0.85rem;
        transition: all 0.2s;
    }

    .table-hover tbody tr {
        transition: transform 0.2s, background-color 0.2s, box-shadow 0.2s;
    }
    .table-hover tbody tr:hover {
        background-color: #f8fafc !important;
        transform: scale(1.002);
        cursor: pointer;
    }
    #studentFinesTable tbody tr.student-row:hover {
        background-color: #f0f7ff !important;
        box-shadow: inset 4px 0 0 #3b82f6;
    }
    #breakdownTableBody tr {
        transition: background-color 0.2s, box-shadow 0.2s, transform 0.15s;
    }
    #breakdownTableBody tr:hover {
        background-color: #eef4ff !important;
        box-shadow: inset 4px 0 0 #3b82f6;
        cursor: pointer;
    }
    #breakdownTableBody tr td {
        vertical-align: middle;
        border-top: 1px solid #f1f5f9;
    }

    .btn-edit-fine {
        border-radius: 8px;
        padding: 4px 12px;
        font-size: 0.8rem;
        font-weight: 600;
        transition: all 0.2s;
    }
    .btn-edit-fine:hover {
        background-color: #3b82f6;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3);
    }
    .btn-remove-fine {
        border-radius: 8px;
        padding: 4px 12px;
        font-size: 0.8rem;
        font-weight: 600;
        transition: all 0.2s;
    }
    .btn-remove-fine:hover {
        background-color: #dc2626;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(220, 38, 38, 0.3);
    }

    .penalty-badge {
        background: #fff7ed;
        color: #c2410c;
        border: 1px solid #ffedd5;
        font-weight: 800;
    }

    .log-action-badge {
        font-size: 0.7rem;
        font-weight: 800;
        padding: 3px 10px;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .log-action-badge.created { background:#ecfdf5; color:#059669; }
    .log-action-badge.edited  { background:#eff6ff; color:#2563eb; }
    .log-action-badge.voided  { background:#fef2f2; color:#dc2626; }

    #logsTableBody tr { transition: background-color 0.2s; }
    #logsTableBody tr:hover { background:#f8fafc; }
    #logsTableBody td { vertical-align: middle; border-top: 1px solid #f1f5f9; }

    .sf-highlight {
        background: #fef3c7;
        color: #78350f;
        padding: 0 3px;
        border-radius: 3px;
        font-weight: 700;
    }

    #voidFineModal .modal-content { animation: sfFadeSlideUp 0.25s ease; }
    @keyframes sfFadeSlideUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="content-wrapper sf-page bg-light">
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="h3 mb-1 font-weight-bold text-dark">Student Fine Management</h1>
            <p class="text-muted">Real-time summary of penalties grouped by student.</p>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="control-bar d-flex flex-wrap align-items-center justify-content-between">
                <div class="search-wrapper">
                    <i class="fas fa-search"></i>
                    <input type="text" id="studentSearchInput" class="form-control" placeholder="Type Name or Student ID..." autocomplete="off">
                </div>

                <div class="d-flex align-items-center mt-3 mt-md-0" style="gap: 8px;">
                    <span class="text-muted small font-weight-bold mr-2">YEAR LEVEL:</span>
                    <a href="<?= base_url('student-fines') ?>"
                       class="filter-pill btn btn-sm <?= empty($currentYear) ? 'btn-primary shadow-sm' : 'btn-outline-secondary border-0' ?>">All</a>

                    <?php for($i=1; $i<=4; $i++): ?>
                        <a href="<?= base_url('student-fines?year_level='.$i) ?>"
                           class="filter-pill btn btn-sm <?= $currentYear == $i ? 'btn-primary shadow-sm' : 'btn-outline-secondary border-0' ?>">
                           <?= $i . ($i==1?'st':($i==2?'nd':($i==3?'rd':'th'))) ?> Year
                        </a>
                    <?php endfor; ?>
                </div>
            </div>

            <div class="card shadow-sm border-0" style="border-radius: 20px; overflow: hidden;">
                <div class="card-header bg-white border-0 py-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-0 font-weight-bold">Active Student Fines</h5>
                            <small class="text-muted">Students with pending fine penalties</small>
                        </div>
                        <div class="d-flex" style="gap: 8px;">
                            <button class="btn btn-outline-secondary rounded-pill px-3 shadow-sm font-weight-bold"
                                    data-toggle="modal" data-target="#logsModal">
                                <i class="fas fa-history mr-1"></i> View Logs
                            </button>
                            <button class="btn btn-primary rounded-pill px-4 shadow-sm font-weight-bold"
                                    data-toggle="modal" data-target="#assignFineModal">
                                <i class="fas fa-plus-circle mr-2"></i> Assign Fine
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="studentFinesTable">
                            <thead style="background: #fdfdfd; border-bottom: 2px solid #f1f5f9;">
                                <tr class="text-muted small text-uppercase">
                                    <th class="pl-4 py-3">Student Identity</th>
                                    <th>Level</th>
                                    <th class="text-center">History</th>
                                    <th class="text-center">Total Balance</th>
                                    <th class="text-right pr-4">Action</th>
                                </tr>
                            </thead>
                            <tbody id="summaryTableBody">
                            <?php if(!empty($studentFines)): ?>
                                <?php foreach($studentFines as $row): ?>
                                    <tr class="student-row"
                                        data-search="<?= strtolower(esc($row['first_name'].' '.$row['last_name'].' '.$row['student_id'])) ?>"
                                        onclick="showBreakdown('<?= $row['student_id'] ?>', '<?= esc($row['first_name'].' '.$row['last_name']) ?>')">
                                        <td class="pl-4">
                                            <div class="d-flex align-items-center">
                                                <div class="mr-3" style="width: 45px; height: 45px; background: #3b82f6; border-radius: 12px; display: flex; align-items:center; justify-content:center; font-weight:bold; color:#fff; text-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                                    <?= substr($row['first_name'], 0, 1) . substr($row['last_name'], 0, 1) ?>
                                                </div>
                                                <div>
                                                    <span class="font-weight-bold d-block text-dark" style="font-size: 1.05rem;"><?= esc($row['first_name']) ?> <?= esc($row['last_name']) ?></span>
                                                    <small class="text-muted font-weight-bold"><?= esc($row['student_id']) ?> • <?= esc($row['course']) ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="badge badge-light border text-dark px-3 py-2" style="border-radius: 8px;">Year <?= esc($row['year_level']) ?></span></td>
                                        <td class="text-center"><span class="text-secondary font-weight-bold"><?= esc($row['total_incidents']) ?> Fine(s)</span></td>
                                        <td class="text-center">
                                            <span class="badge penalty-badge px-4 py-2" style="border-radius: 30px;">
                                                ₱<?= number_format($row['total_penalty'], 2) ?>
                                            </span>
                                        </td>
                                        <td class="text-right pr-4">
                                            <button class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                                Details <i class="fas fa-arrow-right ml-1"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr id="noDataRow"><td colspan="5" class="text-center py-5 text-muted">No student records found.</td></tr>
                            <?php endif; ?>

                            <tr id="noResultsRow" style="display: none;">
                                <td colspan="5" class="text-center py-5">
                                    <i class="fas fa-search fa-3x mb-3 text-muted" style="opacity: 0.3;"></i>
                                    <h6 class="text-muted font-weight-bold">No students match your search.</h6>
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

<!-- BREAKDOWN MODAL -->
<div class="modal fade" id="breakdownModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 25px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title font-weight-bold">Fine History: <span id="modalStudentName" class="text-primary"></span></h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body p-4">
                <div class="table-responsive rounded shadow-sm border">
                    <table class="table mb-0">
                        <thead class="bg-light small">
                            <tr>
                                <th class="pl-4 border-0">Event / Penalty</th>
                                <th class="text-center border-0">Cost</th>
                                <th class="border-0">Assigned</th>
                                <th class="border-0">Status / Remarks</th>
                                <th class="text-right pr-3 border-0">Action</th>
                            </tr>
                        </thead>
                        <tbody id="breakdownTableBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ASSIGN FINE MODAL -->
<div class="modal fade" id="assignFineModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 720px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header border-0 py-3 px-4"
                 style="background: linear-gradient(135deg, #3b82f6, #2563eb); color: #fff;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-user-shield mr-2" style="font-size: 1.1rem;"></i>
                    <h6 class="modal-title font-weight-bold mb-0" style="color:#fff; font-size: 1rem;">
                        Assign Student Fine
                    </h6>
                </div>
                <button type="button" class="close text-white ml-auto" data-dismiss="modal"
                        style="opacity: 0.9; font-size: 1.5rem; line-height: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0 bg-white">
                <?= view('student_fines/create_modal') ?>
            </div>
        </div>
    </div>
</div>

<!-- EDIT STUDENT FINE MODAL -->
<?= view('student_fines/edit_modal') ?>

<!-- VOID (REMOVE) FINE CONFIRMATION MODAL -->
<div class="modal fade" id="voidFineModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 500px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">

            <div class="modal-header border-0 py-3 px-4"
                 style="background: linear-gradient(135deg, #dc2626, #991b1b); color: #fff;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-trash mr-2" style="font-size: 1.1rem; opacity: 0.9;"></i>
                    <h6 class="modal-title font-weight-bold mb-0" style="color:#fff; font-size: 1rem;">
                        Remove Student Fine
                    </h6>
                </div>
                <button type="button" class="close text-white ml-auto" data-dismiss="modal"
                        style="opacity: 0.9; font-size: 1.5rem; line-height: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="<?= base_url('student-fines/void') ?>" method="POST" id="voidFineForm">
                <?= csrf_field() ?>
                <input type="hidden" name="student_fine_id" id="void_sf_id">

                <div class="modal-body p-4 bg-white">

                    <div class="alert alert-danger py-2 small mb-3" style="border-radius: 10px;">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        This action cannot be undone. The fine will be marked as <b>voided</b> and recorded in the audit trail.
                    </div>

                    <div class="mb-3 p-3" style="background:#fef2f2; border-radius: 10px;">
                        <div class="small text-muted text-uppercase font-weight-bold mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em;">
                            Student
                        </div>
                        <div class="font-weight-bold text-dark" id="void_student">—</div>

                        <div class="small text-muted text-uppercase font-weight-bold mt-2 mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em;">
                            Fine Event
                        </div>
                        <div class="font-weight-bold text-dark" id="void_event">—</div>

                        <div class="small text-muted text-uppercase font-weight-bold mt-2 mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em;">
                            Penalty Amount
                        </div>
                        <div class="font-weight-bold text-danger" id="void_points">₱0.00</div>
                    </div>

                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-muted mb-1"
                               style="font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase;">
                            Reason for Removal <span class="text-danger">*</span>
                        </label>
                        <textarea name="void_reason" id="void_reason" class="form-control form-control-sm"
                                  rows="2" placeholder="e.g. Duplicate entry, wrong student, applied by mistake..."
                                  required style="resize: vertical;"></textarea>
                        <small class="text-muted" style="font-size: 0.75rem;">
                            This reason will be stored in the audit log.
                        </small>
                    </div>
                </div>

                <div class="modal-footer border-0 px-3 py-3 bg-light">
                    <button type="button" class="btn btn-link text-muted btn-sm font-weight-bold" data-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-danger btn-sm px-3 shadow-sm font-weight-bold">
                        <i class="fas fa-trash mr-1"></i> Remove Fine
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- LOGS MODAL -->
<div class="modal fade" id="logsModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header border-0 py-3 px-4"
                 style="background: linear-gradient(135deg, #64748b, #334155); color: #fff;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-history mr-2" style="font-size: 1.1rem;"></i>
                    <div>
                        <h6 class="modal-title font-weight-bold mb-0" style="color:#fff; font-size: 1rem;">
                            Activity Logs
                        </h6>
                        <small style="color: rgba(255,255,255,0.75); font-size: 0.78rem;">
                            Audit trail of student fine changes
                        </small>
                    </div>
                </div>
                <button type="button" class="close text-white ml-auto" data-dismiss="modal"
                        style="opacity: 0.9; font-size: 1.5rem; line-height: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body p-0 bg-white">

                <div class="px-4 pt-3 pb-2">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white border-right-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                        </div>
                        <input type="text" id="logsSearchInput" class="form-control border-left-0"
                               placeholder="Search by student ID, admin, or action..." autocomplete="off">
                    </div>
                </div>

                <div class="table-responsive" style="max-height: 420px; overflow-y: auto;">
                    <table class="table table-sm mb-0">
                        <thead class="bg-light small text-uppercase text-muted" style="position: sticky; top: 0; z-index: 5;">
                            <tr>
                                <th class="pl-4 py-2">When</th>
                                <th class="py-2">Action</th>
                                <th class="py-2">Student</th>
                                <th class="py-2">Admin</th>
                                <th class="py-2">Changes</th>
                            </tr>
                        </thead>
                        <tbody id="logsTableBody">
                            <?php if (!empty($recentLogs)): ?>
                                <?php foreach ($recentLogs as $log): ?>
                                    <?php
                                        $old = json_decode($log['old_values'] ?? '{}', true) ?: [];
                                        $new = json_decode($log['new_values'] ?? '{}', true) ?: [];
                                        $changeText = '';

                                        if ($log['action'] === 'created') {
                                            $changeText = 'Penalty: ₱' . number_format($new['required_points'] ?? 0, 2);
                                        } elseif ($log['action'] === 'edited') {
                                            $parts = [];
                                            if (($old['required_points'] ?? null) !== ($new['required_points'] ?? null)) {
                                                $parts[] = '₱' . number_format($old['required_points'] ?? 0, 2)
                                                         . ' → ₱' . number_format($new['required_points'] ?? 0, 2);
                                            }
                                            if (($old['status'] ?? null) !== ($new['status'] ?? null)) {
                                                $parts[] = ($old['status'] ?? '?') . ' → ' . ($new['status'] ?? '?');
                                            }
                                            if (($old['assigned_date'] ?? null) !== ($new['assigned_date'] ?? null)) {
                                                $parts[] = 'date: ' . ($new['assigned_date'] ?? '?');
                                            }
                                            $changeText = implode(' • ', $parts) ?: 'remarks updated';
                                        } elseif ($log['action'] === 'voided') {
                                            $reason = $new['void_reason'] ?? 'No reason provided';
                                            $changeText = 'Removed: ' . $reason;
                                        }

                                        $logSearch = strtolower(
                                            ($log['student_id'] ?? '') . ' ' .
                                            ($log['admin_username'] ?? '') . ' ' .
                                            ($log['action'] ?? '') . ' ' .
                                            $changeText
                                        );
                                    ?>
                                    <tr class="log-row" data-search="<?= esc($logSearch) ?>">
                                        <td class="pl-4 small text-muted font-weight-bold">
                                            <?= !empty($log['created_at']) ? date('M d, Y · h:i A', strtotime($log['created_at'])) : '—' ?>
                                        </td>
                                        <td>
                                            <span class="log-action-badge <?= esc($log['action']) ?>">
                                                <?= esc($log['action']) ?>
                                            </span>
                                        </td>
                                        <td class="small font-weight-bold text-dark">
                                            <?= esc($log['student_id'] ?? '—') ?>
                                        </td>
                                        <td class="small">
                                            <i class="fas fa-user-shield text-primary mr-1"></i>
                                            <?= esc($log['admin_username'] ?? 'Unknown') ?>
                                        </td>
                                        <td class="small text-muted font-weight-bold">
                                            <?= esc($changeText ?: '—') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="fas fa-history fa-3x mb-3" style="opacity: 0.2;"></i>
                                        <div class="font-weight-bold">No activity yet</div>
                                        <small>Actions will appear here as admins assign or edit fines.</small>
                                    </td>
                                </tr>
                            <?php endif; ?>

                            <tr id="logsNoResultsRow" style="display: none;">
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fas fa-search fa-2x mb-2" style="opacity: 0.3;"></i>
                                    <div class="font-weight-bold">No logs match your search.</div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>

            <div class="modal-footer bg-light border-0 py-2 px-4">
                <small class="text-muted mr-auto">
                    <i class="fas fa-info-circle mr-1"></i>
                    Showing last 100 activities
                </small>
                <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4 font-weight-bold"
                        data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// =====================================================
// 1. REAL-TIME SEARCH + HIGHLIGHT
// =====================================================
document.addEventListener("DOMContentLoaded", function () {
    const input = document.getElementById('studentSearchInput');
    const rows  = document.querySelectorAll('.student-row');
    const noRes = document.getElementById('noResultsRow');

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
                '<span class="sf-highlight">$1</span>'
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
                row.style.display = '';
                visible++;
                row.querySelectorAll('td').forEach((cell, idx) => {
                    if (idx < 4) highlightCell(cell, q);
                });
            } else {
                row.style.display = 'none';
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

        noRes.style.display = (visible === 0) ? '' : 'none';
    });
});

// =====================================================
// 2. LOGS SEARCH
// =====================================================
document.addEventListener("DOMContentLoaded", function () {
    const logInput = document.getElementById('logsSearchInput');
    const logRows  = document.querySelectorAll('.log-row');
    const logNoRes = document.getElementById('logsNoResultsRow');

    if (!logInput) return;

    logInput.addEventListener('input', function () {
        const q = this.value.toLowerCase().trim();
        let visible = 0;

        logRows.forEach(row => {
            const haystack = (row.getAttribute('data-search') || '').toLowerCase();
            if (haystack.includes(q)) {
                row.style.display = '';
                visible++;
            } else {
                row.style.display = 'none';
            }
        });

        if (logNoRes) {
            logNoRes.style.display = (visible === 0 && logRows.length > 0) ? '' : 'none';
        }
    });
});

// =====================================================
// 3. DATA FROM PHP
// =====================================================
const individualFines = <?= json_encode($allIndividualFines) ?>;
const allFineEvents   = <?= json_encode($fines) ?>;

// =====================================================
// 4. SHOW BREAKDOWN MODAL
// =====================================================
function showBreakdown(studentId, name) {
    document.getElementById('modalStudentName').innerText = name;
    const tbody = document.getElementById('breakdownTableBody');
    tbody.innerHTML = '';

    const studentFines = individualFines.filter(f =>
    f.student_id === studentId && f.status !== 'voided'
);

    if(studentFines.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center py-3">No history found.</td></tr>';
    }

    studentFines.forEach(f => {
        const date = new Date(f.assigned_date).toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
        const statusBadge = f.status === 'paid'
            ? '<span class="badge badge-success">Paid</span>'
            : '<span class="badge badge-warning">Unpaid</span>';

        const eventData  = allFineEvents.find(ev => ev.fine_id == f.fine_id) || {};
        const eventTotal = f.event_base_points || eventData.required_points || f.required_points;
        const eventType  = f.event_type || eventData.event_type || 'Whole Day';

        const isZero = parseFloat(f.required_points) === 0;

        tbody.innerHTML += `
            <tr style="background:#fff;" data-sf-id="${f.student_fine_id}">
                <td class="pl-4 font-weight-bold text-dark">${f.fine_name}</td>
                <td class="text-center text-danger font-weight-bold">₱${parseFloat(f.required_points).toFixed(2)}</td>
                <td class="small text-muted font-weight-bold">${date}</td>
                <td class="small">${statusBadge}<br><span class="text-secondary italic">${f.remarks || ''}</span></td>
                <td class="text-right pr-3">
                    <div class="d-inline-flex" style="gap: 6px;">
                        <button type="button" class="btn btn-outline-primary btn-edit-fine"
                            data-sf-id="${f.student_fine_id}"
                            data-student="${studentId} - ${name}"
                            data-event="${f.fine_name} (${eventType})"
                            data-event-total="${eventTotal}"
                            data-event-type="${eventType}"
                            data-date="${f.assigned_date}"
                            data-points="${f.required_points}"
                            data-status="${f.status}"
                            data-remarks="${(f.remarks || '').replace(/"/g, '&quot;')}">
                            <i class="fas fa-pen mr-1"></i> Edit
                        </button>
                        ${isZero ? `
                            <button type="button" class="btn btn-outline-danger btn-remove-fine"
                                data-sf-id="${f.student_fine_id}"
                                data-student="${studentId} - ${name}"
                                data-event="${f.fine_name}"
                                data-points="${f.required_points}">
                                <i class="fas fa-trash mr-1"></i> Remove
                            </button>
                        ` : ''}
                    </div>
                </td>
            </tr>`;
    });

    document.querySelectorAll('.btn-edit-fine').forEach(btn => {
        btn.addEventListener('click', function() {
            openEditModal(this.dataset);
        });
    });

    document.querySelectorAll('.btn-remove-fine').forEach(btn => {
        btn.addEventListener('click', function() {
            openVoidModal(this.dataset);
        });
    });

    $('#breakdownModal').modal('show');
}

// =====================================================
// 5. OPEN EDIT MODAL
// =====================================================
function openEditModal(data) {
    document.getElementById('edit_sf_id').value         = data.sfId;
    document.getElementById('edit_sf_student').value    = data.student;
    document.getElementById('edit_sf_event').value      = data.event;
    document.getElementById('edit_sf_date').value       = data.date;
    document.getElementById('edit_sf_points').value     = data.points;
    document.getElementById('edit_sf_status').value     = data.status;
    document.getElementById('edit_sf_event_total').value= data.eventTotal;
    document.getElementById('edit_sf_event_type').value = data.eventType;

    document.querySelectorAll('.edit-session-check').forEach(cb => cb.checked = false);

    const morningGroup   = document.getElementById('edit_morning_group');
    const afternoonGroup = document.getElementById('edit_afternoon_group');
    morningGroup.style.display   = 'block';
    afternoonGroup.style.display = 'block';

    if (data.eventType === 'Morning') {
        afternoonGroup.style.display = 'none';
    } else if (data.eventType === 'Afternoon') {
        morningGroup.style.display = 'none';
    }

    const remarksText = (data.remarks || '');
    const match = remarksText.match(/Missed:\s*([^.]+)\./);
    if (match) {
        const missedList = match[1].split(',').map(s => s.trim());
        document.querySelectorAll('.edit-session-check').forEach(cb => {
            if (missedList.includes(cb.value)) cb.checked = true;
        });
    }

    const cleanRemarks = remarksText.replace(/Missed:\s*[^.]+\.\s*/, '').trim();
    document.getElementById('edit_sf_remarks').value = cleanRemarks;

    recalcEditPenalty();

    $('#breakdownModal').modal('hide');
    setTimeout(() => {
        $('#editStudentFineModal').modal('show');
    }, 300);
}

// =====================================================
// 6. OPEN VOID MODAL
// =====================================================
function openVoidModal(data) {
    document.getElementById('void_sf_id').value      = data.sfId;
    document.getElementById('void_student').innerText = data.student;
    document.getElementById('void_event').innerText   = data.event;
    document.getElementById('void_points').innerText  = '₱' + parseFloat(data.points).toFixed(2);
    document.getElementById('void_reason').value      = '';

    $('#breakdownModal').modal('hide');
    setTimeout(() => {
        $('#voidFineModal').modal('show');
    }, 300);
}

// =====================================================
// 7. RECALCULATE PENALTY
// =====================================================
function recalcEditPenalty() {
    const eventType  = document.getElementById('edit_sf_event_type').value;
    const eventTotal = parseFloat(document.getElementById('edit_sf_event_total').value) || 0;

    let divisor = 4;
    if (eventType === 'Morning' || eventType === 'Afternoon') divisor = 2;

    const checkedCount = document.querySelectorAll('.edit-session-check:checked').length;
    const newPenalty   = (eventTotal / divisor) * checkedCount;

    document.getElementById('edit_sf_points').value = newPenalty.toFixed(2);
}

document.querySelectorAll('.edit-session-check').forEach(cb => {
    cb.addEventListener('change', recalcEditPenalty);
});
</script>

<?= view('layouts/footer') ?>