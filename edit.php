<form action="index.php?page=product-update" method="POST">
    <input type="hidden" name="id" value="<?= $product['id'] ?>">

    Tên:
    <input type="text" name="name" value="<?= $product['name'] ?>">

    Giá:
    <input type="number" name="price" value="<?= $product['price'] ?>">

    Ảnh:
    <input type="text" name="image" value="<?= $product['image'] ?>">

    <button type="submit">Cập nhật</button>
</form>
