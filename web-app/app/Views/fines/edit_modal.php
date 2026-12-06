<div class="modal fade premium-modal" id="editFineModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            
            <div class="premium-header text-center" style="background: linear-gradient(45deg, #004aad, #006edc);">
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" 
                    style="position:absolute; top:20px; right:20px; opacity:0.8; z-index: 9999; border:none; background:none; outline:none; cursor:pointer;">
                    <span aria-hidden="true" style="font-size: 2rem;">&times;</span>
                </button>
                <h3 class="premium-title text-white font-weight-bold">Update Fine Event</h3>
                <p class="text-white-50 mb-0 small">Modify event details or adjustment penalty amounts.</p>
            </div>

            <form action="<?= base_url('fines/update') ?>" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="fine_id" id="edit_fine_id">
                
                <div class="modal-body px-5 pb-4">
                    <div class="section-divider">Violation Details</div>
                    
                    <div class="form-floating-custom">
                        <i class="fas fa-tag input-icon"></i>
                        <input type="text" name="fine_name" id="edit_fine_name" class="form-control premium-input" required>
                    </div>

                    <div class="form-floating-custom">
                        <i class="fas fa-clock input-icon"></i>
                        <select name="event_type" id="edit_event_type" class="form-control premium-input" required>
                            <option value="Morning">Morning Only (2 Sessions)</option>
                            <option value="Afternoon">Afternoon Only (2 Sessions)</option>
                            <option value="Whole Day">Whole Day (4 Sessions)</option>
                        </select>
                    </div>

                    <div class="form-floating-custom">
                        <i class="fas fa-calendar-day input-icon"></i>
                        <input type="date" name="event_date" id="edit_event_date" class="form-control premium-input" required>
                    </div>

                    <div class="section-divider">Penalty & Status</div>

                    <div class="form-floating-custom">
                        <i class="fas fa-money-bill-wave input-icon"></i>
                        <input type="number" name="required_points" id="edit_required_points" class="form-control premium-input" min="1" required>
                    </div>

                    <div class="form-floating-custom">
                        <i class="fas fa-toggle-on input-icon"></i>
                        <select name="status" id="edit_status" class="form-control premium-input" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer border-0 px-5 pb-5 pt-2 d-flex justify-content-between">
                    <button type="button" class="btn text-muted font-weight-bold" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-premium-save" style="background:#006edc; color:white;">
                        <i class="fas fa-check-circle mr-2"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>