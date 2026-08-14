<?php include 'includes/header.php'; ?>
<section class="py-5">
  <div class="container">
    <h1 class="section-title">Articles & Reflections</h1>
    <div class="row g-4">
      <?php $stmt = $pdo->query("SELECT * FROM articles ORDER BY id DESC"); foreach($stmt as $article): ?>
      <div class="col-md-4"><div class="card p-4 h-100">
        <h5><?php echo clean($article['title']); ?></h5>
        <p><?php echo excerpt($article['body']); ?></p>
        <a href="article-details.php?slug=<?php echo clean($article['slug']); ?>" class="btn btn-gold btn-sm">Read More</a>
      </div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
