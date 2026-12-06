<?= view('layouts/header', [
    'title' => 'Students',
    'css'   => 'students.css'
]) ?>

<?= view('layouts/navbar') ?>
<?= view('layouts/sidebar') ?>

<style>
    /* ============================================
       SMOOTH SEARCH + HIGHLIGHT + CLICKABLE ROW
       ============================================ */
    .st-table-row {
        cursor: pointer;
        transition: background-color 0.2s, box-shadow 0.2s;
    }
    .st-table-row:hover {
        background-color: #f0f7ff !important;
        box-shadow: inset 4px 0 0 #3b82f6;
    }
    .st-hidden { display: none !important; }

    .st-highlight {
        background: #fef3c7;
        color: #78350f;
        padding: 0 3px;
        border-radius: 3px;
        font-weight: 700;
    }

    /* ============================================
       YEAR GROUP HEADER
       ============================================ */
    .year-group-header td {
        background: #eff6ff !important;
        padding: 10px 18px !important;
        border-top: 2px solid #dbeafe !important;
        border-bottom: 1px solid #dbeafe !important;
    }
    .year-group-header i { color: #2563eb; }
    .year-group-header span {
        color: #1e40af;
        font-weight: 800;
        font-size: 0.82rem;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    /* ============================================
       COMPACT VIEW MODAL
       ============================================ */
    .stv-avatar {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        color: #fff;
        font-size: 1.4rem;
        overflow: hidden;
        flex-shrink: 0;
        box-shadow: 0 6px 16px rgba(59, 130, 246, 0.3);
    }
    .stv-avatar img { width: 100%; height: 100%; object-fit: cover; }

    .stv-section-title {
        font-size: 0.7rem;
        font-weight: 800;
        color: #3b82f6;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin: 14px 0 6px 0;
        padding-bottom: 4px;
        border-bottom: 1px solid #eff6ff;
    }
    .stv-section-title:first-child { margin-top: 0; }

    .stv-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 7px 0;
        border-bottom: 1px dashed #f1f5f9;
    }
    .stv-row:last-child { border-bottom: none; }
    .stv-label {
        font-size: 0.78rem;
        font-weight: 600;
        color: #64748b;
        flex-shrink: 0;
    }
    .stv-value {
        font-size: 0.88rem;
        font-weight: 700;
        color: #0f172a;
        text-align: right;
        margin-left: 16px;
        word-break: break-word;
    }

    /* ============================================
       COMPACT EDIT MODAL STYLES
       ============================================ */
    .st-edit-label {
        font-size: 0.7rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 4px;
        display: block;
    }
    .st-edit-input {
        border-radius: 10px !important;
        border: 1px solid #e2e8f0 !important;
        font-size: 0.88rem !important;
        height: 40px !important;
        padding: 8px 12px !important;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .st-edit-input:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
    }
    .st-edit-avatar {
        width: 80px;
        height: 80px;
        border-radius: 20px;
        overflow: hidden;
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        color: #fff;
        font-size: 1.6rem;
        flex-shrink: 0;
        box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
    }
    .st-edit-avatar img {
        width: 100%; height: 100%; object-fit: cover;
    }

    /* ============================================
       ENHANCED REPORT MODAL
       ============================================ */
    #reportModal .modal-content {
        border-radius: 18px;
        overflow: hidden;
        border: none;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
        animation: reportFadeSlide 0.3s ease;
    }
    @keyframes reportFadeSlide {
        from { opacity: 0; transform: translateY(15px) scale(0.98); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    .report-modal-header {
        background: linear-gradient(135deg, #10b981, #059669);
        padding: 20px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }
    .report-modal-header::before {
        content: '';
        position: absolute;
        top: -40px; right: -40px;
        width: 160px; height: 160px;
        background: rgba(255,255,255,0.08);
        border-radius: 50%;
    }
    .report-modal-header::after {
        content: '';
        position: absolute;
        bottom: -60px; right: 40px;
        width: 100px; height: 100px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }
    .report-header-icon {
        width: 48px; height: 48px;
        border-radius: 14px;
        background: rgba(255,255,255,0.2);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem; color: #fff;
        flex-shrink: 0;
        backdrop-filter: blur(4px);
    }
    .report-header-text h5 {
        color: #fff; font-weight: 800; font-size: 1.05rem;
        margin: 0; line-height: 1.2;
    }
    .report-header-text small {
        color: rgba(255,255,255,0.85); font-size: 0.78rem;
    }
    .report-close-btn {
        background: rgba(255,255,255,0.15);
        border: none;
        width: 34px; height: 34px;
        border-radius: 10px;
        color: #fff; font-size: 1.3rem;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer;
        transition: background 0.2s;
        z-index: 2;
    }
    .report-close-btn:hover {
        background: rgba(255,255,255,0.3); color: #fff;
    }

    .report-filter-panel {
        background: #f8fafc;
        border-radius: 14px;
        padding: 20px 22px;
        border: 1px solid #f1f5f9;
        margin-bottom: 18px;
    }
    .report-filter-label {
        font-size: 0.72rem;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
        display: block;
    }
    .report-filter-select {
        border-radius: 10px !important;
        border: 1px solid #e2e8f0 !important;
        height: 42px !important;
        font-size: 0.88rem !important;
        font-weight: 600 !important;
        padding: 8px 12px !important;
        color: #1e293b !important;
        background-color: #fff !important;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .report-filter-select:focus {
        border-color: #10b981 !important;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15) !important;
    }

    .report-generate-btn {
        background: linear-gradient(135deg, #10b981, #059669);
        border: none; color: #fff;
        font-weight: 700; border-radius: 10px;
        padding: 10px 22px; font-size: 0.88rem;
        display: inline-flex; align-items: center; gap: 8px;
        transition: transform 0.15s, box-shadow 0.2s;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        height: 42px;
    }
    .report-generate-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
        color: #fff;
    }

    .filter-pill {
        border-radius: 10px;
        font-weight: 600;
        padding: 6px 14px;
        font-size: 0.85rem;
        transition: all 0.2s;
    }

    .report-pdf-btn {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        border: none;
        color: #fff; font-weight: 700;
        border-radius: 10px;
        padding: 10px 20px; font-size: 0.88rem;
        display: inline-flex; align-items: center; gap: 8px;
        transition: all 0.2s; height: 42px;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25);
    }
    .report-pdf-btn:hover {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(220, 38, 38, 0.35);
        color: #fff;
    }

    .report-print-btn {
        background: #fff;
        border: 1.5px solid #10b981;
        color: #059669; font-weight: 700;
        border-radius: 10px;
        padding: 10px 22px; font-size: 0.88rem;
        display: inline-flex; align-items: center; gap: 8px;
        transition: all 0.2s; height: 42px;
    }
    .report-print-btn:hover {
        background: #ecfdf5; color: #047857;
        border-color: #059669;
    }

    .report-output-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #f1f5f9;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }
    .report-output-header {
        padding: 16px 20px;
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        border-bottom: 1px solid #e0e7ff;
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: 10px;
    }
    .report-output-header h6 {
        margin: 0; font-weight: 800; color: #1e40af;
        font-size: 0.95rem;
    }
    .report-output-header small {
        color: #475569; font-size: 0.76rem;
    }
    .report-count-badge {
        background: #fff; color: #1e40af;
        font-weight: 800; font-size: 0.78rem;
        padding: 5px 14px; border-radius: 20px;
        border: 1px solid #bfdbfe;
    }

    .report-empty-state {
        text-align: center; padding: 60px 20px;
    }
    .report-empty-state i {
        font-size: 3rem; color: #cbd5e1; margin-bottom: 14px;
    }
    .report-empty-state h6 {
        font-weight: 700; color: #475569; margin-bottom: 4px;
    }
    .report-empty-state small { color: #94a3b8; }

    #viewStudentModal .modal-content,
    #quickEditModal .modal-content,
    #importCsvModal .modal-content,
    #promotionModal .modal-content {
        animation: stFadeSlide 0.25s ease;
    }
    @keyframes stFadeSlide {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ============================================
       IMPORT MODAL STYLES
       ============================================ */
    #importCsvModal .upload-zone {
        border: 2px dashed #cbd5e1;
        border-radius: 14px;
        padding: 32px 20px;
        text-align: center;
        background: #f8fafc;
        transition: all 0.2s;
        cursor: pointer;
    }
    #importCsvModal .upload-zone:hover,
    #importCsvModal .upload-zone.dragover {
        border-color: #3b82f6;
        background: #eff6ff;
    }
    #importCsvModal .upload-zone i {
        font-size: 2.6rem; color: #94a3b8; margin-bottom: 10px;
    }
    #importCsvModal .upload-zone h6 {
        font-weight: 700; color: #334155;
        margin-bottom: 4px; font-size: 0.95rem;
    }
    #importCsvModal .upload-zone small {
        color: #94a3b8; font-size: 0.75rem;
    }

    #importCsvModal .import-label {
        font-size: 0.7rem; font-weight: 700; color: #64748b;
        text-transform: uppercase; letter-spacing: 0.05em;
        margin-bottom: 4px; display: block;
    }
    #importCsvModal .import-input {
        border-radius: 10px !important;
        border: 1px solid #e2e8f0 !important;
        font-size: 0.88rem !important;
        height: 40px !important;
        padding: 8px 12px !important;
    }
    #importCsvModal .import-input:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
    }

    #importCsvModal .import-summary {
        text-align: center;
        padding: 12px 6px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px solid #f1f5f9;
    }
    #importCsvModal .import-summary .value {
        font-size: 1.5rem; font-weight: 800; line-height: 1;
    }
    #importCsvModal .import-summary .label {
        font-size: 0.68rem; text-transform: uppercase;
        color: #64748b; font-weight: 700;
        margin-top: 4px; letter-spacing: 0.04em;
    }

    #importCsvModal .import-preview-wrap {
        max-height: 320px;
        overflow-y: auto;
        border: 1px solid #f1f5f9;
        border-radius: 12px;
    }
    #importCsvModal .import-preview-wrap thead th {
        position: sticky; top: 0;
        background: #f8fafc;
        font-size: 0.68rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        z-index: 5;
    }

    #importCsvModal .status-badge {
        font-size: 0.65rem; font-weight: 800;
        padding: 2px 8px; border-radius: 20px;
        text-transform: uppercase;
    }
    #importCsvModal .status-badge.new       { background:#ecfdf5; color:#059669; }
    #importCsvModal .status-badge.duplicate { background:#fef3c7; color:#d97706; }
    #importCsvModal .status-badge.error     { background:#fef2f2; color:#dc2626; }
