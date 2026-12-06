<div class="st-edit-content p-4">

    <!-- Header Row (avatar + name) -->
    <div class="d-flex align-items-center mb-3">
        <div class="st-edit-avatar mr-3">
            <img class="previewImage"
                 src="<?= !empty($student['student_photo'])
                    ? base_url('uploads/students/' . $student['student_photo'])
                    : base_url('uploads/students/default-user.png') ?>"
                 alt="Student Photo">
        </div>
        <div class="flex-grow-1">
            <div class="font-weight-bold text-dark" style="font-size: 1rem;">
                <?= esc($student['first_name']) ?>
                <?= esc($student['last_name']) ?>
            </div>
            <div class="text-muted small font-weight-bold">
                <?= esc($student['student_id']) ?>
            </div>
            <label class="st-edit-label mt-2 mb-1">Change Photo</label>
            <input type="file" class="form-control-file student_photo" name="student_photo" style="font-size:0.78rem;">
            <small class="text-muted d-block" style="font-size: 0.7rem;">
                Leave empty to keep current photo.
            </small>
        </div>
    </div>

    <form action="<?= base_url('students/update/' . $student['student_id']) ?>"
          method="post"
          enctype="multipart/form-data">

        <div class="row">

            <div class="col-md-6 mb-2">
                <label class="st-edit-label">Student ID</label>
                <input class="form-control st-edit-input"
                       value="<?= esc($student['student_id']) ?>"
                       readonly
                       style="background:#f8fafc;">
            </div>

            <div class="col-md-6 mb-2">
                <label class="st-edit-label">First Name <span class="text-danger">*</span></label>
                <input class="form-control st-edit-input"
                       name="first_name"
                       value="<?= esc($student['first_name']) ?>"
                       required>
            </div>

            <div class="col-md-6 mb-2">
                <label class="st-edit-label">Middle Name</label>
                <input class="form-control st-edit-input"
                       name="middle_name"
                       value="<?= esc($student['middle_name']) ?>">
            </div>

            <div class="col-md-6 mb-2">
                <label class="st-edit-label">Last Name <span class="text-danger">*</span></label>
                <input class="form-control st-edit-input"
                       name="last_name"
                       value="<?= esc($student['last_name']) ?>"
                       required>
            </div>

            <div class="col-md-6 mb-2">
                <label class="st-edit-label">Course <span class="text-danger">*</span></label>
                <input class="form-control st-edit-input"
                       name="course"
                       value="Bachelor of Science in Information Technology"
                       readonly
                       style="background:#f8fafc; cursor:not-allowed; font-size: 0.78rem;">
            </div>

            <div class="col-md-6 mb-2">
                <label class="st-edit-label">Year Level <span class="text-danger">*</span></label>
                <select class="form-control st-edit-input" name="year_level" required>
                    <option value="1" <?= $student['year_level'] == 1 ? 'selected' : '' ?>>1st Year</option>
                    <option value="2" <?= $student['year_level'] == 2 ? 'selected' : '' ?>>2nd Year</option>
                    <option value="3" <?= $student['year_level'] == 3 ? 'selected' : '' ?>>3rd Year</option>
                    <option value="4" <?= $student['year_level'] == 4 ? 'selected' : '' ?>>4th Year</option>
                </select>
            </div>

            <div class="col-md-6 mb-2">
                <label class="st-edit-label">Section <span class="text-danger">*</span></label>
                <input class="form-control st-edit-input"
                       name="section"
                       value="<?= esc($student['section']) ?>"
                       required>
            </div>

            <div class="col-md-6 mb-2">
                <label class="st-edit-label">Email</label>
                <input type="email" class="form-control st-edit-input"
                       name="email"
                       value="<?= esc($student['email']) ?>">
            </div>

        </div>

        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
            <button type="button" class="btn btn-link text-muted btn-sm font-weight-bold" data-dismiss="modal">
                Cancel
            </button>
            <button type="submit" class="btn btn-primary btn-sm px-4 shadow-sm font-weight-bold">
                <i class="fas fa-save mr-1"></i> Save Changes
            </button>
        </div>

    </form>
</div>