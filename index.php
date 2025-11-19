<?php
 $page_title = "Beranda";
require_once 'includes/header.php';

// Ambil 3 produk terbaru untuk ditampilkan di halaman depan
 $featured_query = "SELECT * FROM products ORDER BY created_at DESC LIMIT 3";
 $featured_result = $conn->query($featured_query);
?>

<div class="container">
    <section class="hero">
        <h2>Selamat Datang di <?php echo htmlspecialchars($settings['site_name']); ?></h2>
        <p><?php echo htmlspecialchars($settings['site_description']); ?></p>
    </section>

    <section class="featured-products">
        <h2>Produk Unggulan</h2>
        <div class="product-grid">
            <?php if ($featured_result->num_rows > 0): ?>
                <?php while($product = $featured_result->fetch_assoc()): ?>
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
    </section>
</div>

<?php require_once 'includes/footer.php'; ?>