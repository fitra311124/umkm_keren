<!-- contact.php -->
<?php $page_title = "Kontak Kami"; require_once 'includes/header.php'; ?>

<div class="container">
    <h2>Hubungi Kami</h2>
    <p>Ada pertanyaan? Kirimkan pesan kepada kami melalui formulir di bawah ini.</p>
    
    <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
        <p class="success-message">Pesan Anda telah terkirim! Terima kasih.</p>
    <?php endif; ?>

    <form action="process_contact.php" method="post" class="contact-form">
        <label for="name">Nama:</label>
        <input type="text" id="name" name="name" required>
        
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
        
        <label for="message">Pesan:</label>
        <textarea id="message" name="message" rows="5" required></textarea>
        
        <button type="submit" class="btn">Kirim Pesan</button>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>