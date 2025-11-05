<?php
session_start();
require_once __DIR__ . '/../includes/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (empty($title) || empty($content)) {
        $errors[] = "Both title and content are required.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO posts (user_id, title, content) VALUES (?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $title, $content]);
        header("Location: ../index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>New Blog Post</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://unpkg.com/easymde/dist/easymde.min.css">
</head>
<body class="min-h-screen bg-gradient-to-br from-[#111936] to-[#0f162d] text-white flex items-center justify-center px-4">

  <div class="w-full max-w-3xl bg-[#1a2460] p-8 rounded-xl shadow-lg">
    <h1 class="text-3xl font-bold mb-6 text-center">📝 Create a New Blog Post</h1>

    <?php if (!empty($errors)): ?>
      <ul class="mb-4 text-red-400 text-sm list-disc list-inside">
        <?php foreach ($errors as $error): ?>
          <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="POST" class="space-y-6">
      <div>
        <label for="title" class="block text-sm font-medium mb-1">Title</label>
        <input type="text" id="title" name="title" placeholder="Your post title" required
               class="w-full px-4 py-2 rounded-lg bg-[#0f162d] text-white border border-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <div>
        <label for="editor" class="block text-sm font-medium mb-1">Content</label>
        <textarea id="editor" name="content"></textarea>
      </div>

      <button type="submit"
              class="w-full py-2 bg-blue-600 hover:bg-blue-700 rounded-lg font-semibold transition shadow">
        Publish
      </button>
    </form>

    
  </div>

 

  <script src="https://unpkg.com/easymde/dist/easymde.min.js"></script>
  <script>
    const easyMDE = new EasyMDE({
      element: document.getElementById("editor"),
      spellChecker: false,
      placeholder: "Write your post content here...",
    });
  </script>

</body>
</html>