<?= view('layouts/header', [
    'title' => 'Fine Management',
    'css'   => 'fines.css'
]) ?>

<?= view('layouts/navbar') ?>
<?= view('layouts/sidebar') ?>

<style>
    /* ============================================
       SMOOTH REAL-TIME SEARCH + HOVER
       ============================================ */
    .fn-table-row {
        cursor: pointer;
        transition: background-color 0.2s, box-shadow 0.2s;
    }
    .fn-table-row:hover {
        background-color: #f0f7ff !important;
        box-shadow: inset 4px 0 0 #3b82f6;
    }

    /* HIGHLIGHT MATCHED SEARCH TEXT */
    .fn-highlight {
        background: #fef3c7;
        color: #78350f;
        padding: 0 3px;
        border-radius: 3px;
        font-weight: 700;
    }

    .fn-hidden {
        display: none !important;
    }

    /* Smooth view modal */
    #viewFineModal .modal-content { animation: fnSlideUp 0.25s ease; }
    @keyframes fnSlideUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* View modal compact styles */
    .fn-view-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 8px 0;
        border-bottom: 1px dashed #f1f5f9;
    }
    .fn-view-row:last-child { border-bottom: none; }
    .fn-view-label {
        font-size: 0.78rem;
        font-weight: 600;
        color: #64748b;
        flex-shrink: 0;
    }
    .fn-view-value {
        font-size: 0.88rem;
        font-weight: 700;
        color: #0f172a;
        text-align: right;
        margin-left: 16px;
        word-break: break-word;
    }
    .fn-view-section {
        font-size: 0.7rem;
        font-weight: 800;
        color: #3b82f6;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin: 14px 0 6px 0;
        padding-bottom: 4px;
        border-bottom: 1px solid #eff6ff;
    }
    .fn-view-section:first-child { margin-top: 0; }

    .fn-view-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.2rem;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3);
    }
</style>

