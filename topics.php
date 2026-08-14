<?php include 'includes/header.php'; ?>
<section class="py-5">
  <div class="container">
    <h1 class="section-title">Catholic Topics</h1>
    <?php $stmt = $pdo->query("SELECT DISTINCT topic_title FROM book_topics ORDER BY topic_title ASC"); ?>
    <div class="row">
      <?php foreach($stmt as $topic): ?>
      <div class="col-md-4"><div class="topic-badge"><a class="text-dark fw-bold text-decoration-none" href="search.php?q=<?php echo urlencode($topic['topic_title']); ?>"><?php echo clean($topic['topic_title']); ?></a></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
