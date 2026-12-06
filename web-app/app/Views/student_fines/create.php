<?= view('layouts/header', [
    'title' => 'Students',
    'css'   => 'students.css'
]) ?>

<?= view('layouts/navbar') ?>

<?= view('layouts/sidebar') ?>

<div class="content">

<div class="container">

<h1 class="page-title">

Assign Fine to Student

</h1>

<form
    action="<?= base_url('student-fines/store') ?>"
    method="post">

    <label>

        Student

    </label>

    <select
        name="student_id"
        required>

        <option value="">

            Select Student

        </option>

        <?php foreach($students as $student): ?>

        <option value="<?= $student['student_id'] ?>">

            <?= $student['student_id'] ?>

            -

            <?= $student['first_name'] ?>

            <?= $student['last_name'] ?>

        </option>

        <?php endforeach; ?>

    </select>

    <br><br>

    <label>

        Fine

    </label>

    <select
        name="fine_id"
        required>

        <option value="">

            Select Fine

        </option>

        <?php foreach($fines as $fine): ?>

        <option value="<?= $fine['fine_id'] ?>">

            <?= $fine['fine_name'] ?>

        </option>

        <?php endforeach; ?>

    </select>

    <br><br>

    <label>

        Assigned Date

    </label>

    <input
        type="date"
        name="assigned_date"
        required>

    <br><br>

    <label>

        Remarks

    </label>

    <textarea
        name="remarks"
        rows="4"></textarea>

    <br><br>

    <button
        type="submit"
        class="btn">

        Assign Fine

    </button>

    <a
        href="<?= base_url('student-fines') ?>"
        class="btn btn-secondary">

        ← Back

    </a>

</form>

</div>

</div>

<?= view('layouts/footer') ?>