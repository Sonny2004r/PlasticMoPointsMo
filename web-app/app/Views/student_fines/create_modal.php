<style>
    .search-container { position: relative; }

    .search-results-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        z-index: 1050;
        max-height: 200px;
        overflow-y: auto;
        display: none;
    }

    .result-item {
        padding: 10px 14px;
        cursor: pointer;
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.2s;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .result-item:last-child { border-bottom: none; }
    .result-item:hover { background: #f8fafc; }
    .result-item .meta-info { font-size: 0.78rem; color: #64748b; }
    .result-item b { color: #004aad; }

    .type-badge {
        font-size: 0.68rem;
        padding: 2px 8px;
        border-radius: 10px;
        background: #e2e8f0;
        font-weight: 700;
        text-transform: uppercase;
    }
</style>

<form action="<?= base_url('student-fines/store') ?>" method="post" id="studentFineForm" autocomplete="off">
    <div class="p-3">

        <!-- Student Search -->
        <div class="form-group mb-2 search-container" id="student_search_container">
            <label class="font-weight-bold text-muted mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase;">
                Student <span class="text-danger">*</span>
            </label>
            <div class="input-group input-group-sm">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-white border-right-0">
                        <i class="fas fa-user text-muted"></i>
                    </span>
                </div>
                <input type="text" id="student_search_input" class="form-control border-left-0"
                       placeholder="Type Student ID or Name..." required>
            </div>
            <input type="hidden" name="student_id" id="selected_student_id">
            <div id="student_results" class="search-results-dropdown"></div>

            <!-- Selected Student Preview -->
            <div id="selected_student_preview" class="d-flex align-items-center mt-2 p-2"
                 style="background:#eff6ff; border-radius:10px; display:none !important;">
                <img id="student_photo" src="<?= base_url('uploads/students/default-user.png') ?>"
                     class="rounded-circle mr-2 border"
                     style="width:36px;height:36px;object-fit:cover;">
                <div class="flex-grow-1">
                    <div class="font-weight-bold text-dark" style="font-size: 0.85rem;" id="student_name">—</div>
                    <small class="text-muted" style="font-size: 0.72rem;" id="student_course">—</small>
                </div>
                <div class="badge badge-success" style="border-radius:20px; font-size: 0.75rem;">
                    <span id="student_points">0</span> pts
                </div>
            </div>
        </div>

        <!-- Fine Event Search -->
        <div class="form-group mb-2 search-container" id="fine_search_container">
            <label class="font-weight-bold text-muted mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase;">
                Fine Event <span class="text-danger">*</span>
            </label>
            <div class="input-group input-group-sm">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-white border-right-0">
                        <i class="fas fa-calendar-check text-muted"></i>
                    </span>
                </div>
                <input type="text" id="fine_search_input" class="form-control border-left-0"
                       placeholder="Search Event..." required>
            </div>
            <input type="hidden" name="fine_id" id="selected_fine_id">
            <input type="hidden" id="selected_fine_points" value="0">
            <input type="hidden" id="selected_fine_type" value="">
            <div id="fine_results" class="search-results-dropdown"></div>
        </div>

        <!-- Attendance Checkboxes -->
        <div class="form-group mb-2 p-2" id="attendance_section"
             style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; display:none;">
            <label class="d-block font-weight-bold text-muted mb-2"
                   style="font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase;">
                Missed Sessions
            </label>
            <div class="row">
                <div class="col-6" id="morning_group">
                    <div class="custom-control custom-checkbox mb-1">
                        <input class="custom-control-input session-check" type="checkbox" id="m1" name="sessions[]" value="Login Morning">
                        <label for="m1" class="custom-control-label" style="font-size: 0.82rem; cursor:pointer;">Log-in Morning</label>
                    </div>
                    <div class="custom-control custom-checkbox mb-0">
                        <input class="custom-control-input session-check" type="checkbox" id="m2" name="sessions[]" value="Logout Morning">
                        <label for="m2" class="custom-control-label" style="font-size: 0.82rem; cursor:pointer;">Log-out Morning</label>
                    </div>
                </div>
                <div class="col-6" id="afternoon_group">
                    <div class="custom-control custom-checkbox mb-1">
                        <input class="custom-control-input session-check" type="checkbox" id="m3" name="sessions[]" value="Login Afternoon">
                        <label for="m3" class="custom-control-label" style="font-size: 0.82rem; cursor:pointer;">Log-in Afternoon</label>
                    </div>
                    <div class="custom-control custom-checkbox mb-0">
                        <input class="custom-control-input session-check" type="checkbox" id="m4" name="sessions[]" value="Logout Afternoon">
                        <label for="m4" class="custom-control-label" style="font-size: 0.82rem; cursor:pointer;">Log-out Afternoon</label>
                    </div>
                </div>
            </div>
        </div>

        <input type="hidden" name="calculated_fine" id="calculated_fine_input" value="0">

        <!-- Assigned Date -->
        <div class="form-group mb-2">
            <label class="font-weight-bold text-muted mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase;">
                Assigned Date
            </label>
            <input type="date" class="form-control form-control-sm" name="assigned_date" value="<?= date('Y-m-d') ?>" required>
        </div>

        <!-- Remarks -->
        <div class="form-group mb-2">
            <label class="font-weight-bold text-muted mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase;">
                Remarks
            </label>
            <textarea class="form-control form-control-sm" rows="2" name="remarks" placeholder="Optional notes..." style="resize:vertical;"></textarea>
        </div>

        <!-- Summary -->
        <div class="p-2" style="background:#eff6ff; border-radius:10px;">
            <div class="row text-center">
                <div class="col-6 border-right">
                    <h4 id="requiredPointsDisplay" class="font-weight-bold text-primary mb-0">0</h4>
                    <small class="text-muted" style="font-size: 0.7rem; letter-spacing: 0.05em;">POINTS TO PAY</small>
                </div>
                <div class="col-6">
                    <h4 id="remainingPointsDisplay" class="font-weight-bold mb-0">0</h4>
                    <small class="text-muted" style="font-size: 0.7rem; letter-spacing: 0.05em;">NEW BALANCE</small>
                </div>
            </div>
        </div>

    </div>

    <div class="modal-footer border-0 px-3 py-3 bg-light">
        <button type="button" class="btn btn-link text-muted btn-sm font-weight-bold" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm px-3 shadow-sm font-weight-bold">
            <i class="fas fa-save mr-1"></i> Assign Fine
        </button>
    </div>
</form>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const studentData = <?= json_encode($students) ?>;
    const fineData    = <?= json_encode($fines) ?>;

    const studentInput      = document.getElementById("student_search_input");
    const studentBox        = document.getElementById("student_results");
    const hiddenStudentId   = document.getElementById("selected_student_id");
    const studentPreview    = document.getElementById("selected_student_preview");

    const fineInput         = document.getElementById("fine_search_input");
    const fineBox           = document.getElementById("fine_results");
    const hiddenFineId      = document.getElementById("selected_fine_id");
    const hiddenFinePoints  = document.getElementById("selected_fine_points");
    const hiddenFineType    = document.getElementById("selected_fine_type");

    const attendanceSection = document.getElementById("attendance_section");
    const morningGroup      = document.getElementById("morning_group");
    const afternoonGroup    = document.getElementById("afternoon_group");
    const sessionChecks     = document.querySelectorAll(".session-check");
    const reqDisplay        = document.getElementById("requiredPointsDisplay");
    const remDisplay        = document.getElementById("remainingPointsDisplay");
    const calcInput         = document.getElementById("calculated_fine_input");

    // STUDENT SEARCH
    studentInput.addEventListener("input", function () {
        const query = this.value.toLowerCase().trim();
        studentBox.innerHTML = "";
        if (query.length < 1) { studentBox.style.display = "none"; return; }

        const filtered = studentData.filter(s =>
            s.student_id.toLowerCase().includes(query) ||
            (s.first_name + " " + s.last_name).toLowerCase().includes(query)
        );

        if (filtered.length > 0) {
            filtered.forEach(s => {
                const div = document.createElement("div");
                div.className = "result-item";
                div.innerHTML = `<img src="<?= base_url('uploads/students/') ?>/${s.student_photo || 'default-user.png'}" style="width:28px;height:28px;border-radius:50%;object-fit:cover;"><div><b>${s.student_id}</b><br><span class="meta-info">${s.first_name} ${s.last_name}</span></div>`;
                div.onclick = () => {
                    studentInput.value = `${s.student_id} - ${s.first_name} ${s.last_name}`;
                    hiddenStudentId.value = s.student_id;
                    studentBox.style.display = "none";

                    studentPreview.style.setProperty('display', 'flex', 'important');
                    document.getElementById("student_name").textContent = s.first_name + " " + s.last_name;
                    document.getElementById("student_points").textContent = s.points_balance;
                    document.getElementById("student_course").textContent = s.course;
                    document.getElementById("student_photo").src = s.student_photo
                        ? "<?= base_url('uploads/students/') ?>/" + s.student_photo
                        : "<?= base_url('uploads/students/default-user.png') ?>";
                    updateCalculations();
                };
                studentBox.appendChild(div);
            });
            studentBox.style.display = "block";
        } else {
            studentBox.style.display = "none";
        }
    });

    // FINE SEARCH
    fineInput.addEventListener("input", function () {
        const query = this.value.toLowerCase().trim();
        fineBox.innerHTML = "";
        if (query.length < 1) { fineBox.style.display = "none"; return; }

        const filtered = fineData.filter(f => f.fine_name.toLowerCase().includes(query));
        if (filtered.length > 0) {
            filtered.forEach(f => {
                const div = document.createElement("div");
                div.className = "result-item";
                div.innerHTML = `<div><b>${f.fine_name}</b> <span class="type-badge">${f.event_type}</span><br><span class="meta-info">Total Penalty: ₱${f.required_points}</span></div>`;
                div.onclick = () => {
                    fineInput.value = `${f.fine_name} (${f.event_type})`;
                    hiddenFineId.value = f.fine_id;
                    hiddenFinePoints.value = f.required_points;
                    hiddenFineType.value = f.event_type;
                    fineBox.style.display = "none";
                    updateCalculations();
                };
                fineBox.appendChild(div);
            });
            fineBox.style.display = "block";
        } else {
            fineBox.style.display = "none";
        }
    });

    // CALCULATIONS
    function updateCalculations() {
        let currentBalance = parseInt(document.getElementById("student_points").textContent) || 0;
        let eventTotal = parseInt(hiddenFinePoints.value) || 0;
        let eventType = hiddenFineType.value;
        let divisor = 4;

        if (hiddenFineId.value !== "") {
            attendanceSection.style.display = "block";
            morningGroup.style.display = "block";
            afternoonGroup.style.display = "block";

            if (eventType === "Morning") {
                afternoonGroup.style.display = "none";
                document.getElementById("m3").checked = false;
                document.getElementById("m4").checked = false;
                divisor = 2;
            } else if (eventType === "Afternoon") {
                morningGroup.style.display = "none";
                document.getElementById("m1").checked = false;
                document.getElementById("m2").checked = false;
                divisor = 2;
            } else {
                divisor = 4;
            }
        } else {
            attendanceSection.style.display = "none";
        }

        let checkedCount = document.querySelectorAll(".session-check:checked").length;
        let calculatedFine = (eventTotal / divisor) * checkedCount;

        reqDisplay.textContent = calculatedFine;
        calcInput.value = calculatedFine;
        remDisplay.textContent = currentBalance - calculatedFine;
    }

    sessionChecks.forEach(c => c.addEventListener("change", updateCalculations));

    document.addEventListener("click", function (e) {
        if (!e.target.closest("#student_search_container")) studentBox.style.display = "none";
        if (!e.target.closest("#fine_search_container")) fineBox.style.display = "none";
    });
});
</script>