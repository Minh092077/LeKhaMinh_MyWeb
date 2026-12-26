<h2>Tổng quan</h2>
<div class="alert alert-info">
    Chào mừng bạn đến với hệ thống quản trị MyShop.
</div>

<?php if (!empty($stats)): ?>
    <div class="row g-3">
        <?php foreach ($stats as $label => $total): ?>
            <div class="col-6 col-lg-3">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="display-6"><?= (int)$total ?></div>
                        <div class="text-muted"><?= e($label) ?></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
