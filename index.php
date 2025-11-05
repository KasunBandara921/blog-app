<?php
session_start();
require_once __DIR__ . '/includes/database.php';

$stmt = $pdo->query("
  SELECT posts.*, user.username 
  FROM posts 
  JOIN user ON posts.user_id = user.id 
  ORDER BY posts.created_at DESC
");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>My Blog</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Optional: subtle glowing border on hover */
    .card-hover:hover {
      box-shadow: 0 0 0 2px #3b82f6, 0 0 10px #3b82f6;
    }
  </style>
</head>
<body class="min-h-screen flex flex-col bg-gradient-to-br from-[#111936] to-[#0f162d] text-white">

  <main class="flex-grow">
    <div class="max-w-6xl mx-auto px-4 py-8">

      <!-- Navigation & Greeting -->
      <div class="flex flex-wrap items-center justify-between mb-6 gap-4">
        <?php if (isset($_SESSION['username'])): ?>
          <div class="text-lg font-semibold">
            👋 Welcome, <?= htmlspecialchars($_SESSION['username']) ?>
          </div>
          <div class="flex gap-3">
            <a href="myposts.php" class="px-4 py-2 rounded-full bg-blue-600 hover:bg-blue-700 shadow transition">My Posts</a>
            <a href="pages/editor.php" class="px-4 py-2 rounded-full bg-green-600 hover:bg-green-700 shadow transition">Create New Post</a>
            <a href="pages/logout.php" class="px-4 py-2 rounded-full bg-red-600 hover:bg-red-700 shadow transition">Logout</a>
          </div>
        <?php else: ?>
          <div class="flex gap-3">
            <a href="pages/login.php" class="px-4 py-2 rounded-full bg-blue-600 hover:bg-blue-700 shadow transition">Login</a>
            <a href="pages/register.php" class="px-4 py-2 rounded-full bg-green-600 hover:bg-green-700 shadow transition">Register</a>
          </div>
        <?php endif; ?>
      </div>

      <!-- Blog Header -->
      <h1 class="text-3xl font-bold mb-6 text-center">📝 My Blog Posts</h1>

      <!-- Posts Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($posts as $post): ?>
          <div class="flex flex-col justify-between bg-[#1a2460] p-6 rounded-xl shadow transition transform hover:-translate-y-1 card-hover">
            <div>
              <h2 class="text-xl font-semibold text-white mb-2"><?= htmlspecialchars($post['title']) ?></h2>
              <p class="text-sm text-gray-400 mb-3">
                Posted by <?= htmlspecialchars($post['username']) ?> on <?= $post['created_at'] ?>
              </p>
              <p class="text-gray-300 mb-4 h-24 overflow-hidden">
                <?= nl2br(htmlspecialchars(substr($post['content'], 0, 200))) ?>...
              </p>
            </div>
            <div class="flex flex-wrap gap-2 mt-4">
              <a href="pages/view.php?id=<?= $post['id'] ?>"
                 class="px-3 py-1 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium transition shadow">
                📖 Read more
              </a>
              <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $post['user_id']): ?>
                <a href="pages/edit.php?id=<?= $post['id'] ?>"
                   class="px-3 py-1 rounded-full bg-yellow-500 hover:bg-yellow-600 text-black text-sm font-medium transition shadow">
                  ✏️ Edit
                </a>
                <a href="pages/delete.php?id=<?= $post['id'] ?>"
                   onclick="return confirm('Are you sure you want to delete this post?');"
                   class="px-3 py-1 rounded-full bg-red-600 hover:bg-red-700 text-white text-sm font-medium transition shadow">
                  🗑️ Delete
                </a>
              <?php endif; ?>
            </div>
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