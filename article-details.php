<?php include 'includes/header.php';
$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM articles WHERE slug=?");
$stmt->execute([$slug]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$article) { echo '<div class="container py-5"><h3>Article not found.</h3></div>'; include 'includes/footer.php'; exit; }
?>
<section class="py-5"><div class="container"><h1 class="section-title"><?php echo clean($article['title']); ?></h1><p><?php echo nl2br(clean($article['body'])); ?></p></div></section>
<?php include 'includes/footer.php'; ?>
