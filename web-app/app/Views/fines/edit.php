<?= view('layouts/header', [
    'title' => 'Edit Fine',
    'css'   => 'fines.css'
]) ?>

<?= view('layouts/navbar') ?>
<?= view('layouts/sidebar') ?>

<div class="content-wrapper fine-page">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="h4 mb-0">Fine Event</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right mb-0">
                    </ol>
                </div>
            </div>
            <p class="text-muted mb-0 small">
                Update the violation and redemption points details.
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

                <!-- Fine Form -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-gavel mr-1"></i>
                                Fine Details
                            </h3>
                        </div>

                        <form action="<?= base_url('fines/update/' . $fine['fine_id']) ?>" method="post">
                            <div class="card-body">

                                <div class="form-group">
                                    <label for="fine_name">
                                        Fine Name <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="fine_name"
                                        name="fine_name"
                                        class="form-control"
                                        value="<?= old('fine_name', $fine['fine_name']) ?>"
                                        placeholder="e.g. Late Submission"
                                        required>
                                </div>

                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea
                                        id="description"
                                        name="description"
                                        class="form-control"
                                        rows="4"
                                        placeholder="Briefly describe the violation"><?= old('description', $fine['description']) ?></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="required_points">
                                        Required Points <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="number"
                                        id="required_points"
                                        name="required_points"
                                        class="form-control"
                                        min="1"
                                        value="<?= old('required_points', $fine['required_points']) ?>"
                                        placeholder="e.g. 50"
                                        required>
                                    <small class="form-text text-muted">
                                        Points a student must redeem to clear this fine.
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label for="status">
                                        Status <span class="text-danger">*</span>
                                    </label>
                                    <select
                                        id="status"
                                        name="status"
                                        class="form-control"
                                        required>
                                        <option value="active" <?= old('status', $fine['status']) === 'active' ? 'selected' : '' ?>>Active</option>
                                        <option value="inactive" <?= old('status', $fine['status']) === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                    </select>
                                    <small class="form-text text-muted">
                                        Set to inactive to stop applying this fine to new students.
                                    </small>
                                </div>

                            </div>

                            <div class="card-footer d-flex">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i>
                                    Update Fine
                                </button>
                                <a href="<?= base_url('fines') ?>" class="btn btn-outline-secondary ml-2">
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Tips Panel -->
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
                                <li>Fine names should be short and specific</li>
                                <li>Required points are deducted upon violation</li>
                                <li>Inactive fines cannot be applied to new students</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>
</div>

<?= view('layouts/footer') ?>
