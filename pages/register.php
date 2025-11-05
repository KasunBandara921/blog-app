
<?php
require_once __DIR__ . '/../includes/database.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // Basic validation
    if (empty($username) || empty($email) || empty($password) || empty($confirm)) {
        $errors[] = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } elseif ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM user WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Email is already registered.";
        } else {
            // Hash password and insert user
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO user (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hashed]);
            header("Location: login.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Register</title>
  
  
  <script src="https://cdn.tailwindcss.com"></script>


</head>
<body  class="min-h-screen bg-gradient-to-br from-[#111936] to-[#0f162d] flex items-center justify-center text-white" class="register-page">
<div class="w-full max-w-md p-8 bg-[#1a2460] rounded-xl shadow-lg" class="form-container" >  
<h1 class="text-3xl font-bold mb-6 text-center" >Register</h1>
  <?php if (!empty($errors)): ?>
    <ul style="color: red;" class="mb-4 text-red-400 text-sm list-disc list-inside">
      <?php foreach ($errors as $error): ?>
        <li><?= htmlspecialchars($error) ?></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
  
  
  <form method="POST" class="space-y-4">
    <div>
    <label>Username:</label><br>
    <input type="text" name="username" placeholder="kasun123" required class="w-full px-4 py-2 rounded-lg bg-[#0f162d] text-white border border-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
>
    </div>

    <div>
    <label class="block text-sm font-medium mb-1">Email:</label>
    <input class="w-full px-4 py-2 rounded-lg bg-[#0f162d] text-white border border-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
 type="email" name="email" placeholder="you@example.com" required>
    </div>

    <div>
    <label class="block text-sm font-medium mb-1">Password:</label>
    <input class="w-full px-4 py-2 rounded-lg bg-[#0f162d] text-white border border-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
     type="password" name="password" placeholder="••••••••" required>
    </div>
    
    <div>
    <label class="block text-sm font-medium mb-1">Confirm Password:</label><br>
    <input type="password" name="confirm_password" placeholder="••••••••" required
class="w-full px-4 py-2 rounded-lg bg-[#0f162d] text-white border border-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
>
    </div>

    <button type="submit" class="w-full py-2 bg-blue-600 hover:bg-blue-700 rounded-lg font-semibold transition shadow"
>Register</button>
  </form>

  <p class="mt-6 text-center text-sm text-gray-300"
>Already have an account? <a href="login.php" class="text-blue-400 hover:underline"
>Login here</a>.</p>
  </div>
  
</body>
</html>