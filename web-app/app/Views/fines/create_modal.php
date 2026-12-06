<div class="modal fade premium-modal" id="createFineModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            
            <!-- Header -->
            <div class="premium-header text-center">
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" 
                    style="position:absolute; top:20px; right:20px; opacity:0.8; z-index: 9999; border:none; background:none; outline:none; cursor:pointer;">
                    <span aria-hidden="true" style="font-size: 2rem;">&times;</span>
                </button>
                <h3 class="premium-title text-white font-weight-bold">Establish Fine Event</h3>
                <p class="text-white-50 mb-0 small">Define an event and the total penalty for non-attendance.</p>
            </div>

            <form action="<?= base_url('fines/store') ?>" method="POST">
                <?= csrf_field() ?>
                
                <div class="modal-body px-5 pb-4">
                    
                    <!-- Overlapping Money Icon -->
                    <div class="fine-icon-wrapper">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>

                    <div class="section-divider">Event Details</div>
                    
                    <!-- Fine Name -->
                    <div class="form-floating-custom">
                        <i class="fas fa-calendar-alt input-icon"></i>
                        <input type="text" name="fine_name" class="form-control premium-input" placeholder="Event Name (e.g. Buwan ng Wika)" value="<?= old('fine_name') ?>" required>
                    </div>

                    <!-- Event Type Selection -->
                    <div class="form-floating-custom">
                        <i class="fas fa-clock input-icon"></i>
                        <select name="event_type" class="form-control premium-input" required style="padding-top: 5px !important;">
                            <option value="" disabled selected>Select Event Duration</option>
                            <option value="Morning">Morning Only (2 Sessions)</option>
                            <option value="Afternoon">Afternoon Only (2 Sessions)</option>
                            <option value="Whole Day">Whole Day (4 Sessions)</option>
                        </select>
                    </div>

                    <!-- Event Date -->
                    <div class="form-floating-custom">
                        <i class="fas fa-calendar-day input-icon"></i>
                        <input type="date" name="event_date" class="form-control premium-input" value="<?= old('event_date') ?>" required>
                    </div>

                    <div class="section-divider">Penalty Configuration</div>

                    <!-- Fine Amount (Saved as required_points) -->
                    <div class="form-floating-custom">
                        <i class="fas fa-money-bill-wave input-icon"></i>
                        <input type="number" name="required_points" class="form-control premium-input" placeholder="Total Fine Amount (e.g. 200)" min="1" value="<?= old('required_points') ?>" required>
                    </div>

                    <p class="text-center text-muted small mb-0 mt-2">
                        <i class="fas fa-info-circle mr-1 text-primary"></i> 
                        Total fine will be divided based on the <b>Event Duration</b>.
                    </p>
                </div>

                <div class="modal-footer border-0 px-5 pb-5 pt-2 d-flex justify-content-between">
                    <button type="button" class="btn text-muted font-weight-bold" data-dismiss="modal">Discard</button>
                    <button type="submit" class="btn btn-premium-save">
                        <i class="fas fa-check-circle mr-2"></i> Save Event Fine
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>