<?= view('layouts/header', [
    'title' => 'Students',
    'css'   => 'students.css'
]) ?>

<?= view('layouts/navbar') ?>

<?= view('layouts/sidebar') ?>

<div class="content">

<div class="container">

<h1 class="page-title">

    Add Fine

</h1>

<form
    action="<?= base_url('fines/store') ?>"
    method="post">

    <label>

        Fine Name

    </label>

    <input
        type="text"
        name="fine_name"
        required>

    <br><br>

    <label>

        Description

    </label>

    <textarea
        name="description"
        rows="4"></textarea>

    <br><br>

    <label>

        Required Points

    </label>

    <input
        type="number"
        name="required_points"
        required>

    <br><br>

    <button
        type="submit"
        class="btn">

        Save Fine

    </button>

    <a
        href="<?= base_url('fines') ?>"
        class="btn btn-secondary">

        ← Back

    </a>

</form>

</div>

</div>

<?= view('layouts/footer') ?>