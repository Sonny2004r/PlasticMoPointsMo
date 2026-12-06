<?= view('layouts/header', [
    'title' => 'Settings',
    'css'   => 'settings.css'
]) ?>

<?= view('layouts/navbar') ?>
<?= view('layouts/sidebar') ?>

<div class="content">

    <div class="container">

        <h1 class="page-title">⚙ Settings</h1>

        <p class="page-subtitle">
            System information and administrator settings.
        </p>

        <div class="settings-card">

            <table class="settings-table">

                <tr>
                    <td><strong>System Name</strong></td>
                    <td>Plastic Mo, Points Mo Reverse Vending Machine System</td>
                </tr>

                <tr>
                    <td><strong>Version</strong></td>
                    <td>Version 1.0</td>
                </tr>

                <tr>
                    <td><strong>Developer</strong></td>
                    <td>Jason Matelos</td>
                </tr>

                <tr>
                    <td><strong>Logged-in Admin</strong></td>
                    <td><?= esc($admin['first_name'].' '.$admin['last_name']) ?></td>
                </tr>

                <tr>
                    <td><strong>Role</strong></td>
                    <td><?= ucfirst($admin['role']) ?></td>
                </tr>

                <tr>
                    <td><strong>Status</strong></td>
                    <td>
                        <?php if($admin['status']=='active'): ?>
                            <span class="status-active">Active</span>
                        <?php else: ?>
                            <span class="status-inactive">Inactive</span>
                        <?php endif; ?>
                    </td>
                </tr>

            </table>

        </div>

    </div>

</div>

<?= view('layouts/footer') ?>