<div class="content-wrapper fine-page">
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="h4 mb-0">Fine Management</h1>
            <p class="text-muted small mb-0">Manage events and the corresponding total fine amounts.</p>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <!-- Statistics -->
            <div class="row">
                <div class="col-lg-3 col-6 mb-3">
                    <div class="fine-stat-card">
                        <div class="fine-stat-icon primary"><i class="fas fa-layer-group"></i></div>
                        <div>
                            <div class="fine-stat-value"><?= count($fines) ?></div>
                            <div class="fine-stat-label">Total Fine Events</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6 mb-3">
                    <div class="fine-stat-card">
                        <div class="fine-stat-icon success"><i class="fas fa-toggle-on"></i></div>
                        <div>
                            <div class="fine-stat-value">
                                <?= count(array_filter($fines, function($f){ return $f['status'] == 'active'; })) ?>
                            </div>
                            <div class="fine-stat-label">Active Events</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6 mb-3">
                    <div class="fine-stat-card">
                        <div class="fine-stat-icon danger"><i class="fas fa-toggle-off"></i></div>
                        <div>
                            <div class="fine-stat-value">
                                <?= count(array_filter($fines, function($f){ return $f['status'] != 'active'; })) ?>
                            </div>
                            <div class="fine-stat-label">Inactive Events</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6 mb-3">
                    <div class="fine-stat-card">
                        <div class="fine-stat-icon warning"><i class="fas fa-money-bill-wave"></i></div>
                        <div>
                            <div class="fine-stat-value">₱<?= number_format(array_sum(array_column($fines,'required_points')), 0) ?></div>
                            <div class="fine-stat-label">Total Fine Value</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Card -->
            <div class="card">
                <div class="card-header fine-card-header">
                    <h3 class="card-title mb-0">Fine Event List</h3>
                    <div class="fine-card-header-actions">
                        <button type="button"
                                class="btn btn-primary btn-sm px-3 shadow-sm"
                                style="border-radius:8px;"
                                data-toggle="modal"
                                data-target="#createFineModal">
                            <i class="fas fa-plus mr-1"></i> Add New Fine
                        </button>
                    </div>
                </div>

                <div class="card-body">

                    <!-- SEARCH BAR -->
                    <div class="input-group mb-3" style="max-width: 420px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white border-right-0" style="border-radius: 12px 0 0 12px;">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                        </div>
                        <input type="text"
                               id="fineSearchInput"
                               class="form-control border-left-0"
                               placeholder="Search event name or date..."
                               autocomplete="off"
                               style="border-radius: 0 12px 12px 0; height: 44px;">
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="finesTable">
                            <thead>
                                <tr>
                                    <th width="60">ID</th>
                                    <th>Event Name</th>
                                    <th>Duration</th>
                                    <th width="150">Total Fine</th>
                                    <th width="100">Status</th>
                                    <th width="80" class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="finesTableBody">
                                <?php if (!empty($fines)): ?>
                                    <?php foreach($fines as $fine): ?>
                                        <?php
                                            // Build search string
                                            $searchString = strtolower(esc(
                                                ($fine['fine_id'] ?? '') . ' ' .
                                                ($fine['fine_name'] ?? '') . ' ' .
                                                ($fine['event_date'] ?? '') . ' ' .
                                                ($fine['event_type'] ?? '') . ' ' .
                                                ($fine['status'] ?? '') . ' ' .
                                                ($fine['required_points'] ?? '')
                                            ));

                                            // Prepare JSON for View Modal
                                            $rowData = [
                                                'fine_id'         => $fine['fine_id'] ?? '',
                                                'fine_name'       => $fine['fine_name'] ?? '',
                                                'event_date'      => !empty($fine['event_date']) ? date('F d, Y', strtotime($fine['event_date'])) : 'No date set',
                                                'event_type'      => $fine['event_type'] ?? 'Whole Day',
                                                'required_points' => $fine['required_points'] ?? 0,
                                                'status'          => $fine['status'] ?? 'active',
                                            ];
                                        ?>
                                        <tr class="fn-table-row"
                                            data-search="<?= $searchString ?>"
                                            data-row='<?= htmlspecialchars(json_encode($rowData), ENT_QUOTES, "UTF-8") ?>'
                                            onclick="openFineViewModal(this)">
                                            <td class="text-muted small"><?= esc($fine['fine_id']) ?></td>
                                            <td>
                                                <strong><?= esc($fine['fine_name']) ?></strong><br>
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar-alt mr-1"></i>
                                                    <?= !empty($fine['event_date']) ? date('F d, Y', strtotime($fine['event_date'])) : 'No date set' ?>
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge badge-info shadow-sm px-2 py-1">
                                                    <i class="fas fa-clock mr-1"></i> <?= esc($fine['event_type'] ?? 'Whole Day') ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-pill-neutral" style="color:#2d3436; font-weight:800;">
                                                    ₱<?= number_format($fine['required_points'], 2) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if($fine['status']=="active"): ?>
                                                    <span class="badge badge-pill-success">Active</span>
                                                <?php else: ?>
                                                    <span class="badge badge-pill-danger">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-right" onclick="event.stopPropagation();">
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-secondary edit-fine-btn"
                                                        data-id="<?= $fine['fine_id'] ?>"
                                                        data-name="<?= esc($fine['fine_name']) ?>"
                                                        data-type="<?= esc($fine['event_type']) ?>"
                                                        data-points="<?= $fine['required_points'] ?>"
                                                        data-date="<?= esc($fine['event_date'] ?? '') ?>"
                                                        data-status="<?= $fine['status'] ?>">
                                                    <i class="fas fa-pen"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr id="noDataRow">
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="fas fa-inbox fa-3x mb-3" style="opacity: 0.2;"></i>
                                            <div class="font-weight-bold">No fine events yet.</div>
                                            <small>Click "Add New Fine" to get started.</small>
                                        </td>
                                    </tr>
                                <?php endif; ?>

                                <tr id="noResultsRow" style="display: none;">
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-search fa-3x mb-3 text-muted" style="opacity: 0.3;"></i>
                                        <h6 class="text-muted font-weight-bold">No events match your search.</h6>
                                        <small class="text-muted">Try searching by event name, date, or status.</small>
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
     VIEW FINE MODAL (compact)
     ============================================ -->
