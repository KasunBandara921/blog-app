<?php
session_start();
require_once __DIR__ . '/includes/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: pages/login.php");
    exit;
}

$stmt = $pdo->prepare("
  SELECT posts.*, user.username 
  FROM posts 
  JOIN user ON posts.user_id = user.id 
  WHERE posts.user_id = ?
  ORDER BY posts.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>My Posts</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .card-hover:hover {
      box-shadow: 0 0 0 2px #3b82f6, 0 0 10px #3b82f6;
    }
  </style>
</head>
<body class="min-h-screen flex flex-col bg-gradient-to-br from-[#111936] to-[#0f162d] text-white">

  <main class="flex-grow">
    <div class="max-w-6xl mx-auto px-4 py-8">

      <!-- Header -->
      <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">📚 My Posts</h1>
        <a href="index.php"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium shadow transition">
          ← Back to All Posts
        </a>
      </div>

      <!-- No Posts Message -->
      <?php if (empty($posts)): ?>
        <p class="text-gray-300">You haven’t written any posts yet.</p>
      <?php endif; ?>

      <!-- Posts Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($posts as $post): ?>
          <div class="flex flex-col justify-between bg-[#1a2460] p-6 rounded-xl shadow transition transform hover:-translate-y-1 card-hover">
            <div>
              <h2 class="text-xl font-semibold text-white mb-2"><?= htmlspecialchars($post['title']) ?></h2>
              <p class="text-gray-300 mb-4 h-24 overflow-hidden">
                <?= nl2br(htmlspecialchars(substr($post['content'], 0, 200))) ?>...
              </p>
            </div>
            <div class="flex flex-wrap gap-2 mt-4">
              <a href="pages/view.php?id=<?= $post['id'] ?>"
                 class="px-3 py-1 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium transition shadow">
                📖 Read more
              </a>
              <a href="pages/edit.php?id=<?= $post['id'] ?>"
                 class="px-3 py-1 rounded-full bg-yellow-500 hover:bg-yellow-600 text-black text-sm font-medium transition shadow">
                ✏️ Edit
              </a>
              <a href="pages/delete.php?id=<?= $post['id'] ?>"
                 onclick="return confirm('Are you sure you want to delete this post?');"
                 class="px-3 py-1 rounded-full bg-red-600 hover:bg-red-700 text-white text-sm font-medium transition shadow">
                🗑️ Delete
              </a>
            </div>
            <p class="text-sm text-gray-400 mt-4">Posted on <?= $post['created_at'] ?></p>
          </div>
        <?php endforeach; ?>
      </div>

    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-[#0f162d] border-t border-blue-800 text-center text-sm text-gray-400 py-6">
    <div class="flex flex-col items-center gap-1">
      <p class="text-white text-base font-semibold tracking-wide drop-shadow-xl">Kasun Bandara</p>
      <p>© 2025. All rights reserved.</p>
    </div>
  </footer>

</body>
</html>