</style>

<div class="content-wrapper st-page">
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="h4 mb-0">Student Management</h1>
            <p class="text-muted small mb-0">
                Manage all registered students in the system.
            </p>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <!-- Statistics -->
            <div class="row">
                <div class="col-lg-3 col-6 mb-3">
                    <div class="st-stat-card">
                        <div class="st-stat-icon primary"><i class="fas fa-user-graduate"></i></div>
                        <div>
                            <div class="st-stat-value"><?= number_format($totalStudents) ?></div>
                            <div class="st-stat-label">Total Students</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6 mb-3">
                    <div class="st-stat-card">
                        <div class="st-stat-icon success"><i class="fas fa-user-check"></i></div>
                        <div>
                            <div class="st-stat-value"><?= number_format($activeStudents) ?></div>
                            <div class="st-stat-label">Active Students</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6 mb-3">
                    <div class="st-stat-card">
                        <div class="st-stat-icon danger"><i class="fas fa-user-times"></i></div>
                        <div>
                            <div class="st-stat-value"><?= number_format($inactiveStudents) ?></div>
                            <div class="st-stat-label">Inactive Students</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6 mb-3">
                    <div class="st-stat-card">
                        <div class="st-stat-icon" style="background:#f0fdf4; color:#16a34a;">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div>
                            <div class="st-stat-value"><?= number_format($graduatedStudents ?? 0) ?></div>
                            <div class="st-stat-label">Graduated</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Student List Card -->
            <div class="card">
                <div class="card-header st-card-header">
                    <h3 class="card-title mb-0">Student List</h3>
                    <div class="st-card-header-actions" style="gap:0.5rem; flex-wrap: wrap;">
                        <a href="<?= base_url('students' . (!empty($currentYear) ? '?year_level=' . urlencode($currentYear) : '')) ?>"
                           class="btn btn-sm <?= empty($show) ? 'btn-primary' : 'btn-outline-secondary' ?>">
                            Active
                        </a>
                        <a href="<?= base_url('students?show=graduated' . (!empty($currentYear) ? '&year_level=' . urlencode($currentYear) : '')) ?>"
                           class="btn btn-sm <?= ($show ?? '') === 'graduated' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                            <i class="fas fa-graduation-cap mr-1"></i> Graduated
                        </a>
                        <a href="<?= base_url('students?show=inactive' . (!empty($currentYear) ? '&year_level=' . urlencode($currentYear) : '')) ?>"
                           class="btn btn-sm <?= ($show ?? '') === 'inactive' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                            <i class="fas fa-user-slash mr-1"></i> Inactive
                        </a>
                        <a href="<?= base_url('students?show=all' . (!empty($currentYear) ? '&year_level=' . urlencode($currentYear) : '')) ?>"
                           class="btn btn-sm <?= ($show ?? '') === 'all' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                            All
                        </a>
                        <span class="mx-1" style="border-left: 1px solid #cbd5e1; height: 24px; display: inline-block;"></span>
                        <button type="button" class="btn btn-success btn-sm" id="btnOpenReport">
                            <i class="fas fa-file-alt mr-1"></i> Report
                        </button>
                        <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#promotionModal">
                            <i class="fas fa-graduation-cap mr-1"></i> Promote
                        </button>
                        <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#importCsvModal">
                            <i class="fas fa-file-import mr-1"></i> Import CSV
                        </button>
                        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#createStudentModal">
                            <i class="fas fa-user-plus mr-1"></i> Add Student
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Search & Year Level Filter Bar -->
                    <div class="d-flex flex-wrap align-items-center justify-content-between mb-3" style="gap: 12px;">
                        <div class="flex-grow-1" style="min-width: 260px; max-width: 480px;">
                            <div class="input-group st-search">
                                <input type="text" id="searchStudent" class="form-control"
                                       placeholder="Search by ID, name, course, or section..." autocomplete="off">
                                <div class="input-group-append">
                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                            <span class="text-muted small font-weight-bold mr-2">YEAR LEVEL:</span>
                            <?php
                                $baseFilterUrl = 'students' . (!empty($show) ? '?show=' . urlencode($show) : '');
                                $sep = !empty($show) ? '&' : '?';
                            ?>
                            <a href="<?= base_url($baseFilterUrl) ?>"
                               class="filter-pill btn btn-sm <?= empty($currentYear) ? 'btn-primary shadow-sm text-white' : 'btn-outline-secondary border-0' ?>">All</a>

                            <?php for($i=1; $i<=4; $i++): ?>
                                <a href="<?= base_url($baseFilterUrl . $sep . 'year_level=' . $i) ?>"
                                   class="filter-pill btn btn-sm <?= ($currentYear ?? '') == $i ? 'btn-primary shadow-sm text-white' : 'btn-outline-secondary border-0' ?>">
                                   <?= $i . ($i==1?'st':($i==2?'nd':($i==3?'rd':'th'))) ?> Year
                                </a>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="studentTableParent">
                            <thead>
                                <tr>
                                    <th width="70">Photo</th>
                                    <th>Student ID</th>
                                    <th>Name</th>
                                    <th>Course</th>
                                    <th>Year</th>
                                    <th>Points</th>
                                    <th width="100">Status</th>
                                    <th width="180" class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="studentTable">
                                <?php
                                    $groupYear = null;
                                    foreach ($students as $student):
                                        $thisYear = (int) $student['year_level'];

                                        if ($groupYear !== $thisYear) {
                                            $groupYear = $thisYear;
                                            $yearLabel = $thisYear . ($thisYear == 1 ? 'st' : ($thisYear == 2 ? 'nd' : ($thisYear == 3 ? 'rd' : 'th'))) . ' Year Students';
                                ?>
                                    <tr class="year-group-header" data-year="<?= esc($thisYear) ?>">
                                        <td colspan="8">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-layer-group mr-2" style="font-size: 0.9rem;"></i>
                                                <span><?= $yearLabel ?></span>
                                            </div>
                                        </td>
                                    </tr>
                                <?php } ?>

                                    <?php
                                        $searchString = strtolower(esc(
                                            ($student['student_id'] ?? '') . ' ' .
                                            ($student['first_name'] ?? '') . ' ' .
                                            ($student['middle_name'] ?? '') . ' ' .
                                            ($student['last_name'] ?? '') . ' ' .
                                            ($student['course'] ?? '') . ' ' .
                                            ($student['section'] ?? '') . ' ' .
                                            ($student['year_level'] ?? '') . ' ' .
                                            ($student['status'] ?? '') . ' ' .
                                            ($student['enrollment_status'] ?? '') . ' ' .
                                            ($student['email'] ?? '')
                                        ));

                                        $rowData = [
                                            'student_id'        => $student['student_id'] ?? '',
                                            'first_name'        => $student['first_name'] ?? '',
                                            'middle_name'       => $student['middle_name'] ?? '',
                                            'last_name'         => $student['last_name'] ?? '',
                                            'course'            => $student['course'] ?? '',
                                            'year_level'        => $student['year_level'] ?? '',
                                            'section'           => $student['section'] ?? '',
                                            'email'             => $student['email'] ?? '',
                                            'student_photo'     => $student['student_photo'] ?? '',
                                            'points_balance'    => $student['points_balance'] ?? 0,
                                            'status'            => $student['status'] ?? 'active',
                                            'enrollment_status' => $student['enrollment_status'] ?? 'active',
                                        ];
                                    ?>
                                    <tr class="st-table-row"
                                        data-search="<?= $searchString ?>"
                                        data-row='<?= htmlspecialchars(json_encode($rowData), ENT_QUOTES, "UTF-8") ?>'
                                        onclick="rowClickGuard(event, this)">
                                        <td class="text-center">
                                            <?php if (!empty($student['student_photo'])): ?>
                                                <img src="<?= base_url('uploads/students/' . $student['student_photo']) ?>" class="st-photo-thumb">
                                            <?php else: ?>
                                                <img src="<?= base_url('uploads/students/default-user.png') ?>" class="st-photo-thumb">
                                            <?php endif; ?>
                                        </td>

                                        <td><?= esc($student['student_id']) ?></td>
                                        <td>
                                            <strong><?= esc($student['first_name'] . ' ' . $student['last_name']) ?></strong>
                                            <br>
                                            <span class="text-muted small"><?= esc($student['email'] ?? '') ?></span>
                                        </td>
                                        <td><?= esc($student['course']) ?></td>
                                        <td><?= esc($student['year_level']) ?></td>
                                        <td><?= number_format($student['points_balance']) ?></td>
                                        <td>
                                            <?php if (($student['enrollment_status'] ?? 'active') === 'graduated'): ?>
                                                <span class="badge badge-pill-info" style="background:#dcfce7; color:#166534;">
                                                    <i class="fas fa-graduation-cap mr-1"></i>Graduated
                                                </span>
                                            <?php elseif ($student['status'] == 'active'): ?>
                                                <span class="badge badge-pill-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge badge-pill-danger">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-right">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-secondary btnQuickEdit"
                                                    data-id="<?= esc($student['student_id']) ?>"
                                                    title="Edit student">
                                                <i class="fas fa-pen"></i>
                                            </button>

                                            <?php if (($student['enrollment_status'] ?? 'active') === 'graduated'): ?>
                                                <a href="<?= base_url('students/restore/' . $student['student_id']) ?>"
                                                   class="btn btn-sm btn-outline-success btnRestore ml-1"
                                                   title="Restore to active">
                                                    <i class="fas fa-undo"></i>
                                                </a>
                                            <?php else: ?>
                                                <?php if ((int) $student['year_level'] === 4): ?>
                                                    <a href="<?= base_url('students/graduate/' . $student['student_id']) ?>"
                                                       class="btn btn-sm btn-outline-info btnGraduate ml-1"
                                                       title="Mark as graduated">
                                                        <i class="fas fa-graduation-cap"></i>
                                                    </a>
                                                <?php endif; ?>

                                                <?php if ($student['status'] == 'active'): ?>
                                                    <a href="<?= base_url('students/deactivate/' . $student['student_id']) ?>"
                                                       class="btn btn-sm btn-outline-danger btnDeactivate ml-1"
                                                       title="Deactivate student">
                                                        <i class="fas fa-user-slash"></i>
                                                    </a>
                                                <?php else: ?>
                                                    <a href="<?= base_url('students/activate/' . $student['student_id']) ?>"
                                                       class="btn btn-sm btn-outline-success btnActivate ml-1"
                                                       title="Activate student">
                                                        <i class="fas fa-user-check"></i>
                                                    </a>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                                <?php if (empty($students)): ?>
                                    <tr id="noDataRow">
                                        <td colspan="8" class="text-center py-5 text-muted">
                                            <i class="fas fa-user-graduate fa-3x mb-3 text-muted" style="opacity: 0.3;"></i>
                                            <h6 class="text-muted font-weight-bold">No student records found.</h6>
                                            <small class="text-muted"><?= !empty($currentYear) ? 'No students found for Year ' . esc($currentYear) . '.' : 'No students found for this filter.' ?></small>
                                        </td>
                                    </tr>
                                <?php endif; ?>

                                <tr id="noResultsRow" style="display:none;">
                                    <td colspan="8" class="text-center py-5">
                                        <i class="fas fa-search fa-3x mb-3 text-muted" style="opacity: 0.3;"></i>
                                        <h6 class="text-muted font-weight-bold">No students match your search.</h6>
                                        <small class="text-muted">Try searching by ID, name, course, or section.</small>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<!-- ============================================
     VIEW STUDENT MODAL
     ============================================ -->