<div class="modal fade" id="viewFineModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 500px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">

            <div class="modal-header border-0 py-3 px-4"
                 style="background: linear-gradient(135deg, #3b82f6, #2563eb); color: #fff;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-file-invoice mr-2" style="font-size: 1.1rem;"></i>
                    <h6 class="modal-title font-weight-bold mb-0" style="color:#fff; font-size: 1rem;">
                        Fine Event Details
                    </h6>
                </div>
                <button type="button" class="close text-white ml-auto" data-dismiss="modal"
                        style="opacity: 0.9; font-size: 1.5rem; line-height: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body p-0 bg-white">

                <!-- Icon + name -->
                <div class="d-flex align-items-center px-4 py-3"
                     style="background:#f8fafc; border-bottom:1px solid #f1f5f9;">
                    <div class="fn-view-icon mr-3">
                        <i class="fas fa-money-bill-wave" id="fnv_icon"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="font-weight-bold text-dark" style="font-size: 1rem;" id="fnv_name">—</div>
                        <small class="text-muted font-weight-bold" id="fnv_id">—</small>
                        <div id="fnv_status">—</div>
                    </div>
                </div>

                <!-- Details -->
                <div class="px-4 py-3">

                    <div class="fn-view-section">Event Details</div>

                    <div class="fn-view-row">
                        <span class="fn-view-label">Event Date</span>
                        <span class="fn-view-value" id="fnv_date">—</span>
                    </div>
                    <div class="fn-view-row">
                        <span class="fn-view-label">Duration</span>
                        <span class="fn-view-value" id="fnv_type">—</span>
                    </div>

                    <div class="fn-view-section">Penalty</div>

                    <div class="fn-view-row">
                        <span class="fn-view-label">Total Fine</span>
                        <span class="fn-view-value text-primary" id="fnv_points">—</span>
                    </div>
                    <div class="fn-view-row">
                        <span class="fn-view-label">Per Session</span>
                        <span class="fn-view-value text-success" id="fnv_per_session">—</span>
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

<!-- Modal Includes -->
<?= view('fines/create_modal') ?>
<?= view('fines/edit_modal') ?>

<script>
// ============================================
// REAL-TIME SEARCH + HIGHLIGHT
// ============================================
document.addEventListener("DOMContentLoaded", function () {
    const input = document.getElementById('fineSearchInput');
    const rows  = document.querySelectorAll('.fn-table-row');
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
                '<span class="fn-highlight">$1</span>'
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
                row.classList.remove('fn-hidden');
                visible++;
                row.querySelectorAll('td').forEach((cell, idx) => {
                    if (idx < 5) highlightCell(cell, q);
                });
            } else {
                row.classList.add('fn-hidden');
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

// ============================================
// VIEW FINE MODAL
// ============================================
function openFineViewModal(row) {
    const data = JSON.parse(row.getAttribute('data-row'));

    const statusMap = {
        active:   '<span class="badge badge-pill-success mt-1">Active</span>',
        inactive: '<span class="badge badge-pill-danger mt-1">Inactive</span>'
    };

    document.getElementById('fnv_name').textContent = data.fine_name || '—';
    document.getElementById('fnv_id').textContent   = 'Fine ID: #' + (data.fine_id || '—');
    document.getElementById('fnv_status').innerHTML = statusMap[data.status] || statusMap.active;
    document.getElementById('fnv_date').textContent = data.event_date || 'No date set';
    document.getElementById('fnv_type').textContent = data.event_type || '—';
    document.getElementById('fnv_points').textContent = '₱' + parseFloat(data.required_points || 0).toFixed(2);

    // Compute per-session rate
    let divisor = 4;
    if (data.event_type === 'Morning' || data.event_type === 'Afternoon') divisor = 2;
    const perSession = (parseFloat(data.required_points || 0) / divisor);
    document.getElementById('fnv_per_session').textContent = '₱' + perSession.toFixed(2) + ' (' + divisor + ' sessions)';

    // Icon based on status
    const icon = document.getElementById('fnv_icon');
    icon.className = data.status === 'active' ? 'fas fa-money-bill-wave' : 'fas fa-toggle-off';

    $('#viewFineModal').modal('show');
}

// ============================================
// OPEN EDIT MODAL
// ============================================
document.addEventListener("DOMContentLoaded", function() {
    const editBtns = document.querySelectorAll('.edit-fine-btn');

    editBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('edit_fine_id').value          = this.getAttribute('data-id');
            document.getElementById('edit_fine_name').value        = this.getAttribute('data-name');
            document.getElementById('edit_event_type').value       = this.getAttribute('data-type');
            document.getElementById('edit_required_points').value  = this.getAttribute('data-points');
            document.getElementById('edit_event_date').value       = this.getAttribute('data-date');
            document.getElementById('edit_status').value           = this.getAttribute('data-status');

            $('#editFineModal').modal('show');
        });
    });
});
</script>

<?= view('layouts/footer') ?>