<?php
function product_card($product) {
    $id = (int)$product['id'];
    $name = (string)$product['name'];
    $brand = !empty($product['brand']) ? (string)$product['brand'] : 'NOVA GEAR';
    $price = (float)$product['price'];
    $oldPrice = isset($product['old_price']) && $product['old_price'] !== null ? (float)$product['old_price'] : 0;
    $badge = !empty($product['badge']) ? (string)$product['badge'] : '';
    $rating = isset($product['rating']) ? number_format((float)$product['rating'], 1) : '4.8';
    $fallback = !empty($product['fallback_image']) ? $product['fallback_image'] : 'product-1.svg';
    $mediaClass = media_style_class($product['media_style'] ?? 'dark');
    $imgSrc = image_src($product['image']);
    $discountPct = ($oldPrice > $price && $oldPrice > 0) ? (int)round((($oldPrice - $price) / $oldPrice) * 100) : 0;
    ?>
    <article class="product-card">
        <a class="product-media <?php echo e($mediaClass); ?>" href="product.php?id=<?php echo $id; ?>" aria-label="<?php echo e($name); ?>">
            <div class="card-badges">
                <?php if ($badge !== '') { ?>
                    <span class="badge badge-accent"><?php echo e($badge); ?></span>
                <?php } ?>
                <?php if ($discountPct > 0) { ?>
                    <span class="badge badge-sale">-<?php echo $discountPct; ?>%</span>
                <?php } ?>
            </div>
            <?php echo image_path($product['image'], $fallback, $name); ?>
        </a>
        <div class="product-body">
            <div class="product-meta">
                <span class="product-brand"><?php echo e($brand); ?></span>
                <span class="product-rating" aria-label="التقييم <?php echo e($rating); ?> من 5">★ <?php echo e($rating); ?></span>
            </div>
            <h3 class="product-title">
                <a href="product.php?id=<?php echo $id; ?>"><?php echo e($name); ?></a>
            </h3>
            <p class="product-desc"><?php echo e($product['description']); ?></p>
            <div class="product-footer">
                <div class="price-box">
                    <strong class="price-current"><?php echo format_egp($price); ?> <small>ج.م</small></strong>
                    <?php if ($oldPrice > $price) { ?>
                        <span class="price-old"><?php echo format_egp($oldPrice); ?> ج.م</span>
                    <?php } ?>
                </div>
                <div class="card-actions">
                    <button
                        type="button"
                        class="btn-cart-icon js-add-to-cart"
                        data-id="<?php echo $id; ?>"
                        data-name="<?php echo e($name); ?>"
                        data-price="<?php echo $price; ?>"
                        data-image="<?php echo e($imgSrc); ?>"
                        data-style="<?php echo e($mediaClass); ?>"
                        title="أضف إلى السلة"
                        aria-label="أضف <?php echo e($name); ?> إلى السلة"
                    >
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                        <span>أضف</span>
                    </button>
                </div>
            </div>
        </div>
    </article>
    <?php
}