<div class="modal fade" id="viewStudentModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 540px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header border-0 py-3 px-4"
                 style="background: linear-gradient(135deg, #3b82f6, #2563eb); color: #fff;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-user-circle mr-2" style="font-size: 1.2rem;"></i>
                    <h6 class="modal-title font-weight-bold mb-0" style="color:#fff; font-size: 1rem;">Student Information</h6>
                </div>
                <button type="button" class="close text-white ml-auto" data-dismiss="modal"
                        style="opacity: 0.9; font-size: 1.5rem; line-height: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0 bg-white">
                <div class="d-flex align-items-center px-4 py-3"
                     style="background:#f8fafc; border-bottom:1px solid #f1f5f9;">
                    <div class="stv-avatar mr-3" id="stv_avatar"></div>
                    <div class="flex-grow-1">
                        <div class="font-weight-bold text-dark" style="font-size: 1rem;" id="stv_fullname">—</div>
                        <small class="text-muted font-weight-bold d-block" id="stv_id">—</small>
                        <div id="stv_status">—</div>
                    </div>
                    <div class="text-right ml-3">
                        <div class="font-weight-bold text-primary" style="font-size: 1.3rem;" id="stv_points">0</div>
                        <small class="text-muted text-uppercase font-weight-bold" style="font-size: 0.65rem;">Points</small>
                    </div>
                </div>
                <div class="px-4 py-3">
                    <div class="stv-section-title">Academic</div>
                    <div class="stv-row"><span class="stv-label">Course</span><span class="stv-value" id="stv_course">—</span></div>
                    <div class="stv-row"><span class="stv-label">Year Level</span><span class="stv-value" id="stv_year">—</span></div>
                    <div class="stv-row"><span class="stv-label">Section</span><span class="stv-value" id="stv_section">—</span></div>

                    <div class="stv-section-title">Personal</div>
                    <div class="stv-row"><span class="stv-label">First Name</span><span class="stv-value" id="stv_first">—</span></div>
                    <div class="stv-row"><span class="stv-label">Middle Name</span><span class="stv-value" id="stv_middle">—</span></div>
                    <div class="stv-row"><span class="stv-label">Last Name</span><span class="stv-value" id="stv_last">—</span></div>

                    <div class="stv-section-title">Contact</div>
                    <div class="stv-row"><span class="stv-label">Email</span><span class="stv-value" id="stv_email">—</span></div>
                </div>
            </div>
            <div class="modal-footer bg-light border-0 py-2 px-4">
                <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4 font-weight-bold"
                        data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================
     QUICK EDIT MODAL
     ============================================ -->
