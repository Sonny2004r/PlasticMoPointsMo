<?= view('layouts/header', [
    'title' => 'Activity Logs',
    'css'   => 'admins.css'
]) ?>

<?= view('layouts/navbar') ?>
<?= view('layouts/sidebar') ?>

<style>
    /* ============================================
       LOG TABLE
       ============================================ */
    .log-row {
        transition: background-color 0.2s;
    }
    .log-row:hover {
        background-color: #f8fafc;
    }

    /* ============================================
       ACTION BADGES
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
    .log-badge.login              { background:#ecfdf5; color:#059669; }
    .log-badge.logout             { background:#f1f5f9; color:#475569; }
    .log-badge.login_failed       { background:#fef2f2; color:#dc2626; }
    .log-badge.password_changed   { background:#eff6ff; color:#2563eb; }
    .log-badge.password_change_failed { background:#fef2f2; color:#dc2626; }
    .log-badge.admin_created      { background:#ecfdf5; color:#059669; }
    .log-badge.admin_updated      { background:#eff6ff; color:#2563eb; }
    .log-badge.admin_deactivated  { background:#fef2f2; color:#dc2626; }
    .log-badge.admin_activated    { background:#ecfdf5; color:#059669; }
    .log-badge.default            { background:#f1f5f9; color:#475569; }

    /* ============================================
       FILTER PILLS
       ============================================ */
    .log-filter-pill {
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.78rem;
        padding: 5px 14px;
        margin: 2px 4px 2px 0;
        transition: all 0.2s;
    }

    /* ============================================
       SEARCH HIGHLIGHT
       ============================================ */
    .log-highlight {
        background: #fef3c7;
        color: #78350f;
        padding: 0 3px;
        border-radius: 3px;
        font-weight: 700;
    }

    /* Metadata text */
    .log-meta {
        font-size: 0.72rem;
        color: #94a3b8;
    }
</style>

