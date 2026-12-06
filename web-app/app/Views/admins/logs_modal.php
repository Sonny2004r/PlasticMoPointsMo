<div class="p-0">

    <!-- Search -->
    <div class="px-4 pt-3 pb-2">
        <div class="input-group input-group-sm">
            <div class="input-group-prepend">
                <span class="input-group-text bg-white border-right-0">
                    <i class="fas fa-search text-muted"></i>
                </span>
            </div>
            <input type="text"
                   id="logSearchInput"
                   class="form-control border-left-0"
                   placeholder="Search by username, description, or IP..."
                   autocomplete="off">
        </div>
    </div>

    <!-- Logs Table -->
    <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
        <table class="table table-hover mb-0" id="logTable">
            <thead style="position: sticky; top: 0; z-index: 5; background: #f8fafc;">
                <tr>
                    <th width="150" class="pl-4">Timestamp</th>
                    <th width="170">Action</th>
                    <th width="200">Admin</th>
                    <th>Description</th>
                    <th width="130">IP Address</th>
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
                            <td class="pl-4">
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

    <!-- Footer -->
    <div class="d-flex justify-content-between align-items-center px-4 py-3 bg-light border-top">
        <small class="text-muted">
            <i class="fas fa-info-circle mr-1"></i>
            Showing last 500 activities
        </small>
        <button type="button"
                class="btn btn-secondary btn-sm rounded-pill px-4 font-weight-bold"
                data-dismiss="modal">
            Close
        </button>
    </div>

</div>