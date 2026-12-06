<div class="p-4">

    <!-- ================================================
         ACTIVE SNAPSHOT — SHOW UNDO OPTION
         ================================================ -->
    <?php if (!empty($activeSnapshot)): ?>
        <div class="alert d-flex align-items-start mb-3"
             style="background:#fef2f2; border-left:4px solid #dc2626; border-radius:12px;">
            <i class="fas fa-exclamation-triangle text-danger mr-2" style="font-size: 1.4rem; margin-top: 2px;"></i>
            <div class="flex-grow-1">
                <div class="font-weight-bold text-danger mb-1">Previous Promotion Can Be Undone</div>
                <div class="small text-dark mb-2">
                    You promoted students from <b><?= esc($activeSnapshot['from_academic_year']) ?></b>
                    to <b><?= esc($activeSnapshot['to_academic_year']) ?></b>
                    on <b><?= esc(date('M d, Y h:i A', strtotime($activeSnapshot['created_at']))) ?></b>.
                    <br>
                    <?= esc($activeSnapshot['promoted_count']) ?> students promoted · <?= esc($activeSnapshot['graduated_count']) ?> graduated.
                </div>
                <button type="button"
                        class="btn btn-danger btn-sm px-3 rounded-pill font-weight-bold"
                        id="btnUndoPromotion"
                        data-snapshot-id="<?= esc($activeSnapshot['snapshot_id']) ?>">
                    <i class="fas fa-undo mr-1"></i> Undo This Promotion
                </button>
            </div>
        </div>
    <?php endif; ?>

    <!-- Warning Banner -->
    <div class="alert alert-warning d-flex align-items-start mb-3" style="border-radius: 12px;">
        <i class="fas fa-exclamation-triangle mr-2" style="font-size: 1.3rem; margin-top: 2px;"></i>
        <div>
            <strong>Year-End Promotion</strong>
            <div class="small mt-1">
                This will promote <b>all actively enrolled students</b> by one year level and archive graduating 4th years.
                <br>✅ A <b>snapshot is saved automatically</b> so you can undo it later.
            </div>
        </div>
    </div>

    <!-- Current Distribution -->
    <div class="mb-3">
        <label class="promo-label">Current Active Enrollment</label>
        <div class="row">
            <div class="col-3">
                <div class="promo-stat">
                    <div class="value text-primary"><?= $stats['year1'] ?></div>
                    <div class="label">1st Year</div>
                </div>
            </div>
            <div class="col-3">
                <div class="promo-stat">
                    <div class="value text-primary"><?= $stats['year2'] ?></div>
                    <div class="label">2nd Year</div>
                </div>
            </div>
            <div class="col-3">
                <div class="promo-stat">
                    <div class="value text-primary"><?= $stats['year3'] ?></div>
                    <div class="label">3rd Year</div>
                </div>
            </div>
            <div class="col-3">
                <div class="promo-stat">
                    <div class="value text-primary"><?= $stats['year4'] ?></div>
                    <div class="label">4th Year</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Promotion Preview -->
    <div class="mb-3">
        <label class="promo-label">After Promotion</label>
        <div class="promo-preview">
            <div class="promo-row">
                <span class="from">1st Year (<?= $stats['year1'] ?>)</span>
                <i class="fas fa-arrow-right"></i>
                <span class="to">2nd Year</span>
            </div>
            <div class="promo-row">
                <span class="from">2nd Year (<?= $stats['year2'] ?>)</span>
                <i class="fas fa-arrow-right"></i>
                <span class="to">3rd Year</span>
            </div>
            <div class="promo-row">
                <span class="from">3rd Year (<?= $stats['year3'] ?>)</span>
                <i class="fas fa-arrow-right"></i>
                <span class="to">4th Year</span>
            </div>
            <div class="promo-row">
                <span class="from">4th Year (<?= $stats['year4'] ?>)</span>
                <i class="fas fa-arrow-right"></i>
                <span class="to text-success">Graduated</span>
            </div>
        </div>
    </div>

    <!-- New Academic Year Input -->
    <div class="mb-3">
        <label class="promo-label">New Academic Year <span class="text-danger">*</span></label>
        <input type="text" id="newAcademicYear" class="form-control promo-input"
               placeholder="e.g. 2026-2027" value="2026-2027" required>
        <small class="text-muted">This will be set as the students' academic year after promotion.</small>
    </div>

    <!-- Options -->
    <div class="mb-3">
        <div class="custom-control custom-checkbox">
            <input type="checkbox" class="custom-control-input" id="archiveGraduates" checked>
            <label class="custom-control-label" for="archiveGraduates">
                Archive graduating 4th-year students (recommended)
            </label>
        </div>
    </div>

    <!-- Footer -->
    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
        <button type="button" class="btn btn-link text-muted btn-sm font-weight-bold" data-dismiss="modal">
            Cancel
        </button>
        <button type="button" class="btn btn-warning btn-sm px-4 rounded-pill font-weight-bold" id="btnRunPromotion">
            <i class="fas fa-graduation-cap mr-1"></i> Run Year-End Promotion
        </button>
    </div>

</div>