<div class="modal fade" id="quickEditModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 620px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header border-0 py-3 px-4"
                 style="background: linear-gradient(135deg, #3b82f6, #2563eb); color: #fff;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-pen mr-2" style="font-size: 1.1rem;"></i>
                    <h6 class="modal-title font-weight-bold mb-0" style="color:#fff; font-size: 1rem;">Edit Student</h6>
                </div>
                <button type="button" class="close text-white ml-auto" data-dismiss="modal"
                        style="opacity: 0.9; font-size: 1.5rem; line-height: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0 bg-white" id="quickEditBody">
                <div class="text-center text-muted py-5">
                    <i class="fas fa-spinner fa-spin mr-1"></i> Loading...
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================
     IMPORT CSV MODAL
     ============================================ -->
<div class="modal fade" id="importCsvModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header border-0 py-3 px-4"
                 style="background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-file-import mr-2" style="font-size: 1.2rem;"></i>
                    <div>
                        <h6 class="modal-title font-weight-bold mb-0" style="color:#fff; font-size: 1rem;">
                            Import Students from CSV
                        </h6>
                        <small style="color: rgba(255,255,255,0.85); font-size: 0.78rem;">
                            Bulk add students from a spreadsheet
                        </small>
                    </div>
                </div>
                <button type="button" class="close text-white ml-auto" data-dismiss="modal"
                        style="opacity: 0.9; font-size: 1.5rem; line-height: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0 bg-white" id="importCsvBody">
                <div class="text-center text-muted py-5">
                    <i class="fas fa-spinner fa-spin mr-1"></i> Loading...
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================
     PROMOTION MODAL
     ============================================ -->
<div class="modal fade" id="promotionModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header border-0 py-3 px-4"
                 style="background: linear-gradient(135deg, #0ea5e9, #0284c7); color: #fff;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-graduation-cap mr-2" style="font-size: 1.2rem;"></i>
                    <div>
                        <h6 class="modal-title font-weight-bold mb-0" style="color:#fff; font-size: 1rem;">
                            Year-End Promotion
                        </h6>
                        <small style="color: rgba(255,255,255,0.85); font-size: 0.78rem;">
                            Promote all active students by one year level
                        </small>
                    </div>
                </div>
                <button type="button" class="close text-white ml-auto" data-dismiss="modal"
                        style="opacity: 0.9; font-size: 1.5rem; line-height: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0 bg-white" id="promotionBody">
                <div class="text-center text-muted py-5">
                    <i class="fas fa-spinner fa-spin mr-1"></i> Loading...
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================
     ENHANCED REPORT MODAL
     ============================================ -->
<div class="modal fade" id="reportModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">

            <div class="report-modal-header">
                <div class="d-flex align-items-center">
                    <div class="report-header-icon mr-3">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="report-header-text">
                        <h5>Student Report</h5>
                        <small>Generate and print student lists by section and year level</small>
                    </div>
                </div>
                <button type="button" class="report-close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body p-4">
                <div class="report-filter-panel">
                    <div class="row align-items-end">
                        <div class="col-md-3 mb-2">
                            <label class="report-filter-label" for="reportSection">
                                <i class="fas fa-users mr-1 text-muted"></i> Section
                            </label>
                            <select id="reportSection" class="form-control report-filter-select">
                                <option value="">All Sections</option>
                                <?php
                                    $sections = array_unique(array_column($students, 'section'));
                                    sort($sections);
                                    foreach ($sections as $sec):
                                        if (!empty($sec)):
                                ?>
                                <option value="<?= esc($sec) ?>"><?= esc($sec) ?></option>
                                <?php endif; endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="report-filter-label" for="reportYear">
                                <i class="fas fa-layer-group mr-1 text-muted"></i> Year Level
                            </label>
                            <select id="reportYear" class="form-control report-filter-select">
                                <option value="">All Year Levels</option>
                                <?php
                                    $years = array_unique(array_column($students, 'year_level'));
                                    sort($years);
                                    foreach ($years as $yr):
                                        if (!empty($yr)):
                                ?>
                                <option value="<?= esc($yr) ?>"><?= esc($yr) ?></option>
                                <?php endif; endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="report-filter-label" for="reportSemester">
                                <i class="fas fa-calendar-alt mr-1 text-muted"></i> Semester
                            </label>
                            <select id="reportSemester" class="form-control report-filter-select">
                                <option value="1ST SEMESTER" selected>1st Semester</option>
                                <option value="2ND SEMESTER">2nd Semester</option>
                                <option value="SUMMER">Summer</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="report-filter-label" for="reportAcademicYear">
                                <i class="fas fa-calendar-check mr-1 text-muted"></i> Academic Year
                            </label>
                            <input type="text" id="reportAcademicYear"
                                   class="form-control report-filter-select"
                                   value="2025-2026" placeholder="e.g. 2025-2026" autocomplete="off">
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-12 d-flex justify-content-end" style="gap:0.5rem;">
                            <button type="button" class="report-generate-btn" id="btnGenerateReport">
                                <i class="fas fa-bolt"></i> Generate
                            </button>
                            <button type="button" class="report-pdf-btn" id="btnPdfReport" style="display:none;">
                                <i class="fas fa-file-pdf"></i> Save as PDF
                            </button>
                            <button type="button" class="report-print-btn" id="btnPrintReport" style="display:none;">
                                <i class="fas fa-print"></i> Print
                            </button>
                        </div>
                    </div>
                </div>

                <div id="reportOutput" style="display:none;">
                    <div class="report-output-card">
                        <div class="report-output-header">
                            <div>
                                <h6 id="reportTitle">Student Report</h6>
                                <small id="reportSubtitle"></small>
                            </div>
                            <span class="report-count-badge" id="reportCount"></span>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="reportTable" style="font-size:0.875rem;">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Student ID</th>
                                        <th>Name</th>
                                        <th>Course</th>
                                        <th>Year</th>
                                        <th>Section</th>
                                        <th>Points</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="reportTableBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="reportEmpty" style="display:none;">
                    <div class="report-empty-state">
                        <i class="fas fa-users"></i>
                        <h6>No students match the selected filters</h6>
                        <small>Try adjusting your section or year level filter.</small>
                    </div>
                </div>

                <div id="reportInitialEmpty">
                    <div class="report-empty-state">
                        <i class="fas fa-file-alt"></i>
                        <h6>Ready to generate a report</h6>
                        <small>Pick a section and/or year level above, then click <b>Generate</b>.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// ============================================
// 1. ROW CLICK GUARD
// ============================================
function rowClickGuard(e, row) {
    if (e.target.closest('button') || e.target.closest('a')) return;
    openStudentViewModal(row);
}

