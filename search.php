<?php include 'includes/header.php';
$q = trim($_GET['q'] ?? '');
$results = [];
if ($q !== '') {
    $like = '%' . $q . '%';
    $stmt = $pdo->prepare("SELECT b.title, b.slug, b.amazon_link, t.topic_title, t.caption, t.chapter_name, t.page_number
        FROM book_topics t JOIN books b ON t.book_id=b.id
        WHERE t.topic_title LIKE ? OR t.caption LIKE ? OR b.title LIKE ? OR b.description LIKE ?
        ORDER BY b.title ASC");
    $stmt->execute([$like,$like,$like,$like]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<section class="py-5 bg-light">
  <div class="container">
    <h1 class="section-title">Search Library</h1>
    <div class="search-box mb-4">
      <form method="GET">
        <div class="input-group input-group-lg">
          <input type="text" name="q" value="<?php echo clean($q); ?>" class="form-control" placeholder="Search topics in Fr. Emmanuel's books...">
          <button class="btn btn-gold">Search</button>
        </div>
      </form>
    </div>
    <?php if($q): ?>
      <h4>Search results for: <?php echo clean($q); ?></h4>
      <?php if(count($results) > 0): foreach($results as $r): ?>
        <div class="card p-4 mb-3">
          <h5><?php echo clean($r['topic_title']); ?></h5>
          <p><?php echo clean($r['caption']); ?></p>
          <p><strong>Found in:</strong> <a href="book-details.php?slug=<?php echo clean($r['slug']); ?>"><?php echo clean($r['title']); ?></a></p>
          <p><small>Chapter: <?php echo clean($r['chapter_name']); ?> | Page: <?php echo clean($r['page_number']); ?></small></p>
          <a href="book-details.php?slug=<?php echo clean($r['slug']); ?>" class="btn btn-gold btn-sm">Read Book Preview</a>
          <?php if($r['amazon_link']): ?><a href="<?php echo clean($r['amazon_link']); ?>" target="_blank" class="btn btn-outline-dark btn-sm">Buy Book</a><?php endif; ?>
        </div>
      <?php endforeach; else: ?>
        <div class="alert alert-warning">No topic found yet. Try another keyword.</div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
