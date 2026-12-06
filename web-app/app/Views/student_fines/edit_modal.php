<div class="modal fade" id="editStudentFineModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 620px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">

            <!-- Header -->
            <div class="modal-header border-0 py-3 px-4"
                 style="background: linear-gradient(135deg, #3b82f6, #2563eb); color: #fff;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-edit mr-2" style="font-size: 1.1rem; opacity: 0.9;"></i>
                    <h6 class="modal-title font-weight-bold mb-0" style="color:#fff; font-size: 1rem;">
                        Edit Student Fine
                    </h6>
                </div>
                <button type="button" class="close text-white ml-auto" data-dismiss="modal" aria-label="Close"
                        style="opacity: 0.9; font-size: 1.5rem; line-height: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="<?= base_url('student-fines/update') ?>" method="POST" id="editStudentFineForm">
                <?= csrf_field() ?>
                <input type="hidden" name="student_fine_id" id="edit_sf_id">
                <input type="hidden" id="edit_sf_event_total" value="0">
                <input type="hidden" id="edit_sf_event_type"  value="Whole Day">

                <div class="modal-body p-3 bg-white">

                    <!-- Info banner (compact) -->
                    <div class="d-flex align-items-start mb-3 px-3 py-2"
                         style="background:#eff6ff; border-left:3px solid #3b82f6; border-radius:8px;">
                        <i class="fas fa-info-circle text-primary mr-2" style="margin-top:2px;"></i>
                        <small class="text-muted" style="font-size: 0.8rem; line-height: 1.4;">
                            Check the sessions the student missed. The penalty and remarks update automatically.
                        </small>
                    </div>

                    <!-- Student (read-only) -->
                    <div class="form-group mb-2">
                        <label class="font-weight-bold text-muted mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase;">Student</label>
                        <input type="text" id="edit_sf_student" class="form-control form-control-sm bg-light" readonly>
                    </div>

                    <!-- Fine Event (read-only) -->
                    <div class="form-group mb-2">
                        <label class="font-weight-bold text-muted mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase;">Fine Event</label>
                        <input type="text" id="edit_sf_event" class="form-control form-control-sm bg-light" readonly>
                    </div>

                    <!-- ATTENDANCE CHECKBOXES (compact) -->
                    <div class="form-group mb-2 p-3" id="edit_attendance_section"
                         style="background:#f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
                        <label class="d-block font-weight-bold text-muted mb-2" style="font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase;">
                            Missed Sessions
                        </label>
                        <div class="row">
                            <div class="col-6" id="edit_morning_group">
                                <div class="custom-control custom-checkbox mb-1">
                                    <input class="custom-control-input edit-session-check" type="checkbox" id="em1" name="sessions[]" value="Login Morning">
                                    <label for="em1" class="custom-control-label" style="font-size: 0.85rem; cursor: pointer;">Log-in Morning</label>
                                </div>
                                <div class="custom-control custom-checkbox mb-0">
                                    <input class="custom-control-input edit-session-check" type="checkbox" id="em2" name="sessions[]" value="Logout Morning">
                                    <label for="em2" class="custom-control-label" style="font-size: 0.85rem; cursor: pointer;">Log-out Morning</label>
                                </div>
                            </div>
                            <div class="col-6" id="edit_afternoon_group">
                                <div class="custom-control custom-checkbox mb-1">
                                    <input class="custom-control-input edit-session-check" type="checkbox" id="em3" name="sessions[]" value="Login Afternoon">
                                    <label for="em3" class="custom-control-label" style="font-size: 0.85rem; cursor: pointer;">Log-in Afternoon</label>
                                </div>
                                <div class="custom-control custom-checkbox mb-0">
                                    <input class="custom-control-input edit-session-check" type="checkbox" id="em4" name="sessions[]" value="Logout Afternoon">
                                    <label for="em4" class="custom-control-label" style="font-size: 0.85rem; cursor: pointer;">Log-out Afternoon</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Date + Penalty -->
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group mb-2">
                                <label class="font-weight-bold text-muted mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase;">Assigned Date</label>
                                <input type="date" name="assigned_date" id="edit_sf_date" class="form-control form-control-sm" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group mb-2">
                                <label class="font-weight-bold text-muted mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase;">Penalty (₱)</label>
                                <input type="number" name="required_points" id="edit_sf_points" class="form-control form-control-sm" min="0" step="0.01" required>
                                <small class="text-muted" style="font-size: 0.7rem;">Auto-calculated from sessions.</small>
                            </div>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="form-group mb-2">
                        <label class="font-weight-bold text-muted mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase;">Status</label>
                        <select name="status" id="edit_sf_status" class="form-control form-control-sm" required>
                            <option value="unpaid">Unpaid</option>
                            <option value="paid">Paid</option>
                        </select>
                    </div>

                    <!-- Remarks -->
                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-muted mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase;">Remarks</label>
                        <textarea name="remarks" id="edit_sf_remarks" class="form-control form-control-sm" rows="2" placeholder="Optional notes..." style="resize: vertical;"></textarea>
                    </div>

                </div>

                <div class="modal-footer border-0 px-3 py-3 bg-light">
                    <button type="button" class="btn btn-link text-muted btn-sm font-weight-bold" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm px-3 shadow-sm font-weight-bold">
                        <i class="fas fa-save mr-1"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>