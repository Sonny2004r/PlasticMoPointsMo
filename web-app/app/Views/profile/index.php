<?= view('layouts/header', [
    'title' => 'My Profile',
    'css'   => 'profile.css'
]) ?>

<?= view('layouts/navbar') ?>
<?= view('layouts/sidebar') ?>

<div class="content">

    <div class="container">

        <h1 class="page-title">
            👤 My Profile
        </h1>

        <p class="page-subtitle">
            View your administrator account information.
        </p>

        <div class="profile-card">

            <div class="profile-left">

                <?php if(!empty($admin['profile_photo'])): ?>

                    <img
                        src="<?= base_url('uploads/admins/'.$admin['profile_photo']) ?>"
                        class="profile-image">

                <?php else: ?>

                    <img
                        src="<?= base_url('assets/images/default-avatar.png') ?>"
                        class="profile-image">

                <?php endif; ?>

                <h2>
                    <?= esc($admin['first_name'].' '.$admin['last_name']) ?>
                </h2>

                <span class="role-badge">
                    <?= ucfirst($admin['role']) ?>
                </span>

            </div>

            <div class="profile-right">

                <table class="profile-table">

                    <tr>
                        <td><strong>Username</strong></td>
                        <td><?= esc($admin['username']) ?></td>
                    </tr>

                    <tr>
                        <td><strong>First Name</strong></td>
                        <td><?= esc($admin['first_name']) ?></td>
                    </tr>

                    <tr>
                        <td><strong>Middle Name</strong></td>
                        <td><?= esc($admin['middle_name']) ?></td>
                    </tr>

                    <tr>
                        <td><strong>Last Name</strong></td>
                        <td><?= esc($admin['last_name']) ?></td>
                    </tr>

                    <tr>
                        <td><strong>Role</strong></td>
                        <td><?= ucfirst($admin['role']) ?></td>
                    </tr>

                    <tr>
                        <td><strong>Status</strong></td>
                        <td>

                            <?php if($admin['status']=="active"): ?>

                                <span class="status-active">
                                    Active
                                </span>

                            <?php else: ?>

                                <span class="status-inactive">
                                    Inactive
                                </span>

                            <?php endif; ?>

                        </td>
                    </tr>

                </table>

                <div class="profile-buttons">

                    <a href="<?= base_url('profile/edit') ?>" class="btn">
                        ✏ Edit Profile
                    </a>

                    <a href="<?= base_url('profile/password') ?>" class="btn btn-secondary">
                        🔑 Change Password
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<?= view('layouts/footer') ?>