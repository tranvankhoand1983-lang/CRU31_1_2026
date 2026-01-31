<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Danh sách sản phẩm</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <form method="GET" class="mb-3 d-flex" style="max-width: 400px;">
        <input type="hidden" name="page" value="product-list">

        <input type="text"
            name="keyword"
            class="form-control me-2"
            placeholder="Tìm sản phẩm theo tên..."
            value="<?= $_GET['keyword'] ?? '' ?>">

        <button type="submit" class="btn btn-primary">
            Tìm
        </button>
    </form>

    <h2>Danh sách sản phẩm</h2>
    <a href="index.php?page=product-add" class="btn btn-success mb-3">
    + Thêm sản phẩm
    </a>
    <a href="?page=product-edit&id=<?= $p['id'] ?>"
    class="btn btn-success mb-3">
    Sửa
    </a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Giá</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $p['name'] ?></td>
                <td><?= $p['price'] ?></td>
                <td>
                    <a href="index.php?page=product-detail&id=<?= $p['id'] ?>"
                       class="btn btn-info btn-sm">Chi tiết</a>

                    <a href="index.php?page=product-delete&id=<?= $p['id'] ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Xóa sản phẩm này?')">Xóa</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
