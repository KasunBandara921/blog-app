
<?php
session_start();
require_once __DIR__ . '/../includes/database.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $errors[] = "Both fields are required.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM user WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Login success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: ../index.php");
            exit;
        } else {
            $errors[] = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  
 
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-[#111936] to-[#0f162d] flex items-center justify-center text-white"
 class="login-page">

<div class="w-full max-w-md p-8 bg-[#1a2460] rounded-xl shadow-lg"
 class="form-container" 
>


  <h1 class="text-3xl font-bold mb-6 text-center"
>Login</h1>

  <?php if (!empty($errors)): ?>
    <ul class="mb-4 text-red-400 text-sm list-disc list-inside"
 style="color: red;">
      <?php foreach ($errors as $error): ?>
        <li><?= htmlspecialchars($error) ?></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

   <form method="POST" class="space-y-5" autocomplete="on" 
>
      <div>
        <label for="email" class="block mb-1 text-sm font-medium">Email</label>
        <input type="email" id="email" name="email" placeholder="you@example.com" required
               class="w-full px-4 py-2 rounded-lg bg-[#0f162d] text-white border border-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <div>
        <label for="password" class="block mb-1 text-sm font-medium">Password</label>
        <input type="password" id="password" name="password" placeholder="••••••••" required
               class="w-full px-4 py-2 rounded-lg bg-[#0f162d] text-white border border-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <button type="submit"
              class="w-full py-2 bg-blue-600 hover:bg-blue-700 rounded-lg font-semibold transition shadow">
        Login
      </button>
    </form>




  <p class="mt-6 text-center text-sm text-gray-300"
>Don't have an account? <a href="register.php" class="text-blue-400 hover:underline"
>Register here</a>.</p>


</div>

</body>
</html>