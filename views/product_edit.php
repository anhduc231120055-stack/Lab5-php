<h2>Sửa sản phẩm</h2>
<form method="POST" action="?page=product-update&id=<?= $product['id'] ?>">
    <input name="name" value="<?= $product['name'] ?>" class="form-control mb-2">
    <input name="price" value="<?= $product['price'] ?>" class="form-control mb-2">
    <button class="btn btn-warning">Cập nhật</button>
</form>
