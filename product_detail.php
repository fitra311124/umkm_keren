<?php
require_once 'includes/header.php';

// Ambil ID produk dari URL
if (isset($_GET['id'])) {
    $product_id = (int)$_GET['id'];
    
    // Ambil data produk berdasarkan ID
    $product_query = "SELECT * FROM products WHERE id = $product_id";
    $product_result = $conn->query($product_query);
    
    if ($product_result->num_rows > 0) {
        $product = $product_result->fetch_assoc();
        $page_title = $product['name'];
    } else {
        echo "<div class='container'><p>Produk tidak ditemukan.</p></div>";
        require_once 'includes/footer.php';
        exit();
    }
} else {
    header('Location: products.php');
    exit();
}
?>

<div class="container product-detail-container">
    <img src="assets/images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-detail-image">
    <div class="product-detail-info">
        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
        <p class="price">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
        <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
        <a href="contact.php" class="btn">Pesan Sekarang</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>