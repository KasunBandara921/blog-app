<?php
session_start();
require_once __DIR__ . '/../includes/database.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid post ID.";
    exit;
}

$post_id = $_GET['id'];

$stmt = $pdo->prepare("
  SELECT posts.*, user.username 
  FROM posts 
  JOIN user ON posts.user_id = user.id 
  WHERE posts.id = ?
");
$stmt->execute([$post_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    echo "Post not found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title><?= htmlspecialchars($post['title']) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-[#111936] to-[#0f162d] text-white flex items-center justify-center px-4">

  <div class="w-full max-w-3xl bg-[#1a2460] p-8 rounded-xl shadow-lg">
    <h1 class="text-3xl font-bold mb-4"><?= htmlspecialchars($post['title']) ?></h1>
    <p class="text-sm text-gray-400 mb-6">
      Posted by <?= htmlspecialchars($post['username']) ?> on <?= $post['created_at'] ?>
    </p>

    <div class="prose prose-invert max-w-none text-gray-200 mb-8">
      <?= nl2br(htmlspecialchars($post['content'])) ?>
    </div>

    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $post['user_id']): ?>
      <div class="flex flex-wrap gap-3 mb-6">
        <a href="edit.php?id=<?= $post['id'] ?>"
           class="px-4 py-2 rounded-full bg-yellow-500 hover:bg-yellow-600 text-black font-medium transition shadow">
          ✏️ Edit
        </a>
        <a href="delete.php?id=<?= $post['id'] ?>"
           onclick="return confirm('Are you sure you want to delete this post?');"
           class="px-4 py-2 rounded-full bg-red-600 hover:bg-red-700 text-white font-medium transition shadow">
          🗑️ Delete
        </a>
      </div>
    <?php endif; ?>

    <a href="../index.php"
       class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium shadow transition">
      ← Back to Home
    </a>
  </div>

</body>
</html>