// ============================================
// 2. EVENT DELEGATION
// ============================================
document.addEventListener("DOMContentLoaded", function () {
    const studentTable = document.getElementById('studentTable');
    if (!studentTable) return;

    studentTable.addEventListener('click', function (e) {
        const editBtn       = e.target.closest('.btnQuickEdit');
        const deactivateBtn = e.target.closest('.btnDeactivate');
        const activateBtn   = e.target.closest('.btnActivate');
        const graduateBtn   = e.target.closest('.btnGraduate');
        const restoreBtn    = e.target.closest('.btnRestore');

        // EDIT
        if (editBtn) {
            e.preventDefault();
            e.stopPropagation();

            let id   = editBtn.dataset.id;
            let body = document.getElementById('quickEditBody');

            body.innerHTML = '<div class="text-center text-muted py-5"><i class="fas fa-spinner fa-spin mr-1"></i> Loading...</div>';
            $('#quickEditModal').modal('show');

            fetch("<?= base_url('students/editModal/') ?>/" + id, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => {
                if (!res.ok) throw new Error('HTTP ' + res.status);
                return res.text();
            })
            .then(html => { body.innerHTML = html; })
            .catch(err => {
                console.error('Edit modal error:', err);
                body.innerHTML = '<div class="text-center text-danger py-5">Failed to load student data.</div>';
            });
            return;
        }

        // DEACTIVATE
        if (deactivateBtn) {
            e.preventDefault();
            e.stopPropagation();
            let url = deactivateBtn.href;
            Swal.fire({
                title: 'Deactivate Student?',
                text: 'This student will no longer be active.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Yes, Deactivate'
            }).then((result) => { if (result.isConfirmed) window.location.href = url; });
            return;
        }

        // ACTIVATE
        if (activateBtn) {
            e.preventDefault();
            e.stopPropagation();
            let url = activateBtn.href;
            Swal.fire({
                title: 'Activate Student?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                confirmButtonText: 'Yes, Activate'
            }).then((result) => { if (result.isConfirmed) window.location.href = url; });
            return;
        }

        // GRADUATE
        if (graduateBtn) {
            e.preventDefault();
            e.stopPropagation();
            let url = graduateBtn.href;
            Swal.fire({
                title: 'Mark as Graduated?',
                html: 'This student will be moved to the <b>Graduated</b> list.<br>They will no longer appear in the active student list.',
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Mark Graduated'
            }).then((result) => { if (result.isConfirmed) window.location.href = url; });
            return;
        }

        // RESTORE
        if (restoreBtn) {
            e.preventDefault();
            e.stopPropagation();
            let url = restoreBtn.href;
            Swal.fire({
                title: 'Restore this student?',
                text: 'This student will be moved back to the Active list.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3b82f6',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Restore'
            }).then((result) => { if (result.isConfirmed) window.location.href = url; });
            return;
        }
    });
});

// ============================================
// 3. VIEW STUDENT MODAL
// ============================================
function openStudentViewModal(row) {
    const data = JSON.parse(row.getAttribute('data-row'));

    const avatar = document.getElementById('stv_avatar');
    if (data.student_photo) {
        avatar.innerHTML = '<img src="<?= base_url('uploads/students/') ?>/' + data.student_photo + '" alt="Photo">';
    } else {
        const initials = ((data.first_name || 'S').charAt(0) + (data.last_name || 'T').charAt(0)).toUpperCase();
        avatar.textContent = initials;
    }

    const fullName = [data.first_name, data.middle_name, data.last_name].filter(Boolean).join(' ');
    document.getElementById('stv_fullname').textContent = fullName || '—';
    document.getElementById('stv_id').textContent       = data.student_id || '—';
    document.getElementById('stv_points').textContent   = Number(data.points_balance || 0).toLocaleString();

    const statusEl = document.getElementById('stv_status');
    if (data.enrollment_status === 'graduated') {
        statusEl.innerHTML = '<span class="badge badge-pill-info mt-1" style="background:#dcfce7; color:#166534;"><i class="fas fa-graduation-cap mr-1"></i>Graduated</span>';
    } else {
        statusEl.innerHTML = data.status === 'active'
            ? '<span class="badge badge-pill-success mt-1">Active</span>'
            : '<span class="badge badge-pill-danger mt-1">Inactive</span>';
    }

    document.getElementById('stv_course').textContent  = data.course || '—';
    document.getElementById('stv_year').textContent    = data.year_level ? ('Year ' + data.year_level) : '—';
    document.getElementById('stv_section').textContent = data.section || '—';
    document.getElementById('stv_first').textContent   = data.first_name || '—';
    document.getElementById('stv_middle').textContent  = data.middle_name || '—';
    document.getElementById('stv_last').textContent    = data.last_name || '—';
    document.getElementById('stv_email').textContent   = data.email || '—';

    $('#viewStudentModal').modal('show');
}

