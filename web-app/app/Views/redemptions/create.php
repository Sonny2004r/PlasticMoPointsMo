<?= view('layouts/header', [
    'title' => 'Create Redemption',
    'css'   => 'redemptions.css'
]) ?>

<?= view('layouts/navbar') ?>
<?= view('layouts/sidebar') ?>

<div class="content-wrapper rd-page">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="h4 mb-0">Create Redemption Request</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right mb-0">
                        <li class="breadcrumb-item"><a href="<?= base_url('redemptions') ?>">Redemptions</a></li>
                        <li class="breadcrumb-item active">Create</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted mb-0 small">
                Submit a point redemption request on behalf of a student.
            </p>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-gift mr-1"></i>
                                Redemption Details
                            </h3>
                        </div>

                        <form action="<?= base_url('redemptions/store') ?>" method="post">
                            <div class="card-body">

                                <div class="form-group">
                                    <label for="studentSelect">Student <span class="text-danger">*</span></label>
                                    <select class="form-control" name="student_id" id="studentSelect" required>
                                        <option value="">Select Student</option>
                                        <?php foreach ($students as $student): ?>
                                            <option value="<?= esc($student['student_id']) ?>"
                                                    data-points="<?= esc($student['points_balance']) ?>">
                                                <?= esc($student['student_id']) ?> - <?= esc($student['first_name']) ?> <?= esc($student['last_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="fineSelect">Fine <span class="text-danger">*</span></label>
                                    <select class="form-control" name="fine_id" id="fineSelect" required>
                                        <option value="">Select Fine</option>
                                        <?php foreach ($fines as $fine): ?>
                                            <option value="<?= esc($fine['fine_id']) ?>"
                                                    data-points="<?= esc($fine['required_points']) ?>">
                                                <?= esc($fine['fine_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <input type="hidden" name="points_used" id="points_used" value="0">

                                <hr class="my-4">

                                <h6 class="section-label mb-3">Redemption Summary</h6>

                                <div class="rd-summary">
                                    <div class="rd-summary-row">
                                        <span class="label">Current Points</span>
                                        <span class="value" id="current_points_display">0</span>
                                    </div>
                                    <div class="rd-summary-row">
                                        <span class="label">Required Points</span>
                                        <span class="value" id="required_points_display">0</span>
                                    </div>
                                    <div class="rd-summary-row total">
                                        <span class="label">Remaining Balance</span>
                                        <span class="value" id="remaining_points_display">0</span>
                                    </div>
                                </div>

                            </div>

                            <div class="card-footer d-flex">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i>
                                    Submit Request
                                </button>
                                <a href="<?= base_url('redemptions') ?>" class="btn btn-outline-secondary ml-2">
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-info-circle mr-1"></i>
                                Notes
                            </h3>
                        </div>
                        <div class="card-body">
                            <ul class="notes-list">
                                <li>Requests are submitted as Pending until approved</li>
                                <li>Points are only deducted once approved</li>
                                <li>Approving also marks the student's unpaid fines as paid</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    function computeBalance() {
        let current = parseInt(document.getElementById("current_points_display").textContent) || 0;
        let required = parseInt(document.getElementById("required_points_display").textContent) || 0;
        document.getElementById("remaining_points_display").textContent = current - required;
    }

    const studentSelect = document.getElementById("studentSelect");
    const fineSelect = document.getElementById("fineSelect");
    const pointsUsedInput = document.getElementById("points_used");

    studentSelect.addEventListener("change", function () {
        let selected = this.options[this.selectedIndex];
        let points = selected.getAttribute('data-points') || 0;
        document.getElementById("current_points_display").textContent = points;
        computeBalance();
    });

    fineSelect.addEventListener("change", function () {
        let selected = this.options[this.selectedIndex];
        let points = selected.getAttribute('data-points') || 0;
        document.getElementById("required_points_display").textContent = points;
        pointsUsedInput.value = points;
        computeBalance();
    });

});
</script>

<?= view('layouts/footer') ?>