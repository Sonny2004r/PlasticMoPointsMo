<div class="modal fade premium-modal" id="createStudentModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="premium-header">
                <button type="button" class="close text-white" data-dismiss="modal" style="position:absolute; top:12px; right:15px; opacity:0.8;">
                    <span>&times;</span>
                </button>
                <h3 class="premium-title">Add New Student</h3>
                <p class="premium-subtitle mb-0">Fill in the details to register the student.</p>
            </div>

            <form action="<?= base_url('students/store') ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="modal-body compact-body">

                    <div class="d-flex align-items-start" style="gap: 1.5rem;">
                        <!-- Photo on the Left -->
                        <div class="profile-upload-wrapper">
                            <img src="<?= base_url('uploads/students/default-user.png') ?>" class="premium-preview previewImage">
                            <label for="add_photo" class="premium-upload-btn">
                                <i class="fas fa-camera fa-xs"></i>
                            </label>
                            <input type="file" name="student_photo" id="add_photo" class="student_photo d-none" accept="image/*">
                        </div>

                        <!-- Main Info on the Right -->
                        <div class="flex-grow-1">
                            <div class="form-floating-custom">
                                <i class="fas fa-fingerprint input-icon"></i>
                                <input type="text" name="student_id" class="form-control premium-input" placeholder="Student ID Number" required>
                            </div>

                            <!-- 3-Column Row for Names -->
                            <div class="row">
                                <div class="col-md-4 pr-1">
                                    <div class="form-floating-custom">
                                        <i class="fas fa-user input-icon"></i>
                                        <input type="text" name="first_name" class="form-control premium-input" placeholder="First Name" required>
                                    </div>
                                </div>
                                <div class="col-md-4 px-1">
                                    <div class="form-floating-custom">
                                        <i class="fas fa-user-edit input-icon"></i>
                                        <input type="text" name="middle_name" class="form-control premium-input" placeholder="Middle Name">
                                    </div>
                                </div>
                                <div class="col-md-4 pl-1">
                                    <div class="form-floating-custom">
                                        <i class="fas fa-user-tag input-icon"></i>
                                        <input type="text" name="last_name" class="form-control premium-input" placeholder="Last Name" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-floating-custom mt-1">
                        <i class="fas fa-paper-plane input-icon"></i>
                        <input type="email" name="email" class="form-control premium-input" placeholder="Email Address">
                    </div>

                    <div class="section-divider">Academic Path</div>

                    <!-- ✅ COURSE AUTO-FILLED & LOCKED -->
                    <div class="form-floating-custom">
                        <i class="fas fa-graduation-cap input-icon"></i>
                        <input
                            type="text"
                            name="course"
                            class="form-control premium-input"
                            value="Bachelor of Science in Information Technology"
                            readonly
                            style="background:#f8fafc; cursor:not-allowed; color:#475569; font-size:0.82rem;">
                    </div>
                    <small class="text-muted d-block mb-2" style="font-size: 0.72rem; margin-top: -6px;">
                        <i class="fas fa-lock mr-1"></i> Course is pre-set for this program.
                    </small>

                    <div class="row">
                        <div class="col-6 pr-1">
                            <div class="form-floating-custom">
                                <i class="fas fa-layer-group input-icon"></i>
                                <select name="year_level" class="form-control premium-input custom-select" required>
                                    <option value="" disabled selected>Year Level</option>
                                    <option value="1">1st Year</option>
                                    <option value="2">2nd Year</option>
                                    <option value="3">3rd Year</option>
                                    <option value="4">4th Year</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-6 pl-1">
                            <div class="form-floating-custom">
                                <i class="fas fa-users-class input-icon"></i>
                                <input type="text" name="section" class="form-control premium-input" placeholder="Section" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 px-4 pb-4 pt-0 d-flex justify-content-between align-items-center">
                    <button type="button" class="btn btn-sm text-muted font-weight-bold" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-premium-save">
                        Register Student
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>