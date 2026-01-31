<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Thêm sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2>Thêm sản phẩm</h2>

    <form method="POST" action="index.php?page=product-store">
        <div class="mb-3">
            <label class="form-label">Tên sản phẩm</label>
            <input type="text" name="name" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Giá</label>
            <input type="number" name="price" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Hình ảnh (link)</label>
            <input type="text" name="image" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Lưu</button>
        <a href="index.php?page=product-list" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

</body>
</html>
