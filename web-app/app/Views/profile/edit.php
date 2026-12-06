<?= view('layouts/header',[
    'title'=>'Edit Profile',
    'css'=>'profile.css'
]) ?>

<?= view('layouts/navbar') ?>

<?= view('layouts/sidebar') ?>

<div class="content">

<div class="container">

<h1 class="page-title">
    Edit Profile
</h1>

<form
    action="<?= base_url('profile/update') ?>"
    method="post"
    enctype="multipart/form-data">
    
    <label>Username</label>

    <input
        type="text"
        value="<?= esc($admin['username']) ?>"
        readonly>

    <br><br>

    <label>First Name</label>

    <input
        type="text"
        name="first_name"
        value="<?= esc($admin['first_name']) ?>"
        required>

    <br><br>

    <label>Middle Name</label>

    <input
        type="text"
        name="middle_name"
        value="<?= esc($admin['middle_name']) ?>">

    <br><br>

    <label>Last Name</label>

    <input
        type="text"
        name="last_name"
        value="<?= esc($admin['last_name']) ?>"
        required>

    <br><br>

    <label>Profile Photo</label>

    <br>

    <?php if(!empty($admin['profile_photo'])): ?>

    <img
        src="<?= base_url('uploads/admins/'.$admin['profile_photo']) ?>"
        width="120"
        style="border-radius:50%;margin:15px 0;">

    <br>

    <?php endif; ?>

    <input
        type="file"
        name="profile_photo"
        accept="image/*">

    <br><br>

    <button class="btn">
        Save Changes
    </button>

    <a
        href="<?= base_url('profile') ?>"
        class="btn btn-secondary">
        Cancel
    </a>

</form>

</div>

</div>

<?= view('layouts/footer') ?>