<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Chi tiết sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2>Chi tiết sản phẩm</h2>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <td><?= $item['id'] ?></td>
        </tr>
        <tr>
            <th>Tên</th>
            <td><?= $item['name'] ?></td>
        </tr>
        <tr>
            <th>Giá</th>
            <td><?= $item['price'] ?></td>
        </tr>
        <tr>
            <th>Hình ảnh</th>
            <td>
                <img src="<?= $item['image'] ?>" width="120">
            </td>
        </tr>
    </table>

    <a href="index.php?page=product-list" class="btn btn-secondary">Quay lại</a>
</div>

</body>
</html>
