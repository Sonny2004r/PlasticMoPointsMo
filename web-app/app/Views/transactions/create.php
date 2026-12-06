<?= view('layouts/header', [
    'title' => 'Add Transaction',
    'css'   => 'transactions.css'
]) ?>

<?= view('layouts/navbar') ?>
<?= view('layouts/sidebar') ?>

<div class="content-wrapper tx-page">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="h4 mb-0">Add Transaction</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right mb-0">
                        <li class="breadcrumb-item"><a href="<?= base_url('transactions') ?>">Transactions</a></li>
                        <li class="breadcrumb-item active">Add</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted mb-0 small">
                Record a new recyclable bottle transaction for a registered student.
            </p>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <?php if (session()->get('errors')): ?>
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <strong>Please fix the following:</strong>
                    <ul class="mb-0 mt-1 pl-3">
                        <?php foreach (session('errors') as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="row">

                <!-- Transaction Form -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-edit mr-1"></i>
                                Transaction Details
                            </h3>
                        </div>

                        <form action="<?= base_url('transactions/store') ?>" method="post">
                            <div class="card-body">

                                <div class="form-group">
                                    <label for="student_id">
                                        Student ID <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="student_id"
                                        name="student_id"
                                        class="form-control"
                                        value="<?= old('student_id') ?>"
                                        placeholder="00-0000"
                                        inputmode="numeric"
                                        autocomplete="off"
                                        maxlength="7"
                                        required>
                                    <small class="form-text text-muted">
                                        Format: 00-0000. Just type the numbers, the dash is added automatically.
                                    </small>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="bottle_count">
                                            Bottle Count <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            type="number"
                                            id="bottle_count"
                                            name="bottle_count"
                                            class="form-control"
                                            min="1"
                                            value="<?= old('bottle_count') ?: 1 ?>"
                                            required>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="points">Points to Earn</label>
                                        <input
                                            type="text"
                                            id="points"
                                            class="form-control bg-light"
                                            readonly
                                            placeholder="0"
                                            style="cursor: not-allowed;">
                                        <small class="form-text text-muted">1 bottle = 5 points</small>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <h6 class="text-uppercase text-muted font-weight-bold mb-3" style="font-size: 0.75rem; letter-spacing: 0.03em;">
                                    Transaction Summary
                                </h6>

                                <div class="tx-summary">
                                    <div class="tx-summary-row">
                                        <span class="label">Current Balance</span>
                                        <span class="value" id="currentBalance">0</span>
                                    </div>
                                    <div class="tx-summary-row">
                                        <span class="label">Points Earned</span>
                                        <span class="value positive" id="earnedPoints">+0</span>
                                    </div>
                                    <div class="tx-summary-row total">
                                        <span class="label">New Balance</span>
                                        <span class="value" id="newBalance">0</span>
                                    </div>
                                </div>

                            </div>

                            <div class="card-footer d-flex">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i>
                                    Save Transaction
                                </button>
                                <a href="<?= base_url('transactions') ?>" class="btn btn-outline-secondary ml-2">
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Student Information Panel -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-user mr-1"></i>
                                Student Information
                            </h3>
                        </div>
                        <div class="card-body text-center">

                            <img
                                id="student_photo"
                                src="<?= base_url('uploads/students/default-user.png') ?>"
                                class="student-photo mb-3">

                            <h5 id="student_name" class="mb-1 font-weight-bold">—</h5>
                            <p class="text-muted mb-3 small" id="student_course">—</p>

                            <span class="student-points-badge mb-3">
                                Current Points: <span id="current_points">0</span>
                            </span>

                            <div id="student-info" class="mt-3 student-status">
                                <span class="text-muted">Enter a Student ID to load information.</span>
                            </div>

                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-info-circle mr-1"></i>
                                Notes
                            </h3>
                        </div>
                        <div class="card-body">
                            <ul class="notes-list">
                                <li>1 bottle = 5 points</li>
                                <li>Student must be registered and active</li>
                                <li>Points are credited immediately after saving</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>
</div>

<script>
// Auto-format Student ID as 00-0000 while typing (digits only)
document.getElementById("student_id").addEventListener("input", function () {

    let digits = this.value.replace(/\D/g, "").slice(0, 6);

    if (digits.length > 2) {
        this.value = digits.slice(0, 2) + "-" + digits.slice(2);
    } else {
        this.value = digits;
    }

    // Once the full ID (00-0000) is typed, verify automatically
    if (digits.length === 6) {
        this.dispatchEvent(new Event('change'));
    }
});

document.getElementById("student_id").addEventListener("change", function () {

    let id = this.value;
    if (!id) return;

    fetch("/students/lookup/" + id)
        .then(res => res.json())
        .then(data => {
            if (data.status) {

                document.getElementById("student_name").innerHTML =
                    data.student.first_name + " " + data.student.last_name;

                document.getElementById("student_course").innerHTML =
                    data.student.course;

                document.getElementById("current_points").innerHTML =
                    data.student.points_balance;

                let photo = data.student.student_photo
                    ? "/uploads/students/" + data.student.student_photo
                    : "/uploads/students/default-user.png";

                document.getElementById("student_photo").src = photo;

                document.getElementById("currentBalance").innerHTML =
                    data.student.points_balance;

                document.getElementById("student-info").innerHTML =
                    '<span class="text-success"><i class="fas fa-check-circle mr-1"></i>Student verified successfully.</span>';

                document.getElementById("bottle_count").dispatchEvent(new Event('input'));

            } else {

                document.getElementById("student_photo").src =
                    "/uploads/students/default-user.png";

                document.getElementById("student_name").innerHTML = "Student Not Found";
                document.getElementById("student_course").innerHTML = "—";
                document.getElementById("current_points").innerHTML = "0";
                document.getElementById("currentBalance").innerHTML = "0";

                document.getElementById("student-info").innerHTML =
                    '<span class="text-danger"><i class="fas fa-times-circle mr-1"></i>Student records not found.</span>';

                document.getElementById("bottle_count").dispatchEvent(new Event('input'));
            }
        });
});

document.getElementById("bottle_count").addEventListener("input", function () {

    let bottles = parseInt(this.value) || 0;
    let earned  = bottles * 5;

    document.getElementById("earnedPoints").innerHTML = "+" + earned;
    document.getElementById("points").value = earned;

    let current = parseInt(document.getElementById("currentBalance").innerHTML) || 0;
    document.getElementById("newBalance").innerHTML = current + earned;
});
</script>

<?= view('layouts/footer') ?>