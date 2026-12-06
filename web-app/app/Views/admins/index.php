<?= view('layouts/header', [
    'title' => 'Admin Management',
    'css'   => 'admins.css'
]) ?>

<?= view('layouts/navbar') ?>
<?= view('layouts/sidebar') ?>

<style>
    /* ============================================
       ADMIN TABLE — hover + clickable feel
       ============================================ */
    .ad-table-row {
        transition: background-color 0.2s, box-shadow 0.2s;
    }
    .ad-table-row:hover {
        background-color: #f0f7ff !important;
        box-shadow: inset 4px 0 0 #3b82f6;
    }

    /* ============================================
       SEARCH HIGHLIGHT
       ============================================ */
    .ad-highlight {
        background: #fef3c7;
        color: #78350f;
        padding: 0 3px;
        border-radius: 3px;
        font-weight: 700;
    }

    .ad-table-row.ad-hidden {
        display: none !important;
    }

    /* ============================================
       MODAL ANIMATIONS
       ============================================ */
    #createAdminModal .modal-content,
    #editAdminModal .modal-content,
    #logsModal .modal-content {
        animation: adFadeSlide 0.25s ease;
    }
    @keyframes adFadeSlide {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ============================================
       COMPACT ADMIN MODAL FORM
       ============================================ */
    .ad-modal-label {
        font-size: 0.7rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 4px;
        display: block;
    }
    .ad-modal-input {
        border-radius: 10px !important;
        border: 1px solid #e2e8f0 !important;
        font-size: 0.88rem !important;
        height: 40px !important;
        padding: 8px 12px !important;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .ad-modal-input:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
    }

    /* ============================================
       CUSTOM TOGGLE SWITCH
       ============================================ */
    .ad-toggle-switch {
        display: inline-flex;
        align-items: center;
        cursor: pointer;
        user-select: none;
        gap: 8px;
        position: relative;
    }
    .ad-toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
        position: absolute;
    }
    .ad-toggle-slider {
        position: relative;
        display: inline-block;
        width: 42px;
        height: 24px;
        background-color: #cbd5e1;
        border-radius: 24px;
        transition: background-color 0.3s;
        flex-shrink: 0;
    }
    .ad-toggle-slider::before {
        content: '';
        position: absolute;
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: #fff;
        border-radius: 50%;
        transition: transform 0.3s;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    .ad-toggle-switch input:checked + .ad-toggle-slider {
        background-color: #3b82f6;
    }
    .ad-toggle-switch input:checked + .ad-toggle-slider::before {
        transform: translateX(18px);
    }
    .ad-toggle-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: #64748b;
        transition: color 0.2s;
    }
    .ad-toggle-switch input:checked ~ .ad-toggle-label {
        color: #2563eb;
    }

    /* Requirement item states */
    .req-item,
    .create-req-item { transition: color 0.2s; }
    .req-item.met,
    .create-req-item.met { color: #059669 !important; }
    .req-item.met i,
    .create-req-item.met i { color: #059669; }
    .req-item.unmet,
    .create-req-item.unmet { color: #dc2626 !important; }

    /* Input error state */
    .ad-modal-input.input-error {
        border-color: #dc2626 !important;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1) !important;
    }

    /* Eye button hover */
    .password-eye-btn:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
    }

    /* Empty state */
    #adNoResultsRow td {
        background: #fafbfc;
    }

    /* Search input focus style */
    .ad-search .form-control:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
    }

    /* ============================================
       LOG BADGES
       ============================================ */
    .log-badge {
        font-size: 0.68rem;
        font-weight: 800;
        padding: 3px 10px;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        display: inline-block;
        white-space: nowrap;
    }
    .log-badge.login                  { background:#ecfdf5; color:#059669; }
    .log-badge.logout                 { background:#f1f5f9; color:#475569; }
    .log-badge.login_failed           { background:#fef2f2; color:#dc2626; }
    .log-badge.password_changed       { background:#eff6ff; color:#2563eb; }
    .log-badge.password_change_failed { background:#fef2f2; color:#dc2626; }
    .log-badge.admin_created          { background:#ecfdf5; color:#059669; }
    .log-badge.admin_updated          { background:#eff6ff; color:#2563eb; }
    .log-badge.admin_deactivated      { background:#fef2f2; color:#dc2626; }
    .log-badge.admin_activated        { background:#ecfdf5; color:#059669; }
    .log-badge.default                { background:#f1f5f9; color:#475569; }

    /* Log row hover */
    .log-row { transition: background-color 0.2s; }
    .log-row:hover { background-color: #f8fafc; }

    /* Log meta text */
    .log-meta { font-size: 0.72rem; color: #94a3b8; }
</style>

<div class="content-wrapper ad-page">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="h4 mb-0">Admin Management</h1>
            <p class="text-muted small mb-0">
                Manage administrator accounts and their roles.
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
                    <div class="ad-stat-card">
                        <div class="ad-stat-icon primary">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <div>
                            <div class="ad-stat-value"><?= count($admins) ?></div>
                            <div class="ad-stat-label">Total Admins</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6 mb-3">
                    <div class="ad-stat-card">
                        <div class="ad-stat-icon success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <div class="ad-stat-value">
                                <?= count(array_filter($admins, function ($a) {
                                    return $a['status'] == 'active';
                                })) ?>
                            </div>
                            <div class="ad-stat-label">Active</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6 mb-3">
                    <div class="ad-stat-card">
                        <div class="ad-stat-icon danger">
                            <i class="fas fa-user-slash"></i>
                        </div>
                        <div>
                            <div class="ad-stat-value">
                                <?= count(array_filter($admins, function ($a) {
                                    return $a['status'] == 'inactive';
                                })) ?>
                            </div>
                            <div class="ad-stat-label">Inactive</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6 mb-3">
                    <div class="ad-stat-card">
                        <div class="ad-stat-icon warning">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div>
                            <div class="ad-stat-value">
                                <?= count(array_filter($admins, function ($a) {
                                    return $a['role'] == 'super_admin';
                                })) ?>
                            </div>
                            <div class="ad-stat-label">Super Admins</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Admin List -->
            <div class="card">
                <div class="card-header ad-card-header">
                    <h3 class="card-title mb-0">Administrator List</h3>
                    <!-- ✅ Buttons moved back to the RIGHT side of the card header -->
                    <div class="ad-card-header-actions d-flex" style="gap: 8px;">
                        <button type="button"
                                class="btn btn-outline-secondary btn-sm rounded-pill px-3"
                                data-toggle="modal"
                                data-target="#logsModal">
                            <i class="fas fa-history mr-1"></i> View Logs
                        </button>
                        <button type="button"
                                class="btn btn-primary btn-sm rounded-pill px-3"
                                data-toggle="modal"
                                data-target="#createAdminModal">
                            <i class="fas fa-plus mr-1"></i> Add Admin
                        </button>
                    </div>
                </div>

                <div class="card-body">

                    <!-- Real-time search input -->
                    <div class="mb-3">
                        <div class="input-group ad-search">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white border-right-0"
                                      style="border-radius: 12px 0 0 12px;">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                            </div>
                            <input
                                type="text"
                                id="adSearchInput"
                                class="form-control border-left-0"
                                placeholder="Search by username, name, or role..."
                                value="<?= esc($search ?? '') ?>"
                                autocomplete="off"
                                style="border-radius: 0 12px 12px 0; height: 42px;">
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="adminTable">
                            <thead>
                                <tr>
                                    <th>Username</th>
                                    <th>Name</th>
                                    <th>Role</th>
                                    <th width="120">Status</th>
                                    <th width="220" class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="adminTableBody">
                                <?php foreach ($admins as $admin): ?>
                                    <?php
                                        $searchString = strtolower(esc(
                                            ($admin['username'] ?? '') . ' ' .
                                            ($admin['first_name'] ?? '') . ' ' .
                                            ($admin['middle_name'] ?? '') . ' ' .
                                            ($admin['last_name'] ?? '') . ' ' .
                                            ($admin['role'] ?? '') . ' ' .
                                            ($admin['status'] ?? '')
                                        ));
                                    ?>
                                    <tr class="ad-table-row"
                                        data-search="<?= $searchString ?>">
                                        <td>
                                            <strong><?= esc($admin['username']) ?></strong>
                                        </td>
                                        <td>
                                            <?= esc($admin['first_name']) ?>
                                            <?= esc($admin['last_name']) ?>
                                        </td>
                                        <td>
                                            <?php if ($admin['role'] == 'super_admin'): ?>
                                                <span class="badge badge-pill-info">
                                                    <i class="fas fa-shield-alt mr-1"></i>Super Admin
                                                </span>
                                            <?php else: ?>
                                                <span class="badge badge-pill-neutral">
                                                    <i class="fas fa-user mr-1"></i>Officer
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($admin['status'] == 'active'): ?>
                                                <span class="badge badge-pill-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge badge-pill-danger">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-right" style="white-space: nowrap;">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-primary btnQuickEdit"
                                                    data-id="<?= $admin['id'] ?>"
                                                    title="Edit admin">
                                                <i class="fas fa-edit mr-1"></i> Edit
                                            </button>

                                            <?php if ($admin['status'] == 'active'): ?>
                                                <a href="<?= base_url('admins/deactivate/' . $admin['id']) ?>"
                                                   class="btn btn-sm btn-outline-danger ml-1 btnDeactivate"
                                                   title="Deactivate admin">
                                                    <i class="fas fa-ban mr-1"></i> Deactivate
                                                </a>
                                            <?php else: ?>
                                                <a href="<?= base_url('admins/activate/' . $admin['id']) ?>"
                                                   class="btn btn-sm btn-outline-success ml-1 btnActivate"
                                                   title="Activate admin">
                                                    <i class="fas fa-check mr-1"></i> Activate
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                                <?php if (empty($admins)): ?>
                                <tr id="adEmptyRow">
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="fas fa-users-slash fa-3x mb-3" style="opacity: 0.3;"></i>
                                        <h6 class="font-weight-bold">No administrators found.</h6>
                                        <small>Click "Add Admin" to create one.</small>
                                    </td>
                                </tr>
                                <?php endif; ?>

                                <tr id="adNoResultsRow" style="display: none;">
                                    <td colspan="5" class="text-center py-5">
                                        <i class="fas fa-search fa-3x mb-3 text-muted" style="opacity: 0.3;"></i>
                                        <h6 class="text-muted font-weight-bold">No admins match your search.</h6>
                                        <small class="text-muted">Try searching by username, name, or role.</small>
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

<!-- CREATE ADMIN MODAL -->
<div class="modal fade" id="createAdminModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 620px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">

            <div class="modal-header border-0 py-3 px-4"
                 style="background: linear-gradient(135deg, #3b82f6, #2563eb); color: #fff;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-user-plus mr-2" style="font-size: 1.1rem;"></i>
                    <h6 class="modal-title font-weight-bold mb-0" style="color:#fff; font-size: 1rem;">
                        Add Administrator
                    </h6>
                </div>
                <button type="button" class="close text-white ml-auto" data-dismiss="modal"
                        style="opacity: 0.9; font-size: 1.5rem; line-height: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body p-0 bg-white" id="createAdminBody">
                <div class="text-center text-muted py-5">
                    <i class="fas fa-spinner fa-spin mr-1"></i> Loading...
                </div>
            </div>
        </div>
    </div>
</div>

<!-- EDIT ADMIN MODAL -->
<div class="modal fade" id="editAdminModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 620px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">

            <div class="modal-header border-0 py-3 px-4"
                 style="background: linear-gradient(135deg, #3b82f6, #2563eb); color: #fff;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-user-edit mr-2" style="font-size: 1.1rem;"></i>
                    <h6 class="modal-title font-weight-bold mb-0" style="color:#fff; font-size: 1rem;">
                        Edit Administrator
                    </h6>
                </div>
                <button type="button" class="close text-white ml-auto" data-dismiss="modal"
                        style="opacity: 0.9; font-size: 1.5rem; line-height: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body p-0 bg-white" id="editAdminBody">
                <div class="text-center text-muted py-5">
                    <i class="fas fa-spinner fa-spin mr-1"></i> Loading...
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================
     ACTIVITY LOGS MODAL
     ============================================ -->
<div class="modal fade" id="logsModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">

            <div class="modal-header border-0 py-3 px-4"
                 style="background: linear-gradient(135deg, #64748b, #334155); color: #fff;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-history mr-2" style="font-size: 1.2rem;"></i>
                    <div>
                        <h6 class="modal-title font-weight-bold mb-0" style="color:#fff; font-size: 1rem;">
                            Activity Logs
                        </h6>
                        <small style="color: rgba(255,255,255,0.75); font-size: 0.78rem;">
                            Audit trail of all admin actions
                        </small>
                    </div>
                </div>
                <button type="button" class="close text-white ml-auto" data-dismiss="modal"
                        style="opacity: 0.9; font-size: 1.5rem; line-height: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body p-0 bg-white" id="logsModalBody">
                <div class="text-center text-muted py-5">
                    <i class="fas fa-spinner fa-spin mr-1"></i> Loading logs...
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// ============================================
// 1. REAL-TIME SEARCH + HIGHLIGHT
// ============================================
document.addEventListener("DOMContentLoaded", function () {
    const input   = document.getElementById('adSearchInput');
    const rows    = document.querySelectorAll('.ad-table-row');
    const noRes   = document.getElementById('adNoResultsRow');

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
                '<span class="ad-highlight">$1</span>'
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
                row.classList.remove('ad-hidden');
                visible++;
                const cells = row.querySelectorAll('td');
                cells.forEach((cell, idx) => {
                    if (idx < 4) highlightCell(cell, q);
                });
            } else {
                row.classList.add('ad-hidden');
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
// 2. LAZY-LOAD CREATE MODAL
// ============================================
document.addEventListener("DOMContentLoaded", function () {
    $('#createAdminModal').on('show.bs.modal', function () {
        const body = document.getElementById('createAdminBody');
        if (!body.dataset.loaded) {
            body.innerHTML = '<div class="text-center text-muted py-5"><i class="fas fa-spinner fa-spin mr-1"></i> Loading...</div>';
            fetch("<?= base_url('admins/createModal') ?>", {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.text())
            .then(html => {
                body.innerHTML = html;
                body.dataset.loaded = 'true';
                setTimeout(initCreatePasswordSection, 50);
            })
            .catch(err => {
                console.error('Create modal error:', err);
                body.innerHTML = '<div class="text-center text-danger py-5">Failed to load form.</div>';
            });
        }
    });
});

// ============================================
// 3. EDIT BUTTON — Opens Edit Modal
// ============================================
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll('.btnQuickEdit').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id   = this.dataset.id;
            const body = document.getElementById('editAdminBody');

            body.innerHTML = '<div class="text-center text-muted py-5"><i class="fas fa-spinner fa-spin mr-1"></i> Loading...</div>';

            $('#editAdminModal').modal('show');

            fetch("<?= base_url('admins/editModal/') ?>/" + id, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => {
                if (!res.ok) throw new Error('HTTP ' + res.status);
                return res.text();
            })
            .then(html => {
                body.innerHTML = html;
                setTimeout(initPasswordSection, 50);
            })
            .catch(err => {
                console.error('Edit modal error:', err);
                body.innerHTML = '<div class="text-center text-danger py-5">Failed to load admin data.</div>';
            });
        });
    });
});

// ============================================
// 3b. VIEW LOGS — Lazy-load into modal
// ============================================
document.addEventListener("DOMContentLoaded", function () {
    $('#logsModal').on('show.bs.modal', function () {
        const body = document.getElementById('logsModalBody');
        body.innerHTML = '<div class="text-center text-muted py-5"><i class="fas fa-spinner fa-spin mr-1"></i> Loading logs...</div>';

        fetch("<?= base_url('admins/logsModal') ?>", {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => {
            if (!res.ok) throw new Error('HTTP ' + res.status);
            return res.text();
        })
        .then(html => {
            body.innerHTML = html;
            // Initialize log search after load
            setTimeout(initLogSearch, 50);
        })
        .catch(err => {
            console.error('Logs modal error:', err);
            body.innerHTML = '<div class="text-center text-danger py-5">Failed to load logs.</div>';
        });
    });
});

// ============================================
// 4. EDIT MODAL PASSWORD SECTION INITIALIZER
// ============================================
function initPasswordSection() {
    const toggleSection  = document.getElementById('togglePasswordSection');
    const fieldsSection  = document.getElementById('passwordFieldsSection');
    const currentInput   = document.getElementById('currentPassword');
    const passwordInput  = document.getElementById('editPassword');
    const confirmInput   = document.getElementById('editPasswordConfirm');
    const strengthBar    = document.getElementById('strengthBar');
    const strengthLabel  = document.getElementById('strengthLabel');
    const matchMsg       = document.getElementById('passwordMatchMsg');

    if (!toggleSection || !fieldsSection) {
        console.warn('[Edit Password Section] Elements not found');
        return;
    }

    console.log('[Edit Password Section] Initialized');

    toggleSection.addEventListener('change', function () {
        if (this.checked) {
            fieldsSection.style.display = 'block';
            currentInput.setAttribute('required', 'required');
            passwordInput.setAttribute('required', 'required');
            confirmInput.setAttribute('required', 'required');
            currentInput.focus();
        } else {
            fieldsSection.style.display = 'none';
            currentInput.removeAttribute('required');
            passwordInput.removeAttribute('required');
            confirmInput.removeAttribute('required');
            currentInput.value = '';
            passwordInput.value = '';
            confirmInput.value = '';
            updateStrength('');
            updateMatch();
            resetRequirements();
        }
    });

    fieldsSection.querySelectorAll('.password-eye-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const targetId = this.dataset.target;
            const input = document.getElementById(targetId);
            const icon  = this.querySelector('i');
            if (!input) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });

    function calcStrength(pwd) {
        if (!pwd) return { score: 0, label: '—', color: '#dc2626' };
        let score = 0;
        if (pwd.length >= 8)  score++;
        if (pwd.length >= 12) score++;
        if (/[A-Z]/.test(pwd)) score++;
        if (/[a-z]/.test(pwd)) score++;
        if (/[0-9]/.test(pwd)) score++;
        if (/[^A-Za-z0-9]/.test(pwd)) score++;

        if (score <= 2) return { score: 25,  label: 'Weak',        color: '#dc2626' };
        if (score <= 3) return { score: 50,  label: 'Fair',        color: '#f59e0b' };
        if (score <= 4) return { score: 75,  label: 'Strong',      color: '#3b82f6' };
        return            { score: 100, label: 'Very Strong', color: '#059669' };
    }

    function updateStrength(pwd) {
        const s = calcStrength(pwd);
        strengthBar.style.width = s.score + '%';
        strengthBar.style.background = s.color;
        strengthLabel.textContent = s.label;
        strengthLabel.style.color = s.color;
    }

    function setReq(name, met) {
        const el = document.querySelector('.req-item[data-req="' + name + '"]');
        if (!el) return;
        if (met) {
            el.classList.add('met');
            el.classList.remove('unmet');
            el.querySelector('i').className = 'fas fa-check-circle mr-1';
        } else {
            el.classList.remove('met');
            el.classList.add('unmet');
            el.querySelector('i').className = 'fas fa-times-circle mr-1';
        }
    }

    function resetRequirements() {
        document.querySelectorAll('.req-item').forEach(el => {
            el.classList.remove('met', 'unmet');
            el.querySelector('i').className = 'fas fa-circle mr-1';
            el.style.color = '#94a3b8';
        });
    }

    function updateMatch() {
        const pwd     = passwordInput.value;
        const confirm = confirmInput.value;

        if (!confirm) {
            matchMsg.textContent = '';
            matchMsg.className = 'd-block mt-1';
            confirmInput.classList.remove('input-error');
            return true;
        }

        if (pwd === confirm) {
            matchMsg.textContent = '✓ Passwords match';
            matchMsg.className = 'd-block mt-1 text-success font-weight-bold';
            matchMsg.style.fontSize = '0.75rem';
            confirmInput.classList.remove('input-error');
            return true;
        } else {
            matchMsg.textContent = '✗ Passwords do not match';
            matchMsg.className = 'd-block mt-1 text-danger font-weight-bold';
            matchMsg.style.fontSize = '0.75rem';
            confirmInput.classList.add('input-error');
            return false;
        }
    }

    function validateAll() {
        const current = currentInput.value;
        const pwd     = passwordInput.value;
        const confirm = confirmInput.value;

        if (!toggleSection.checked) return true;

        const checks = {
            current: current.trim().length > 0,
            length:  pwd.length >= 8,
            upper:   /[A-Z]/.test(pwd),
            lower:   /[a-z]/.test(pwd),
            number:  /[0-9]/.test(pwd),
            special: /[^A-Za-z0-9]/.test(pwd),
            match:   pwd !== '' && pwd === confirm
        };

        Object.keys(checks).forEach(k => setReq(k, checks[k]));
        return Object.values(checks).every(Boolean);
    }

    currentInput.addEventListener('input', function () {
        validateAll();
    });

    passwordInput.addEventListener('input', function () {
        updateStrength(this.value);
        validateAll();
        updateMatch();
    });

    confirmInput.addEventListener('input', function () {
        validateAll();
        updateMatch();
    });

    const form = document.getElementById('editAdminForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            if (!toggleSection.checked) return;

            if (!validateAll()) {
                e.preventDefault();
                e.stopPropagation();
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Password Requirements Not Met',
                        html: 'Please ensure all password requirements are satisfied before saving.',
                        confirmButtonColor: '#3b82f6',
                        confirmButtonText: 'Got it'
                    });
                } else {
                    alert('Please ensure all password requirements are met.');
                }
                return false;
            }
        });
    }
}

// ============================================
// 5. CREATE MODAL PASSWORD SECTION INITIALIZER
// ============================================
function initCreatePasswordSection() {
    const passwordInput = document.getElementById('createPassword');
    const confirmInput  = document.getElementById('createPasswordConfirm');
    const strengthBar   = document.getElementById('createStrengthBar');
    const strengthLabel = document.getElementById('createStrengthLabel');
    const matchMsg      = document.getElementById('createPasswordMatchMsg');

    if (!passwordInput || !confirmInput) {
        console.warn('[Create Password Section] Elements not found');
        return;
    }

    console.log('[Create Password Section] Initialized');

    document.querySelectorAll('#createPasswordFieldsSection .password-eye-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const targetId = this.dataset.target;
            const input = document.getElementById(targetId);
            const icon  = this.querySelector('i');
            if (!input) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });

    function calcStrength(pwd) {
        if (!pwd) return { score: 0, label: '—', color: '#dc2626' };
        let score = 0;
        if (pwd.length >= 8)  score++;
        if (pwd.length >= 12) score++;
        if (/[A-Z]/.test(pwd)) score++;
        if (/[a-z]/.test(pwd)) score++;
        if (/[0-9]/.test(pwd)) score++;
        if (/[^A-Za-z0-9]/.test(pwd)) score++;

        if (score <= 2) return { score: 25,  label: 'Weak',        color: '#dc2626' };
        if (score <= 3) return { score: 50,  label: 'Fair',        color: '#f59e0b' };
        if (score <= 4) return { score: 75,  label: 'Strong',      color: '#3b82f6' };
        return            { score: 100, label: 'Very Strong', color: '#059669' };
    }

    function updateStrength(pwd) {
        const s = calcStrength(pwd);
        strengthBar.style.width = s.score + '%';
        strengthBar.style.background = s.color;
        strengthLabel.textContent = s.label;
        strengthLabel.style.color = s.color;
    }

    function setReq(name, met) {
        const el = document.querySelector('.create-req-item[data-req="' + name + '"]');
        if (!el) return;
        if (met) {
            el.classList.add('met');
            el.classList.remove('unmet');
            el.querySelector('i').className = 'fas fa-check-circle mr-1';
        } else {
            el.classList.remove('met');
            el.classList.add('unmet');
            el.querySelector('i').className = 'fas fa-times-circle mr-1';
        }
    }

    function updateMatch() {
        const pwd     = passwordInput.value;
        const confirm = confirmInput.value;

        if (!confirm) {
            matchMsg.textContent = '';
            matchMsg.className = 'd-block mt-1';
            confirmInput.classList.remove('input-error');
            return true;
        }

        if (pwd === confirm) {
            matchMsg.textContent = '✓ Passwords match';
            matchMsg.className = 'd-block mt-1 text-success font-weight-bold';
            matchMsg.style.fontSize = '0.75rem';
            confirmInput.classList.remove('input-error');
            return true;
        } else {
            matchMsg.textContent = '✗ Passwords do not match';
            matchMsg.className = 'd-block mt-1 text-danger font-weight-bold';
            matchMsg.style.fontSize = '0.75rem';
            confirmInput.classList.add('input-error');
            return false;
        }
    }

    function validateAll() {
        const pwd     = passwordInput.value;
        const confirm = confirmInput.value;

        const checks = {
            length:  pwd.length >= 8,
            upper:   /[A-Z]/.test(pwd),
            lower:   /[a-z]/.test(pwd),
            number:  /[0-9]/.test(pwd),
            special: /[^A-Za-z0-9]/.test(pwd),
            match:   pwd !== '' && pwd === confirm
        };

        Object.keys(checks).forEach(k => setReq(k, checks[k]));
        return Object.values(checks).every(Boolean);
    }

    passwordInput.addEventListener('input', function () {
        updateStrength(this.value);
        validateAll();
        updateMatch();
    });

    confirmInput.addEventListener('input', function () {
        validateAll();
        updateMatch();
    });

    const form = document.getElementById('createAdminForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            if (!validateAll()) {
                e.preventDefault();
                e.stopPropagation();
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Password Requirements Not Met',
                        html: 'Please ensure all password requirements are satisfied before saving.',
                        confirmButtonColor: '#3b82f6',
                        confirmButtonText: 'Got it'
                    });
                } else {
                    alert('Please ensure all password requirements are met.');
                }
                return false;
            }
        });
    }
}

