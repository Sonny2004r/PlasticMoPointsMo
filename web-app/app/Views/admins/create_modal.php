<div class="p-4">

    <form action="<?= base_url('admins/store') ?>" method="post" id="createAdminForm">

        <!-- Username row -->
        <div class="row">
            <div class="col-md-6 mb-2">
                <label class="ad-modal-label">Username <span class="text-danger">*</span></label>
                <input type="text"
                       name="username"
                       class="form-control ad-modal-input"
                       placeholder="e.g. jdoe"
                       value="<?= old('username') ?>"
                       autocomplete="off"
                       required>
            </div>
            <div class="col-md-6 mb-2">
                <label class="ad-modal-label">Role <span class="text-danger">*</span></label>
                <select name="role" class="form-control ad-modal-input" required>
                    <option value="officer" <?= old('role') == 'officer' ? 'selected' : '' ?>>Officer</option>
                    <option value="super_admin" <?= old('role') == 'super_admin' ? 'selected' : '' ?>>Super Administrator</option>
                </select>
            </div>
        </div>

        <!-- Name row -->
        <div class="row">
            <div class="col-md-4 mb-2">
                <label class="ad-modal-label">First Name <span class="text-danger">*</span></label>
                <input type="text"
                       name="first_name"
                       class="form-control ad-modal-input"
                       value="<?= old('first_name') ?>"
                       placeholder="First name"
                       required>
            </div>
            <div class="col-md-4 mb-2">
                <label class="ad-modal-label">Middle Name</label>
                <input type="text"
                       name="middle_name"
                       class="form-control ad-modal-input"
                       value="<?= old('middle_name') ?>"
                       placeholder="Middle name (optional)">
            </div>
            <div class="col-md-4 mb-2">
                <label class="ad-modal-label">Last Name <span class="text-danger">*</span></label>
                <input type="text"
                       name="last_name"
                       class="form-control ad-modal-input"
                       value="<?= old('last_name') ?>"
                       placeholder="Last name"
                       required>
            </div>
        </div>

        <!-- Role hint -->
        <div class="mb-3">
            <small class="text-muted d-block" style="font-size: 0.75rem;">
                <i class="fas fa-info-circle mr-1"></i>
                Super Admins have full access; Officers have limited permissions.
            </small>
        </div>

        <!-- ============================================
             PASSWORD SECTION
             ============================================ -->
        <div class="mb-3 p-3"
             style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px;">

            <div class="d-flex align-items-center justify-content-between mb-2">
                <div>
                    <div class="ad-modal-label mb-0" style="color:#1e293b;">
                        <i class="fas fa-key mr-1 text-warning"></i> Account Password
                    </div>
                    <small class="text-muted" style="font-size: 0.72rem;">
                        Create a strong, secure password for this admin.
                    </small>
                </div>
            </div>

            <div id="createPasswordFieldsSection">

                <!-- ⚠️ SECURITY BANNER -->
                <div class="mb-2 px-3 py-2 d-flex align-items-start"
                     style="background:#fffbeb; border-left:3px solid #f59e0b; border-radius:8px;">
                    <i class="fas fa-shield-alt text-warning mr-2" style="margin-top:2px;"></i>
                    <small class="text-muted" style="font-size: 0.75rem; line-height: 1.4;">
                        The password must meet all requirements below. Share the credentials securely with the new admin.
                    </small>
                </div>

                <!-- PASSWORD -->
                <div class="mb-2">
                    <label class="ad-modal-label">Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password"
                               name="password"
                               id="createPassword"
                               class="form-control ad-modal-input"
                               placeholder="Enter password"
                               autocomplete="new-password"
                               style="border-radius: 10px 0 0 10px !important;">
                        <div class="input-group-append">
                            <button type="button"
                                    class="btn btn-outline-secondary password-eye-btn"
                                    data-target="createPassword"
                                    tabindex="-1"
                                    title="Show/Hide password"
                                    style="border-radius: 0 10px 10px 0 !important; height: 40px; border-color: #e2e8f0;">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- CONFIRM PASSWORD -->
                <div class="mb-2">
                    <label class="ad-modal-label">Confirm Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password"
                               name="password_confirm"
                               id="createPasswordConfirm"
                               class="form-control ad-modal-input"
                               placeholder="Re-enter password"
                               autocomplete="new-password"
                               style="border-radius: 10px 0 0 10px !important;">
                        <div class="input-group-append">
                            <button type="button"
                                    class="btn btn-outline-secondary password-eye-btn"
                                    data-target="createPasswordConfirm"
                                    tabindex="-1"
                                    title="Show/Hide password"
                                    style="border-radius: 0 10px 10px 0 !important; height: 40px; border-color: #e2e8f0;">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <small id="createPasswordMatchMsg" class="d-block mt-1" style="font-size: 0.75rem;"></small>
                </div>

                <!-- Strength Meter -->
                <div class="mt-2 mb-2">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <small class="text-muted font-weight-bold" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.05em;">
                            Password Strength
                        </small>
                        <small id="createStrengthLabel" class="font-weight-bold" style="font-size: 0.75rem;">—</small>
                    </div>
                    <div style="height: 6px; background:#e2e8f0; border-radius: 20px; overflow: hidden;">
                        <div id="createStrengthBar"
                             style="height: 100%; width: 0%; background:#dc2626; transition: all 0.3s ease; border-radius: 20px;">
                        </div>
                    </div>
                </div>

                <!-- Requirements Checklist -->
                <div class="p-2 mt-2" style="background:#fff; border-radius: 8px; border:1px solid #f1f5f9;">
                    <div class="ad-modal-label mb-1" style="font-size: 0.65rem;">Password Requirements</div>
                    <div class="row" style="row-gap: 4px;">
                        <div class="col-6">
                            <small class="create-req-item d-block" data-req="length" style="font-size: 0.72rem; color:#94a3b8;">
                                <i class="fas fa-circle mr-1" style="font-size: 0.5rem;"></i> At least 8 characters
                            </small>
                        </div>
                        <div class="col-6">
                            <small class="create-req-item d-block" data-req="upper" style="font-size: 0.72rem; color:#94a3b8;">
                                <i class="fas fa-circle mr-1" style="font-size: 0.5rem;"></i> 1 uppercase letter
                            </small>
                        </div>
                        <div class="col-6">
                            <small class="create-req-item d-block" data-req="lower" style="font-size: 0.72rem; color:#94a3b8;">
                                <i class="fas fa-circle mr-1" style="font-size: 0.5rem;"></i> 1 lowercase letter
                            </small>
                        </div>
                        <div class="col-6">
                            <small class="create-req-item d-block" data-req="number" style="font-size: 0.72rem; color:#94a3b8;">
                                <i class="fas fa-circle mr-1" style="font-size: 0.5rem;"></i> 1 number
                            </small>
                        </div>
                        <div class="col-6">
                            <small class="create-req-item d-block" data-req="special" style="font-size: 0.72rem; color:#94a3b8;">
                                <i class="fas fa-circle mr-1" style="font-size: 0.5rem;"></i> 1 special character
                            </small>
                        </div>
                        <div class="col-6">
                            <small class="create-req-item d-block" data-req="match" style="font-size: 0.72rem; color:#94a3b8;">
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
            <button type="submit" class="btn btn-primary btn-sm px-4 shadow-sm font-weight-bold">
                <i class="fas fa-save mr-1"></i> Save Admin
            </button>
        </div>

    </form>
</div>