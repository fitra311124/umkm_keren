<?php
 $page_title = "Semua Produk";
require_once 'includes/header.php';

 $products_query = "SELECT * FROM products ORDER BY created_at DESC";
 $products_result = $conn->query($products_query);
?>

<div class="container">
    <h2>Semua Produk Kami</h2>
    <div class="product-grid">
        <?php if ($products_result->num_rows > 0): ?>
            <?php while($product = $products_result->fetch_assoc()): ?>
                <div class="product-card">
                    <img src="assets/images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p class="price">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
                    <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn">Lihat Detail</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Belum ada produk.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>