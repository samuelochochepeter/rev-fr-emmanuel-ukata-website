<?php include 'includes/header.php';
$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM books WHERE slug=?");
$stmt->execute([$slug]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$book) { echo '<div class="container py-5"><h3>Book not found.</h3></div>'; include 'includes/footer.php'; exit; }
?>
<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4"><img src="<?php echo $book['cover_image']; ?>" class="img-fluid rounded shadow" alt="Book Cover"></div>
      <div class="col-md-8">
        <h1 class="section-title"><?php echo clean($book['title']); ?></h1>
        <p><strong>Category:</strong> <?php echo clean($book['category']); ?></p>
        <p><strong>ISBN:</strong> <?php echo clean($book['isbn']); ?></p>
        <p><?php echo nl2br(clean($book['description'])); ?></p>
        <h4>Short Preview</h4>
        <p><?php echo nl2br(clean($book['preview_text'])); ?></p>
        <?php if($book['amazon_link']): ?><a href="<?php echo clean($book['amazon_link']); ?>" target="_blank" class="btn btn-gold">Buy on Amazon</a><?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
