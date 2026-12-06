<?= view('layouts/header', [
    'title' => 'Change Password',
    'css'   => 'profile.css'
]) ?>

<?= view('layouts/sidebar') ?>

<div class="content">

    <div class="container">

        <h1 class="page-title">
             Change Password
        </h1>

        <p class="page-subtitle">
            Update your account password securely.
        </p>

        <?php if(session()->getFlashdata('error')): ?>

            <div class="alert error">
                <?= session()->getFlashdata('error') ?>
            </div>

        <?php endif; ?>

        <form action="<?= base_url('profile/password') ?>" method="post" class="profile-form">

            <div class="form-group">

                <label>Current Password</label>

                <input
                    type="password"
                    name="current_password"
                    required>

            </div>

            <div class="form-group">

                <label>New Password</label>

                <input
                    type="password"
                    name="new_password"
                    required>

            </div>

            <div class="form-group">

                <label>Confirm New Password</label>

                <input
                    type="password"
                    name="confirm_password"
                    required>

            </div>

            <div class="profile-buttons">

                <button type="submit" class="btn">
                    💾 Change Password
                </button>

                <a href="<?= base_url('profile') ?>" class="btn btn-secondary">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

<?= view('layouts/footer') ?>