<?php
include '../config/koneksi.php'; 

$error_message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $koneksi->real_escape_string($_POST['username']);
    $password = $_POST['password']; 

    $query = "SELECT id, nama, password FROM admin WHERE username = '$username'";
    $result = $koneksi->query($query);
    $user_data = $result->fetch_assoc();

    if ($user_data) {
        if (password_verify($password, trim($user_data['password']))) {
            
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $user_data['id']; 
            $_SESSION['admin_nama'] = trim($user_data['nama']);
            
            header('Location: dashboard.php');
            exit;
        } else {
            $error_message = "Username atau Password salah.";
        }
    } else {
        $error_message = "Username atau Password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Admin Login Asta Pariwisata</title>
    <link rel="stylesheet" href="../public/css/style.css"> 
</head>
<body>
    <main class="form-container">
        <div class="login-container form-box">
            <h2>🔑 Admin Login Asta Pariwisata</h2>
            
            <?php if ($error_message): ?>
                <p style="color: #c0392b; font-weight: bold; padding: 10px; background: #fbecec; border-radius: 4px; border: 1px solid #f0b4b4; text-align: center;">
                    <?php echo $error_message; ?>
                </p>
            <?php endif; ?>

            <form method="POST">
                <label for="username">Username:</label>
                <input type="text" name="username" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                
                <label for="password">Password:</label>
                <input type="password" name="password" required>
                
                <button type="submit" class="btn btn-submit">Login</button>
            </form>
        </div>
    </main>
</body>
</html>