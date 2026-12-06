<h1>Add Captured Image</h1>

<form action="<?= base_url('captured-images/store') ?>" method="post">

    <label>Transaction UUID:</label><br>
    <input type="text" name="transaction_uuid"><br><br>

    <label>Image Path:</label><br>
    <input type="text" name="image_path"><br><br>

    <button type="submit">Save Image</button>

</form>