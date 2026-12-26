<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Quản lý sản phẩm</h2>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= e($error) ?>
    </div>
<?php endif; ?>

<p>Số lượng sản phẩm: <?= count($products) ?></p>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>SKU</th>
                <th>Tên sản phẩm</th>
                <th>Danh mục</th>
                <th>Thương hiệu</th>
                <th class="text-end">Giá</th>
                <th class="text-end">Giá KM</th>
                <th class="text-end">Tồn kho</th>
                <th>Nổi bật</th>
                <th>Trạng thái</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= $product->id ?></td>
                    <td><?= e($product->sku) ?></td>
                    <td><?= e($product->name) ?></td>
                    <td><?= e($categoryNames[$product->categoryId] ?? "—") ?></td>
                    <td><?= e($brandNames[$product->brandId] ?? "—") ?></td>
                    <td class="text-end"><?= number_format($product->price, 0, ",", ".") ?> ₫</td>
                    <td class="text-end">
                        <?= $product->salePrice !== null
                            ? number_format($product->salePrice, 0, ",", ".") . " ₫"
                            : "—" ?>
                    </td>
                    <td class="text-end"><?= $product->quantity ?></td>
                    <td><?= $product->isFeatured == 1 ? "Có" : "Không" ?></td>
                    <td><?= $product->status == 1 ? "Hoạt động" : "Ngừng hoạt động" ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
