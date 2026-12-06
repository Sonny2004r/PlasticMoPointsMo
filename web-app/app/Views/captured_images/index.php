<h1>Captured Images</h1>

<a href="<?= base_url('captured-images/create') ?>">
    Add Image
</a>

<hr>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Transaction</th>
        <th>Image Path</th>
        <th>Status</th>
    </tr>

    <?php foreach ($images as $image): ?>
    <tr>
        <td><?= $image['image_id'] ?></td>
        <td><?= $image['transaction_uuid'] ?></td>
        <td><?= $image['image_path'] ?></td>
        <td><?= $image['review_status'] ?></td>
    </tr>
    <?php endforeach; ?>

</table>