<div class="content-wrapper ad-page">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="h4 mb-0">Activity Logs</h1>
            <p class="text-muted small mb-0">
                Audit trail of every admin action in the system.
            </p>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <!-- Stats Card -->
            <div class="row mb-3">
                <div class="col-md-3 col-6 mb-2">
                    <div class="ad-stat-card">
                        <div class="ad-stat-icon primary">
                            <i class="fas fa-list-alt"></i>
                        </div>
                        <div>
                            <div class="ad-stat-value"><?= count($logs) ?></div>
                            <div class="ad-stat-label">Total Entries</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-2">
                    <div class="ad-stat-card">
                        <div class="ad-stat-icon success">
                            <i class="fas fa-sign-in-alt"></i>
                        </div>
                        <div>
                            <div class="ad-stat-value">
                                <?= count(array_filter($logs, function($l) { return $l['action'] === 'login'; })) ?>
                            </div>
                            <div class="ad-stat-label">Logins</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-2">
                    <div class="ad-stat-card">
                        <div class="ad-stat-icon danger">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div>
                            <div class="ad-stat-value">
                                <?= count(array_filter($logs, function($l) { return $l['action'] === 'login_failed' || $l['action'] === 'password_change_failed'; })) ?>
                            </div>
                            <div class="ad-stat-label">Failed Attempts</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-2">
                    <div class="ad-stat-card">
                        <div class="ad-stat-icon warning">
                            <i class="fas fa-lock"></i>
                        </div>
                        <div>
                            <div class="ad-stat-value">
                                <?= count(array_filter($logs, function($l) { return $l['action'] === 'password_changed'; })) ?>
                            </div>
                            <div class="ad-stat-label">Password Changes</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Card -->
            <div class="card shadow-sm border-0" style="border-radius: 16px; overflow: hidden;">

                <div class="card-header bg-white border-0 py-3 px-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 10px;">
                        <h3 class="card-title mb-0 font-weight-bold">
                            <i class="fas fa-history mr-1 text-primary"></i> System Activity Log
                        </h3>
                        <a href="<?= base_url('admins') ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                            <i class="fas fa-arrow-left mr-1"></i> Back to Admins
                        </a>
                    </div>
                </div>

                <div class="card-body">

                    <!-- Search + Filter -->
                    <div class="row mb-3">
                        <div class="col-md-5 mb-2">
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white border-right-0">
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                </div>
                                <input
                                    type="text"
                                    id="logSearchInput"
                                    class="form-control border-left-0"
                                    placeholder="Search by username, description, or IP..."
                                    value="<?= esc($search ?? '') ?>"
                                    autocomplete="off"
                                    style="height: 38px;">
                            </div>
                        </div>
                        <div class="col-md-7 mb-2 text-md-right">
                            <a href="<?= base_url('admins/logs') ?>"
                               class="log-filter-pill btn btn-sm <?= empty($filter) ? 'btn-primary' : 'btn-outline-secondary border-0' ?>">
                                All
                            </a>
                            <?php foreach ($actions as $a): ?>
                                <a href="<?= base_url('admins/logs?action=' . $a['action']) ?>"
                                   class="log-filter-pill btn btn-sm <?= $filter === $a['action'] ? 'btn-primary' : 'btn-outline-secondary border-0' ?>">
                                    <?= esc(str_replace('_', ' ', $a['action'])) ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="logTable">
                            <thead>
                                <tr>
                                    <th width="150">Timestamp</th>
                                    <th width="160">Action</th>
                                    <th>Admin</th>
                                    <th>Description</th>
                                    <th width="140">IP Address</th>
                                </tr>
                            </thead>
                            <tbody id="logTableBody">
                                <?php if (!empty($logs)): ?>
                                    <?php foreach ($logs as $log): ?>
                                        <?php
                                            $badgeClass = 'default';
                                            $knownActions = ['login','logout','login_failed','password_changed','password_change_failed',
                                                             'admin_created','admin_updated','admin_deactivated','admin_activated'];
                                            if (in_array($log['action'], $knownActions)) {
                                                $badgeClass = $log['action'];
                                            }

                                            $searchString = strtolower(esc(
                                                ($log['username'] ?? '') . ' ' .
                                                ($log['description'] ?? '') . ' ' .
                                                ($log['ip_address'] ?? '') . ' ' .
                                                ($log['action'] ?? '') . ' ' .
                                                ($log['target_username'] ?? '')
                                            ));
                                        ?>
                                        <tr class="log-row" data-search="<?= $searchString ?>">
                                            <td>
                                                <div class="font-weight-bold text-dark" style="font-size: 0.82rem;">
                                                    <?= !empty($log['created_at']) ? date('M d, Y', strtotime($log['created_at'])) : '—' ?>
                                                </div>
                                                <small class="text-muted">
                                                    <i class="far fa-clock mr-1"></i>
                                                    <?= !empty($log['created_at']) ? date('h:i:s A', strtotime($log['created_at'])) : '—' ?>
                                                </small>
                                            </td>
                                            <td>
                                                <span class="log-badge <?= esc($badgeClass) ?>">
                                                    <?= esc(str_replace('_', ' ', $log['action'])) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="font-weight-bold text-dark" style="font-size: 0.85rem;">
                                                    <i class="fas fa-user-shield text-primary mr-1"></i>
                                                    <?= esc($log['username'] ?? 'Unknown') ?>
                                                </div>
                                                <?php if (!empty($log['target_username']) && $log['target_username'] !== $log['username']): ?>
                                                    <small class="log-meta">
                                                        → target: <strong><?= esc($log['target_username']) ?></strong>
                                                    </small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="small text-dark" style="font-size: 0.85rem;">
                                                    <?= esc($log['description'] ?? '') ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge badge-light border text-muted font-weight-bold" style="font-size: 0.72rem;">
                                                    <?= esc($log['ip_address'] ?? '—') ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="fas fa-history fa-3x mb-3" style="opacity: 0.3;"></i>
                                            <h6 class="font-weight-bold">No activity recorded yet.</h6>
                                            <small>Login and admin actions will appear here.</small>
                                        </td>
                                    </tr>
                                <?php endif; ?>

                                <tr id="logNoResultsRow" style="display: none;">
                                    <td colspan="5" class="text-center py-5">
                                        <i class="fas fa-search fa-3x mb-3 text-muted" style="opacity: 0.3;"></i>
                                        <h6 class="text-muted font-weight-bold">No activity matches your search.</h6>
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

<script>
// ============================================
// REAL-TIME SEARCH + HIGHLIGHT
// ============================================
document.addEventListener("DOMContentLoaded", function () {
    const input   = document.getElementById('logSearchInput');
    const rows    = document.querySelectorAll('.log-row');
    const noRes   = document.getElementById('logNoResultsRow');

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
                '<span class="log-highlight">$1</span>'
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
});
</script>

<?= view('layouts/footer') ?>