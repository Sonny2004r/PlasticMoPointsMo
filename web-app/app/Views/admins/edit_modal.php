<div class="p-4">

    <form action="<?= base_url('admins/update/' . $admin['id']) ?>" method="post" id="editAdminForm">

        <!-- Info Banner -->
        <div class="mb-3 px-3 py-2 d-flex align-items-start"
             style="background:#eff6ff; border-left:3px solid #3b82f6; border-radius:8px;">
            <i class="fas fa-user-circle text-primary mr-2" style="font-size: 1.3rem; margin-top: 2px;"></i>
            <div>
                <div class="font-weight-bold text-dark" style="font-size: 0.9rem;">
                    <?= esc($admin['first_name']) ?> <?= esc($admin['last_name']) ?>
                </div>
                <small class="text-muted">@<?= esc($admin['username']) ?> · ID: #<?= esc($admin['id']) ?></small>
            </div>
        </div>

        <!-- Name row -->
        <div class="row">
            <div class="col-md-4 mb-2">
                <label class="ad-modal-label">First Name <span class="text-danger">*</span></label>
                <input type="text"
                       name="first_name"
                       class="form-control ad-modal-input"
                       value="<?= esc($admin['first_name']) ?>"
                       required>
            </div>
            <div class="col-md-4 mb-2">
                <label class="ad-modal-label">Middle Name</label>
                <input type="text"
                       name="middle_name"
                       class="form-control ad-modal-input"
                       value="<?= esc($admin['middle_name']) ?>">
            </div>
            <div class="col-md-4 mb-2">
                <label class="ad-modal-label">Last Name <span class="text-danger">*</span></label>
                <input type="text"
                       name="last_name"
                       class="form-control ad-modal-input"
                       value="<?= esc($admin['last_name']) ?>"
                       required>
            </div>
        </div>

        <!-- Role -->
        <div class="mb-3">
            <label class="ad-modal-label">Role <span class="text-danger">*</span></label>
            <select name="role" class="form-control ad-modal-input" required>
                <option value="officer" <?= $admin['role'] == 'officer' ? 'selected' : '' ?>>Officer</option>
                <option value="super_admin" <?= $admin['role'] == 'super_admin' ? 'selected' : '' ?>>Super Administrator</option>
            </select>
        </div>

        <!-- ============================================
             PASSWORD SECTION (COLLAPSIBLE)
             ============================================ -->
        <div class="mb-3 p-3"
             style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px;">

            <div class="d-flex align-items-center justify-content-between mb-2">
                <div>
                    <div class="ad-modal-label mb-0" style="color:#1e293b;">
                        <i class="fas fa-lock mr-1 text-warning"></i> Change Password
                    </div>
                    <small class="text-muted" style="font-size: 0.72rem;">
                        Leave blank to keep the current password.
                    </small>
                </div>

                <label class="ad-toggle-switch" style="margin: 0;">
                    <input type="checkbox" id="togglePasswordSection">
                    <span class="ad-toggle-slider"></span>
                    <span class="ad-toggle-label">Enable</span>
                </label>
            </div>

            <!-- Password fields (hidden until toggle) -->
            <div id="passwordFieldsSection" style="display:none;">

                <!-- ⚠️ SECURITY BANNER -->
                <div class="mb-2 px-3 py-2 d-flex align-items-start"
                     style="background:#fffbeb; border-left:3px solid #f59e0b; border-radius:8px;">
                    <i class="fas fa-shield-alt text-warning mr-2" style="margin-top:2px;"></i>
                    <small class="text-muted" style="font-size: 0.75rem; line-height: 1.4;">
                        For security, enter your <b>current password</b> to confirm this change.
                    </small>
                </div>

                <!-- CURRENT PASSWORD (verification) -->
                <div class="mb-2">
                    <label class="ad-modal-label">
                        Current Password <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <input type="password"
                               name="current_password"
                               id="currentPassword"
                               class="form-control ad-modal-input"
                               placeholder="Enter your current password"
                               autocomplete="current-password"
                               style="border-radius: 10px 0 0 10px !important;">
                        <div class="input-group-append">
                            <button type="button"
                                    class="btn btn-outline-secondary password-eye-btn"
                                    data-target="currentPassword"
                                    tabindex="-1"
                                    title="Show/Hide password"
                                    style="border-radius: 0 10px 10px 0 !important; height: 40px; border-color: #e2e8f0;">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <small id="currentPasswordMsg" class="d-block mt-1" style="font-size: 0.75rem;"></small>
                </div>

                <!-- Divider -->
                <div class="my-3" style="border-top: 1px dashed #cbd5e1;"></div>

                <!-- NEW PASSWORD -->
                <div class="mb-2">
                    <label class="ad-modal-label">New Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password"
                               name="password"
                               id="editPassword"
                               class="form-control ad-modal-input"
                               placeholder="Enter new password"
                               autocomplete="new-password"
                               style="border-radius: 10px 0 0 10px !important;">
                        <div class="input-group-append">
                            <button type="button"
                                    class="btn btn-outline-secondary password-eye-btn"
                                    data-target="editPassword"
                                    tabindex="-1"
                                    title="Show/Hide password"
                                    style="border-radius: 0 10px 10px 0 !important; height: 40px; border-color: #e2e8f0;">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- CONFIRM NEW PASSWORD -->
                <div class="mb-2">
                    <label class="ad-modal-label">Confirm New Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password"
                               name="password_confirm"
                               id="editPasswordConfirm"
                               class="form-control ad-modal-input"
                               placeholder="Re-enter new password"
                               autocomplete="new-password"
                               style="border-radius: 10px 0 0 10px !important;">
                        <div class="input-group-append">
                            <button type="button"
                                    class="btn btn-outline-secondary password-eye-btn"
                                    data-target="editPasswordConfirm"
                                    tabindex="-1"
                                    title="Show/Hide password"
                                    style="border-radius: 0 10px 10px 0 !important; height: 40px; border-color: #e2e8f0;">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <small id="passwordMatchMsg" class="d-block mt-1" style="font-size: 0.75rem;"></small>
                </div>

                <!-- Strength Meter -->
                <div class="mt-2 mb-2">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <small class="text-muted font-weight-bold" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.05em;">
                            Password Strength
                        </small>
                        <small id="strengthLabel" class="font-weight-bold" style="font-size: 0.75rem;">—</small>
                    </div>
                    <div style="height: 6px; background:#e2e8f0; border-radius: 20px; overflow: hidden;">
                        <div id="strengthBar"
                             style="height: 100%; width: 0%; background:#dc2626; transition: all 0.3s ease; border-radius: 20px;">
                        </div>
                    </div>
                </div>

                <!-- Requirements Checklist -->
                <div class="p-2 mt-2" style="background:#fff; border-radius: 8px; border:1px solid #f1f5f9;">
                    <div class="ad-modal-label mb-1" style="font-size: 0.65rem;">Password Requirements</div>
                    <div class="row" style="row-gap: 4px;">
                        <div class="col-6">
                            <small class="req-item d-block" data-req="current" style="font-size: 0.72rem; color:#94a3b8;">
                                <i class="fas fa-circle mr-1" style="font-size: 0.5rem;"></i> Current password entered
                            </small>
                        </div>
                        <div class="col-6">
                            <small class="req-item d-block" data-req="length" style="font-size: 0.72rem; color:#94a3b8;">
                                <i class="fas fa-circle mr-1" style="font-size: 0.5rem;"></i> At least 8 characters
                            </small>
                        </div>
                        <div class="col-6">
                            <small class="req-item d-block" data-req="upper" style="font-size: 0.72rem; color:#94a3b8;">
                                <i class="fas fa-circle mr-1" style="font-size: 0.5rem;"></i> 1 uppercase letter
                            </small>
                        </div>
                        <div class="col-6">
                            <small class="req-item d-block" data-req="lower" style="font-size: 0.72rem; color:#94a3b8;">
                                <i class="fas fa-circle mr-1" style="font-size: 0.5rem;"></i> 1 lowercase letter
                            </small>
                        </div>
                        <div class="col-6">
                            <small class="req-item d-block" data-req="number" style="font-size: 0.72rem; color:#94a3b8;">
                                <i class="fas fa-circle mr-1" style="font-size: 0.5rem;"></i> 1 number
                            </small>
                        </div>
                        <div class="col-6">
                            <small class="req-item d-block" data-req="special" style="font-size: 0.72rem; color:#94a3b8;">
                                <i class="fas fa-circle mr-1" style="font-size: 0.5rem;"></i> 1 special character
                            </small>
                        </div>
                        <div class="col-6">
                            <small class="req-item d-block" data-req="match" style="font-size: 0.72rem; color:#94a3b8;">
                                <i class="fas fa-circle mr-1" style="font-size: 0.5rem;"></i> Passwords match
                            </small>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Footer -->
        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
            <button type="button" class="btn btn-link text-muted btn-sm font-weight-bold" data-dismiss="modal">
                Cancel
            </button>
            <button type="submit" class="btn btn-primary btn-sm px-4 shadow-sm font-weight-bold" id="editSubmitBtn">
                <i class="fas fa-save mr-1"></i> Save Changes
            </button>
        </div>

    </form>
</div>