// ============================================
// 4. REAL-TIME SEARCH + HIGHLIGHT
// ============================================
document.addEventListener("DOMContentLoaded", function () {
    const input = document.getElementById('searchStudent');
    const rows  = document.querySelectorAll('.st-table-row');
    const noRes = document.getElementById('noResultsRow');

    if (!input) return;

    rows.forEach(row => {
        row.querySelectorAll('td').forEach(td => {
            if (!td.hasAttribute('data-original')) {
                td.setAttribute('data-original', td.innerHTML);
            }
        });
    });

    function escapeRegex(str) {
        return str.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    function highlightCell(cell, term) {
        cell.innerHTML = cell.getAttribute('data-original');
        if (!term) return;

        const walker = document.createTreeWalker(cell, NodeFilter.SHOW_TEXT, null, false);
        const textNodes = [];
        let node;
        while ((node = walker.nextNode())) {
            if (node.nodeValue.trim() !== '' && new RegExp(escapeRegex(term), 'i').test(node.nodeValue)) {
                textNodes.push(node);
            }
        }
        textNodes.forEach(node => {
            const span = document.createElement('span');
            span.innerHTML = node.nodeValue.replace(
                new RegExp('(' + escapeRegex(term) + ')', 'gi'),
                '<span class="st-highlight">$1</span>'
            );
            node.parentNode.replaceChild(span, node);
        });
    }

    input.addEventListener('input', function () {
        const q = this.value.toLowerCase().trim();
        let visible = 0;

        rows.forEach(row => {
            const haystack = (row.getAttribute('data-search') || '').toLowerCase();
            if (haystack.includes(q)) {
                row.classList.remove('st-hidden');
                visible++;
                row.querySelectorAll('td').forEach((cell, idx) => {
                    if (idx < 7) highlightCell(cell, q);
                });
            } else {
                row.classList.add('st-hidden');
                row.querySelectorAll('td').forEach(cell => {
                    if (cell.hasAttribute('data-original')) {
                        cell.innerHTML = cell.getAttribute('data-original');
                    }
                });
            }
        });

        document.querySelectorAll('.year-group-header').forEach(header => {
            let hasVisibleStudents = false;
            let next = header.nextElementSibling;

            while (next && !next.classList.contains('year-group-header')) {
                if (next.classList.contains('st-table-row') && !next.classList.contains('st-hidden')) {
                    hasVisibleStudents = true;
                    break;
                }
                next = next.nextElementSibling;
            }

            header.style.display = hasVisibleStudents ? '' : 'none';
        });

        if (q === '') {
            rows.forEach(row => {
                row.querySelectorAll('td').forEach(cell => {
                    if (cell.hasAttribute('data-original')) {
                        cell.innerHTML = cell.getAttribute('data-original');
                    }
                });
            });
            document.querySelectorAll('.year-group-header').forEach(h => h.style.display = '');
        }

        if (noRes) {
            noRes.style.display = (visible === 0 && rows.length > 0) ? '' : 'none';
        }
    });
});

// ============================================
// 5. LAZY-LOAD IMPORT CSV MODAL
// ============================================
document.addEventListener("DOMContentLoaded", function () {
    $('#importCsvModal').on('show.bs.modal', function () {
        const body = document.getElementById('importCsvBody');
        if (!body.dataset.loaded) {
            body.innerHTML = '<div class="text-center text-muted py-5"><i class="fas fa-spinner fa-spin mr-1"></i> Loading...</div>';

            fetch("<?= base_url('students/import') ?>", {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.text())
            .then(html => {
                body.innerHTML = html;
                body.dataset.loaded = 'true';
                // ✅ Attach handlers AFTER the HTML has been injected
                setTimeout(initImportCsvHandlers, 50);
            })
            .catch(err => {
                console.error('Import modal error:', err);
                body.innerHTML = '<div class="text-center text-danger py-5">Failed to load import form.</div>';
            });
        }
    });

    $('#importCsvModal').on('hidden.bs.modal', function () {
        document.getElementById('importCsvBody').dataset.loaded = '';
    });
});

// ============================================
// 5b. IMPORT CSV HANDLERS (runs after AJAX injection)
// ============================================
function initImportCsvHandlers() {
    const root = document.getElementById('importCsvModal');
    if (!root) return;

    const uploadZone     = root.querySelector('#uploadZone');
    const csvFile        = root.querySelector('#csvFile');
    const fileInfo       = root.querySelector('#fileInfo');
    const fileName       = root.querySelector('#fileName');
    const fileSize       = root.querySelector('#fileSize');
    const btnPreview     = root.querySelector('#btnPreview');
    const btnImport      = root.querySelector('#btnImport');
    const btnBack        = root.querySelector('#btnBack');
    const btnDone        = root.querySelector('#btnDone');
    const defaultSection = root.querySelector('#defaultSection');
    const courseInput    = root.querySelector('#course');

    const step1 = root.querySelector('#importStep1');
    const step2 = root.querySelector('#importStep2');
    const step3 = root.querySelector('#importStep3');

    const previewBody = root.querySelector('#previewBody');

    if (!uploadZone || !csvFile || !btnPreview) {
        console.warn('[Import CSV] Elements not found.');
        return;
    }

    console.log('[Import CSV] Handlers attached.');

    let uploadedFile = null;
    let previewRows  = [];

    // Reset to pristine state every time the modal loads
    uploadZone.addEventListener('click', () => csvFile.click());

    uploadZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadZone.classList.add('dragover');
    });
    uploadZone.addEventListener('dragleave', () => {
        uploadZone.classList.remove('dragover');
    });
    uploadZone.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadZone.classList.remove('dragover');
        if (e.dataTransfer.files.length > 0) {
            csvFile.files = e.dataTransfer.files;
            handleFile();
        }
    });

    csvFile.addEventListener('change', handleFile);

    function handleFile() {
        const file = csvFile.files[0];
        if (!file) return;

        fileName.textContent = file.name;
        fileSize.textContent = (file.size / 1024).toFixed(1) + ' KB';
        fileInfo.style.display = 'block';
        btnPreview.disabled = false;
    }

    // PREVIEW
    btnPreview.addEventListener('click', function () {
        const file = csvFile.files[0];
        if (!file) return;

        const formData = new FormData();
        formData.append('csv_file', file);

        btnPreview.disabled = true;
        btnPreview.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Parsing...';

        fetch("<?= base_url('students/import/preview') ?>", {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            btnPreview.disabled = false;
            btnPreview.innerHTML = '<i class="fas fa-search mr-1"></i> Preview Data';

            if (!data.status) {
                alert(data.message || 'Failed to parse file.');
                return;
            }

            uploadedFile = data.file;
            previewRows  = data.rows;

            renderPreview(previewRows);

            step1.style.display = 'none';
            step2.style.display = 'block';

            btnPreview.style.display = 'none';
            btnBack.style.display    = 'inline-block';
            btnImport.style.display  = 'inline-block';
        })
        .catch(err => {
            console.error(err);
            btnPreview.disabled = false;
            btnPreview.innerHTML = '<i class="fas fa-search mr-1"></i> Preview Data';
            alert('Failed to parse the file.');
        });
    });

    function renderPreview(rows) {
        previewBody.innerHTML = '';
        let newCount = 0, dupCount = 0, errCount = 0;

        rows.forEach(r => {
            if (r._status === 'new') newCount++;
            else if (r._status === 'duplicate') dupCount++;
            else if (r._status === 'error') errCount++;

            previewBody.innerHTML += `
                <tr>
                    <td class="text-muted">${r._row}</td>
                    <td><span class="status-badge ${r._status}">${r._status}</span></td>
                    <td>${escapeHtml(r.student_id || '')}</td>
                    <td>${escapeHtml(r.last_name || '')}</td>
                    <td>${escapeHtml(r.first_name || '')}</td>
                    <td>${escapeHtml(r.year_level || '')}</td>
                    <td>${escapeHtml(r.section || '')}</td>
                </tr>
            `;
        });

        root.querySelector('#sumTotal').textContent = rows.length;
        root.querySelector('#sumNew').textContent   = newCount;
        root.querySelector('#sumDup').textContent   = dupCount;
        root.querySelector('#sumErr').textContent   = errCount;

        root.querySelector('#importCount').textContent = newCount;
        btnImport.disabled = (newCount === 0);
    }

    // IMPORT
    btnImport.addEventListener('click', function () {
        if (!uploadedFile) return;

        btnImport.disabled = true;
        btnImport.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Importing...';

        const formData = new FormData();
        formData.append('file', uploadedFile);
        formData.append('default_section', defaultSection.value);
        formData.append('course', courseInput.value);

        fetch("<?= base_url('students/import/process') ?>", {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            if (!data.status) {
                alert(data.message || 'Import failed.');
                btnImport.disabled = false;
                btnImport.innerHTML = '<i class="fas fa-check mr-1"></i> Import Students';
                return;
            }

            root.querySelector('#resInserted').textContent = data.inserted;
            root.querySelector('#resSkipped').textContent  = data.skipped;
            root.querySelector('#resFailed').textContent   = data.failed;

            if (data.errors && data.errors.length > 0) {
                root.querySelector('#resultErrors').style.display = 'block';
                root.querySelector('#resultErrorList').innerHTML =
                    data.errors.map(e => '<li>' + escapeHtml(e) + '</li>').join('');
            }

            step2.style.display = 'none';
            step3.style.display = 'block';

            btnBack.style.display   = 'none';
            btnImport.style.display = 'none';
            btnDone.style.display   = 'inline-block';
        })
        .catch(err => {
            console.error(err);
            btnImport.disabled = false;
            btnImport.innerHTML = '<i class="fas fa-check mr-1"></i> Import Students';
            alert('Import failed. Please try again.');
        });
    });

    // BACK
    btnBack.addEventListener('click', function () {
        resetToUpload();
    });

    // DONE — reload to show new students
    btnDone.addEventListener('click', function () {
        window.location.href = "<?= base_url('students') ?>";
    });

    function resetToUpload() {
        csvFile.value = '';
        uploadedFile = null;
        previewRows  = [];
        fileName.textContent = '';
        fileInfo.style.display = 'none';
        previewBody.innerHTML = '';

        step1.style.display = 'block';
        step2.style.display = 'none';
        step3.style.display = 'none';

        btnPreview.style.display = 'inline-block';
        btnPreview.disabled = true;
        btnPreview.innerHTML = '<i class="fas fa-search mr-1"></i> Preview Data';

        btnImport.style.display = 'none';
        btnImport.disabled = false;
        btnBack.style.display = 'none';
        btnDone.style.display = 'none';

        root.querySelector('#sumTotal').textContent = '0';
        root.querySelector('#sumNew').textContent   = '0';
        root.querySelector('#sumDup').textContent   = '0';
        root.querySelector('#sumErr').textContent   = '0';
    }

    function escapeHtml(text) {
        const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
        return String(text).replace(/[&<>"']/g, m => map[m]);
    }
}

// ============================================
// 5b. LAZY-LOAD PROMOTION MODAL
// ============================================
document.addEventListener("DOMContentLoaded", function () {
    $('#promotionModal').on('show.bs.modal', function () {
        const body = document.getElementById('promotionBody');
        if (!body.dataset.loaded) {
            body.innerHTML = '<div class="text-center text-muted py-5"><i class="fas fa-spinner fa-spin mr-1"></i> Loading...</div>';

            fetch("<?= base_url('students/promotion') ?>", {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.text())
            .then(html => {
                body.innerHTML = html;
                body.dataset.loaded = 'true';

                body.querySelectorAll('script').forEach(oldScript => {
                    const newScript = document.createElement('script');
                    Array.from(oldScript.attributes).forEach(attr => {
                        newScript.setAttribute(attr.name, attr.value);
                    });
                    newScript.textContent = oldScript.textContent;
                    document.body.appendChild(newScript);
                });
            })
            .catch(err => {
                console.error('Promotion modal error:', err);
                body.innerHTML = '<div class="text-center text-danger py-5">Failed to load promotion form.</div>';
            });
        }
    });

    $('#promotionModal').on('hidden.bs.modal', function () {
        document.getElementById('promotionBody').dataset.loaded = '';
    });
});

// ============================================
// 6. REPORT MODAL
// ============================================
(function () {
    var allStudents = <?= json_encode(array_map(function($s) {
        return [
            'student_id'     => $s['student_id'],
            'first_name'     => $s['first_name'],
            'last_name'      => $s['last_name'],
            'course'         => $s['course'],
            'year_level'     => $s['year_level'],
            'section'        => $s['section'],
            'points_balance' => $s['points_balance'],
            'status'         => $s['status'],
        ];
    }, $students)) ?>;

    var filteredStudents = [];

    document.getElementById('btnOpenReport').addEventListener('click', function () {
        document.getElementById('reportOutput').style.display        = 'none';
        document.getElementById('reportEmpty').style.display         = 'none';
        document.getElementById('reportInitialEmpty').style.display  = 'block';
        document.getElementById('btnPrintReport').style.display      = 'none';
        $('#reportModal').modal('show');
    });

    document.getElementById('btnGenerateReport').addEventListener('click', function () {
        var section = document.getElementById('reportSection').value.trim();
        var year    = document.getElementById('reportYear').value.trim();

        var filtered = allStudents.filter(function (s) {
            var matchSection = !section || s.section == section;
            var matchYear    = !year    || String(s.year_level) == String(year);
            return matchSection && matchYear;
        });

        filteredStudents = filtered.slice();

        var tbody = document.getElementById('reportTableBody');
        tbody.innerHTML = '';
        document.getElementById('reportInitialEmpty').style.display = 'none';

        if (filtered.length === 0) {
            document.getElementById('reportOutput').style.display = 'none';
            document.getElementById('reportEmpty').style.display  = 'block';
            document.getElementById('btnPrintReport').style.display = 'none';
            document.getElementById('btnPdfReport').style.display = 'none';
            return;
        }

        filtered.forEach(function (s, i) {
            var statusBadge = s.status === 'active'
                ? '<span class="badge badge-pill-success">Active</span>'
                : '<span class="badge badge-pill-danger">Inactive</span>';
            tbody.innerHTML += '<tr>' +
                '<td>' + (i + 1) + '</td>' +
                '<td>' + s.student_id + '</td>' +
                '<td>' + s.first_name + ' ' + s.last_name + '</td>' +
                '<td>' + s.course + '</td>' +
                '<td>' + s.year_level + '</td>' +
                '<td>' + s.section + '</td>' +
                '<td class="text-center">' + Number(s.points_balance).toLocaleString() + '</td>' +
                '<td>' + statusBadge + '</td>' +
                '</tr>';
        });

        var parts = [];
        if (section) parts.push('Section: ' + section);
        if (year)    parts.push('Year Level: ' + year);
        document.getElementById('reportTitle').textContent    = parts.length ? parts.join(' | ') : 'All Students';
        document.getElementById('reportSubtitle').textContent = 'Generated: ' + new Date().toLocaleDateString('en-PH', { year:'numeric', month:'long', day:'numeric' });
        document.getElementById('reportCount').textContent    = filtered.length + ' student' + (filtered.length !== 1 ? 's' : '');

        document.getElementById('reportEmpty').style.display   = 'none';
        document.getElementById('reportOutput').style.display  = 'block';
        document.getElementById('btnPrintReport').style.display = 'inline-flex';
        document.getElementById('btnPdfReport').style.display = 'inline-flex';
    });

 // ============================================
// SHARED PRINT/PDF FUNCTION FOR STUDENT REPORT
// ============================================
function generateStudentReportPDF(isPdfMode) {
    var semester     = (document.getElementById('reportSemester').value || '1ST SEMESTER').trim();
    var academicYear = (document.getElementById('reportAcademicYear').value || '2025-2026').trim();

    var printDateTime = new Date().toLocaleString('en-PH', {
        year:   'numeric', month:  'long',  day:    'numeric',
        hour:   '2-digit', minute: '2-digit', hour12: true
    });

    var reportRows = (filteredStudents && filteredStudents.length > 0)
                        ? filteredStudents.slice()
                        : allStudents.slice();

    reportRows.sort(function(a, b) {
        var ya = parseInt(a.year_level) || 0;
        var yb = parseInt(b.year_level) || 0;
        if (ya !== yb) return ya - yb;
        return (a.last_name || '').localeCompare(b.last_name || '');
    });

    var yearLabelMap = { 1: '1st Year', 2: '2nd Year', 3: '3rd Year', 4: '4th Year' };
    var letterSpace  = function(str) { return str.split('').join(' '); };

    var rowsHtml    = '';
    var currentYear = null;
    var counter     = 0;

    reportRows.forEach(function(s) {
        var thisYear = parseInt(s.year_level) || 0;

        if (thisYear !== currentYear) {
            currentYear = thisYear;
            var yearLabel = yearLabelMap[thisYear] || (thisYear + 'th Year');
            rowsHtml +=
                '<tr class="year-divider-row">' +
                '  <td colspan="7" class="year-divider-cell">' + letterSpace(yearLabel) + '</td>' +
                '</tr>';
        }

        counter++;
        var statusText  = s.status === 'active' ? 'Active' : 'Inactive';
        var statusClass = s.status === 'active' ? 'status-active' : 'status-inactive';

        rowsHtml +=
            '<tr>' +
            '  <td class="num-col">' + counter + '.</td>' +
            '  <td class="studentid-col">' + (s.student_id || '') + '</td>' +
            '  <td class="name-col">' + ((s.last_name || '') + ', ' + (s.first_name || '')) + '</td>' +
            '  <td class="center-col">' + (s.year_level || '') + '</td>' +
            '  <td class="center-col">' + (s.section || '') + '</td>' +
            '  <td class="points-col">' + Number(s.points_balance || 0).toLocaleString() + '</td>' +
            '  <td class="status-col ' + statusClass + '">' + statusText + '</td>' +
            '</tr>';
    });

    var reportTableHtml =
        '<table class="reg-table">' +
        '  <thead>' +
        '    <tr>' +
        '      <th class="num-col">#</th>' +
        '      <th class="studentid-col">STUDENT ID</th>' +
        '      <th class="name-col">NAME</th>' +
        '      <th class="center-col">YEAR</th>' +
        '      <th class="center-col">SECTION</th>' +
        '      <th class="points-col">POINTS</th>' +
        '      <th class="status-col">STATUS</th>' +
        '    </tr>' +
        '  </thead>' +
        '  <tbody>' +
        rowsHtml +
        '  </tbody>' +
        '</table>';

    var cpscUrl = '<?= base_url('assets/images/cpsc_logo.png') ?>';
    var cssoUrl = '<?= base_url('assets/images/csso.png') ?>';

    var win = window.open('', '_blank');

    win.document.write([
        '<!DOCTYPE html><html><head>',
        '<meta charset="UTF-8">',
        '<title>Student Report — CPSC CSSO</title>',
        '<style>',
        '  * { box-sizing: border-box; margin: 0; padding: 0; }',
        '  body { font-family: "Times New Roman", Times, serif; font-size: 11px; color: #111; padding: 70px 30px 22px 30px; }',

        /* ---- Top toolbar (only visible on screen, hidden on print) ---- */
        '  .screen-toolbar {',
        '    position: fixed; top: 0; left: 0; right: 0;',
        '    background: #1e293b; color: #fff; padding: 12px 20px;',
        '    display: flex; align-items: center; justify-content: space-between;',
        '    font-family: Arial, sans-serif; z-index: 9999;',
        '    box-shadow: 0 2px 8px rgba(0,0,0,0.15);',
        '  }',
        '  .screen-toolbar .tb-left { display: flex; align-items: center; gap: 10px; }',
        '  .screen-toolbar .tb-title { font-size: 0.9rem; font-weight: 700; }',
        '  .screen-toolbar .tb-hint { font-size: 0.75rem; color: #94a3b8; }',
        '  .screen-toolbar button {',
        '    border: none; padding: 8px 18px; border-radius: 8px;',
        '    font-weight: 700; font-size: 0.85rem; cursor: pointer;',
        '    display: inline-flex; align-items: center; gap: 6px;',
        '    transition: all 0.2s;',
        '  }',
        '  .btn-download { background: #10b981; color: #fff; }',
        '  .btn-download:hover { background: #059669; }',
        '  .btn-print-now { background: #3b82f6; color: #fff; }',
        '  .btn-print-now:hover { background: #2563eb; }',
        '  .btn-close { background: #64748b; color: #fff; }',
        '  .btn-close:hover { background: #475569; }',

        /* ---- Hint banner ---- */
        '  .pdf-hint {',
        '    position: fixed; top: 70px; left: 50%; transform: translateX(-50%);',
        '    background: #eff6ff; border: 1px solid #93c5fd; color: #1e40af;',
        '    padding: 10px 20px; border-radius: 8px; font-family: Arial, sans-serif;',
        '    font-size: 12px; font-weight: 600; z-index: 9998;',
        '    box-shadow: 0 4px 12px rgba(0,0,0,0.1);',
        '    animation: hintPulse 1.5s ease-in-out infinite;',
        '  }',
        '  @keyframes hintPulse {',
        '    0%, 100% { transform: translateX(-50%) scale(1); }',
        '    50% { transform: translateX(-50%) scale(1.03); }',
        '  }',

        /* ---- Letterhead ---- */
        '  .lh-wrap { display: flex; align-items: center; justify-content: space-between; padding-bottom: 8px; margin-bottom: 10px; }',
        '  .lh-logo { width: 85px; height: 85px; object-fit: contain; flex-shrink: 0; }',
        '  .lh-center { flex: 1; text-align: center; padding: 0 12px; }',
        '  .lh-republic { font-size: 10px; color: #222; margin-bottom: 2px; font-family: Arial, sans-serif; }',
        '  .lh-school { font-size: 15px; font-weight: bold; color: #000; text-transform: uppercase; letter-spacing: 0.03em; line-height: 1.3; margin-bottom: 2px; font-family: Arial, sans-serif; }',
        '  .lh-campus { font-size: 10px; color: #333; font-family: Arial, sans-serif; margin-bottom: 6px; }',
        '  .sub-header { text-align: center; margin: 8px 0 4px 0; }',
        '  .sub-header .office { font-size: 12px; font-weight: bold; font-family: Arial, sans-serif; margin-bottom: 2px; }',
        '  .sub-header .main-campus { font-size: 10px; color: #333; font-family: Arial, sans-serif; font-weight: bold; margin-bottom: 2px; }',
        '  .sub-header .doc-title { font-size: 11px; font-weight: bold; font-family: Arial, sans-serif; margin-bottom: 2px; }',
        '  .sub-header .institute { font-size: 10px; font-weight: bold; font-family: Arial, sans-serif; margin-bottom: 2px; }',
        '  .sub-header .semester { font-size: 9.5px; color: #333; font-family: Arial, sans-serif; font-weight: bold; }',
        '  .top-divider { border-top: 1.5px solid #000; margin: 6px 0 10px 0; }',
        '  .course-title { text-align: center; font-size: 12px; font-weight: bold; font-family: Arial, sans-serif; letter-spacing: 0.15em; margin: 12px 0 12px 0; }',
        '  .reg-table { width: 100%; border-collapse: collapse; margin-top: 6px; font-family: Arial, sans-serif; }',
        '  .reg-table thead th { background: #fff; border-top: 2px solid #000; border-bottom: 1.5px solid #000; font-size: 9.5px; font-weight: bold; text-transform: uppercase; padding: 8px 4px; text-align: left; letter-spacing: 0.03em; }',
        '  .reg-table tbody td { padding: 3px 4px; font-size: 10px; vertical-align: top; }',
        '  .num-col { width: 6%; text-align: left; }',
        '  .studentid-col { width: 16%; text-align: left; }',
        '  .name-col { width: 30%; text-align: left; }',
        '  .center-col { width: 8%; text-align: center; }',
        '  .points-col { width: 12%; text-align: center; }',
        '  .status-col { width: 12%; text-align: center; }',
        '  .status-active { color: #059669; font-weight: 600; }',
        '  .status-inactive { color: #dc2626; font-weight: 600; }',
        '  @media print { .status-active, .status-inactive { color: #000 !important; } }',
        '  .year-divider-row td.year-divider-cell { text-align: center; font-weight: bold; font-size: 11.5px; padding: 14px 4px 6px 4px; letter-spacing: 0.1em; }',
        '  .prepared-block { margin-top: 50px; display: flex; justify-content: flex-start; page-break-inside: avoid; }',
        '  .prepared-inner { text-align: left; min-width: 260px; }',
        '  .prepared-label { font-size: 11px; color: #222; margin-bottom: 36px; font-family: Arial, sans-serif; }',
        '  .prepared-name { font-size: 11px; font-weight: bold; font-family: Arial, sans-serif; text-transform: uppercase; border-top: 1px solid #111; padding-top: 3px; }',
        '  .prepared-sub { font-size: 10px; color: #333; margin-top: 1px; font-family: Arial, sans-serif; }',

        /* ---- Hide toolbar + hint when printing ---- */
        '  @media print {',
        '    body { padding: 10px 16px; }',
        '    .screen-toolbar, .pdf-hint { display: none !important; }',
        '    .lh-wrap { margin-bottom: 4px; }',
        '    .reg-table thead th { padding: 6px 4px; }',
        '  }',
        '</style>',
        '</head><body>',

        /* ---- Screen-only toolbar with buttons ---- */
        '<div class="screen-toolbar">',
        '  <div class="tb-left">',
        '    <span class="tb-title">📄 Student Report</span>',
        '    <span class="tb-hint">' + (isPdfMode ? 'Choose "Save as PDF" in the next dialog to save' : 'Ready to print') + '</span>',
        '  </div>',
        '  <div style="display:flex; gap:8px;">',
        (isPdfMode
            ? '<button class="btn-download" onclick="window.print()">💾 Save as PDF</button>'
            : '<button class="btn-print-now" onclick="window.print()">🖨️ Print</button>'
        ),
        '    <button class="btn-close" onclick="window.close()">✕ Close</button>',
        '  </div>',
        '</div>',

        /* ---- Hint banner (only in PDF mode) ---- */
        (isPdfMode
            ? '<div class="pdf-hint">💡 In the print dialog, choose <b>Save as PDF</b> as the destination, then click Save.</div>'
            : ''
        ),

        /* ---- Report content ---- */
        '<div class="lh-wrap">',
        '  <img class="lh-logo" src="' + cpscUrl + '" alt="CPSC Logo">',
        '  <div class="lh-center">',
        '    <div class="lh-republic">Republic of the Philippines</div>',
        '    <div class="lh-school">Camiguin Polytechnic State College</div>',
        '    <div class="lh-campus">Balbagon, Mambajao, Camiguin</div>',
        '  </div>',
        '  <img class="lh-logo" src="' + cssoUrl + '" alt="CSSO Logo">',
        '</div>',
        '<div class="sub-header">',
        '  <div class="office">Office of the CSSO</div>',
        '  <div class="main-campus">Main Campus</div>',
        '  <div class="doc-title">Official List of Enrollment</div>',
        '  <div class="institute">Institute of Engineering &amp; Computer Studies</div>',
        '  <div class="semester">' + semester + ', Academic Year ' + academicYear + '</div>',
        '</div>',
        '<div class="top-divider"></div>',
        '<div class="course-title">' + letterSpace('Bachelor of Science in Information Technology') + '</div>',
        reportTableHtml,
        '<div class="prepared-block">',
        '  <div class="prepared-inner">',
        '    <div class="prepared-label">Prepared By:</div>',
        '    <div class="prepared-name">Signature over Printed Name</div>',
        '    <div class="prepared-sub">Date &amp; Time: ' + printDateTime + '</div>',
        '  </div>',
        '</div>',
        '</body></html>'
    ].join(''));
    win.document.close();
}

// ============================================
// PRINT BUTTON
// ============================================
document.getElementById('btnPrintReport').addEventListener('click', function () {
    generateStudentReportPDF(false);
});

// ============================================
// ✅ SAVE AS PDF BUTTON
// ============================================
document.getElementById('btnPdfReport').addEventListener('click', function () {
    generateStudentReportPDF(true);
});
}());
</script>

<!-- Image Lightbox -->
<div id="imageLightbox" class="st-lightbox">
    <span class="close-lightbox">&times;</span>
    <img class="lightbox-content" id="fullImage">
    <div id="caption"></div>
</div>

<?= view('students/create_modal') ?>

<?= view('layouts/footer') ?>