// ============================================
// 6. LOG SEARCH (inside the logs modal)
// ============================================
function initLogSearch() {
    const input = document.getElementById('logSearchInput');
    const rows  = document.querySelectorAll('.log-row');
    const noRes = document.getElementById('logNoResultsRow');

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
                '<span class="ad-highlight">$1</span>'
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
                row.querySelectorAll('td').forEach(cell => highlightCell(cell, q));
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
                row.style.display = '';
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
}

// ============================================
// 7. DEACTIVATE with SweetAlert
// ============================================
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll('.btnDeactivate').forEach(function (button) {
        button.onclick = function (e) {
            e.preventDefault();
            let url = this.href;

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Deactivate this admin?',
                    text: 'The admin account will be deactivated and they will no longer be able to log in.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, Deactivate'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = url;
                    }
                });
            } else {
                window.location.href = url;
            }
        };
    });

    // ============================================
    // 8. ACTIVATE with SweetAlert
    // ============================================
    document.querySelectorAll('.btnActivate').forEach(function (button) {
        button.onclick = function (e) {
            e.preventDefault();
            let url = this.href;

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Activate this admin?',
                    text: 'The admin account will be reactivated.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, Activate'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = url;
                    }
                });
            } else {
                window.location.href = url;
            }
        };
    });
});
</script>

<?= view('layouts/footer') ?>