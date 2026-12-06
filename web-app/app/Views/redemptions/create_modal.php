<div class="modal fade premium-modal" id="newRedemptionModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            
            <div class="premium-header">
                <button type="button" class="close text-white" data-dismiss="modal" style="position:absolute; top:20px; right:20px; opacity:0.8; z-index: 100; border:none; background:none; outline:none; cursor:pointer;">
                    <span style="font-size: 2rem;">&times;</span>
                </button>
                <h3 class="premium-title">Point Redemption</h3>
                <p class="text-white-50 mb-0">Approve point usage to clear student fines</p>
            </div>

            <form action="<?= base_url('redemptions/store') ?>" method="POST" id="redemptionForm">
                <?= csrf_field() ?>
                
                <div class="modal-body compact-body p-4 text-center">
                    
                    <!-- Floating Sticker Photo -->
                    <div class="profile-upload-wrapper">
                        <img src="<?= base_url('uploads/students/default-user.png') ?>" 
                             class="premium-preview" id="redeem_student_photo">
                    </div>

                    <h4 class="font-weight-bold mb-1" id="redeem_student_name">Select a Student</h4>
                    <div class="badge badge-pill-success px-4 py-2 mb-4" style="background:#ecfdf5; color:#059669; font-size: 0.9rem; font-weight:700;">
                        Current Balance: <span id="redeem_student_points">0</span> PTS
                    </div>

                    <div class="text-left">
                        <div class="section-divider">Verification</div>

                        <!-- Student Search -->
                        <div class="form-floating-custom">
                            <i class="fas fa-search input-icon"></i>
                            <select class="form-control premium-input" id="redeem_student_select" name="student_id" required>
                                <option value="">-- Search Student ID or Name --</option>
                                <?php foreach($students as $student): ?>
                                    <option value="<?= esc($student['student_id']) ?>"
                                            data-name="<?= esc($student['first_name'] . ' ' . $student['last_name']) ?>"
                                            data-course="<?= esc($student['course']) ?>"
                                            data-points="<?= esc($student['points_balance']) ?>"
                                            data-photo="<?= esc($student['student_photo']) ?>">
                                        <?= esc($student['student_id']) ?> - <?= esc($student['first_name'] . ' ' . $student['last_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Fine List -->
                        <div class="form-floating-custom">
                            <i class="fas fa-file-invoice-dollar input-icon"></i>
                            <select class="form-control premium-input" id="redeem_fine_select" name="fine_id" required>
                                <option value="">-- Select Fine to Redeem --</option>
                                <?php foreach($fines as $fine): ?>
                                    <option value="<?= esc($fine['fine_id']) ?>" data-points="<?= esc($fine['required_points']) ?>">
                                        <?= esc($fine['fine_name']) ?> (Costs: <?= esc($fine['required_points']) ?> pts)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Results Panel -->
                        <div class="rd-result-panel">
                            <div class="row align-items-center">
                                <div class="col-6 border-right">
                                    <small class="text-muted font-weight-bold d-block mb-1">REDEMPTION COST</small>
                                    <span class="h5 font-weight-bold text-primary" id="redeem_cost">0</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted font-weight-bold d-block mb-1">PROJECTED BALANCE</small>
                                    <span class="h5 font-weight-bold" id="redeem_final_balance">0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 px-5 pb-5 pt-0 d-flex justify-content-between align-items-center">
                    <button type="button" class="btn text-muted font-weight-bold" data-dismiss="modal">Discard</button>
                    <button type="submit" class="btn btn-premium-save">
                        <i class="fas fa-check-circle mr-2"></i> Approve Redemption
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>