<style>
    #promotionModal .promo-label {
        font-size: 0.72rem;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 8px;
        display: block;
    }
    #promotionModal .promo-stat {
        text-align: center;
        padding: 12px 6px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px solid #f1f5f9;
    }
    #promotionModal .promo-stat .value {
        font-size: 1.5rem;
        font-weight: 800;
        line-height: 1;
    }
    #promotionModal .promo-stat .label {
        font-size: 0.68rem;
        text-transform: uppercase;
        color: #64748b;
        font-weight: 700;
        margin-top: 4px;
    }
    #promotionModal .promo-preview {
        background: #f8fafc;
        border-radius: 12px;
        padding: 14px 18px;
        border: 1px solid #f1f5f9;
    }
    #promotionModal .promo-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 6px 0;
        font-size: 0.88rem;
    }
    #promotionModal .promo-row .from {
        flex: 1;
        font-weight: 600;
        color: #334155;
    }
    #promotionModal .promo-row .to {
        flex: 1;
        font-weight: 700;
        color: #1e40af;
    }
    #promotionModal .promo-row i {
        color: #94a3b8;
    }
    #promotionModal .promo-input {
        border-radius: 10px !important;
        border: 1px solid #e2e8f0 !important;
        height: 42px !important;
        padding: 8px 12px !important;
        font-size: 0.9rem !important;
    }
</style>

<script>
(function () {
    const root = document.getElementById('promotionModal');
    if (!root) return;

    const btnRun       = root.querySelector('#btnRunPromotion');
    const btnUndo      = root.querySelector('#btnUndoPromotion');
    const ayInput      = root.querySelector('#newAcademicYear');
    const archiveCb    = root.querySelector('#archiveGraduates');

    // ============================================
    // RUN PROMOTION
    // ============================================
    if (btnRun) {
        btnRun.addEventListener('click', function () {
            const newAY = ayInput.value.trim();
            if (!newAY) {
                Swal.fire('Missing Input', 'Please enter a New Academic Year.', 'warning');
                return;
            }

            Swal.fire({
                title: 'Run Year-End Promotion?',
                html: 'This will promote ALL active students by one year level.<br>A snapshot will be saved so you can undo it later.<br><br>New Academic Year: <b>' + newAY + '</b>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d97706',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Run Promotion',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (!result.isConfirmed) return;

                btnRun.disabled = true;
                btnRun.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Processing...';

                const formData = new FormData();
                formData.append('new_academic_year', newAY);
                formData.append('archive_graduates', archiveCb.checked ? '1' : '0');

                fetch("<?= base_url('students/promotion/run') ?>", {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(res => res.json())
                .then(data => {
                    btnRun.disabled = false;
                    btnRun.innerHTML = '<i class="fas fa-graduation-cap mr-1"></i> Run Year-End Promotion';

                    if (!data.status) {
                        Swal.fire('Failed', data.message || 'Promotion failed.', 'error');
                        return;
                    }

                    Swal.fire({
                        title: 'Promotion Complete!',
                        html: `
                            <div style="text-align:left; font-size:0.9rem;">
                                <p><b>New Academic Year:</b> ${data.new_ay}</p>
                                <hr>
                                <p>1st → 2nd Year: <b>${data.promoted.y1_to_y2}</b></p>
                                <p>2nd → 3rd Year: <b>${data.promoted.y2_to_y3}</b></p>
                                <p>3rd → 4th Year: <b>${data.promoted.y3_to_y4}</b></p>
                                <p style="color:#059669;">Graduated (4th Years): <b>${data.graduated}</b></p>
                                <hr>
                                <p style="color:#3b82f6; font-size:0.85rem;">✅ Snapshot saved. You can undo this later from the Promote modal.</p>
                            </div>
                        `,
                        icon: 'success',
                        confirmButtonColor: '#10b981',
                        confirmButtonText: 'Reload Page'
                    }).then(() => {
                        window.location.reload();
                    });
                })
                .catch(err => {
                    console.error(err);
                    btnRun.disabled = false;
                    btnRun.innerHTML = '<i class="fas fa-graduation-cap mr-1"></i> Run Year-End Promotion';
                    Swal.fire('Error', 'Something went wrong. Please try again.', 'error');
                });
            });
        });
    }

    // ============================================
    // UNDO PROMOTION
    // ============================================
    if (btnUndo) {
        btnUndo.addEventListener('click', function () {
            const snapshotId = this.getAttribute('data-snapshot-id');

            Swal.fire({
                title: 'Undo This Promotion?',
                html: 'All students will be <b>restored to their original year levels</b> from before the promotion.<br><br>This action cannot be undone again.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Undo It',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (!result.isConfirmed) return;

                btnUndo.disabled = true;
                btnUndo.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Restoring...';

                const formData = new FormData();
                formData.append('snapshot_id', snapshotId);

                fetch("<?= base_url('students/promotion/undo') ?>", {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(res => res.json())
                .then(data => {
                    btnUndo.disabled = false;
                    btnUndo.innerHTML = '<i class="fas fa-undo mr-1"></i> Undo This Promotion';

                    if (!data.status) {
                        Swal.fire('Failed', data.message || 'Undo failed.', 'error');
                        return;
                    }

                    Swal.fire({
                        title: 'Promotion Undone!',
                        html: `
                            <div style="text-align:left; font-size:0.9rem;">
                                <p>✅ <b>${data.restored_count}</b> students restored to their original year levels.</p>
                                <p style="color:#059669;">The system is back to its pre-promotion state.</p>
                            </div>
                        `,
                        icon: 'success',
                        confirmButtonColor: '#10b981',
                        confirmButtonText: 'Reload Page'
                    }).then(() => {
                        window.location.reload();
                    });
                })
                .catch(err => {
                    console.error(err);
                    btnUndo.disabled = false;
                    btnUndo.innerHTML = '<i class="fas fa-undo mr-1"></i> Undo This Promotion';
                    Swal.fire('Error', 'Something went wrong. Please try again.', 'error');
                });
            });
        });
    }
})();
</script>