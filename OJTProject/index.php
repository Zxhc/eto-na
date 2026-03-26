<?php include "./include/loginResponseHandler.php";?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HEPC JIG IMS | Login</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="./pages/signup/signup.css  ">
    <link rel="stylesheet" href="./style.css">
</head>
<body>

  <div class = "login-container"> 
    <div class="login-wrapper">
         <div class="brand-side hide-on-mobile">
            <div style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                <img src="./src/hepc.jpg" alt="HEPC Logo" style="width: 300px; height: auto; margin-bottom: 10px; border-radius:30px ;">
                <p style="font-size: 1.2rem; font-weight: 500; text-align: center;">Inventory Management System</p>
            </div>
            
            <footer style="width: 100%; text-align: center; color: rgba(255,255,255,0.6); font-size: 0.75rem;">
                <p style="margin: 0; font-size: 10px;">&copy; <?= date("Y"); ?> JIG IMS</p>
                <p style="margin-top: 2px; font-size: 10px;">Developed by Elijah Boon & Chaz Honrada</p>
            </footer>
        </div>

        <div class="form-side">
            <div class="form-header">
                <img src="./src/hepc.jpg" alt="www" style="width: 70px; height: auto; border-radius: 8px;" class="mobile-logo">
                <h2>Login</h2>
                <p class="desktop-text">Welcome Back!</p>
                <p class="mobile-text">Welcome to JIG IMS</p>
            </div>

            <form action="" method="POST">
                <div class="input-box">
                    <span class="material-symbols-outlined">person</span>
                    <input type="text" name="username" placeholder="Username" >
                </div>

                <div class="input-box">
                    <span class="material-symbols-outlined">lock</span>
                    <input type="password" name="password" placeholder="Password" >
                </div>

                <button type="submit" class="login-btn">
                    LOGIN
                    <span class="material-symbols-outlined">double_arrow</span>
                </button>
            </form> 

            <p style="text-align:center; margin-top:20px; font-size:0.9rem; color:#666;">
                <a href="./component/umtd/manuals.html" style="color:#1e293b; text-decoration:none; font-weight:bold;">Manual & Documentation</a>
            </p>
            
            <p style="text-align:center; margin-top:20px; font-size:0.9rem; color:#666;">
                Don't have an account? <a href="./pages/signup/signup.php" style="color:#d32f2f; text-decoration:none; font-weight:bold;">Sign Up</a>
            </p>
        </div>
    </div>
  </div>
<script src="./icons/sweetalert2.all.min.js"></script>

<?php if (!empty($status)): ?>
<script>
   <script src="../../icons/sweetalert2.all.min.js"></script>

<script>
    window.authStatus = "<?= $status ?>";
    window.authMsg = "<?= addslashes($msg_text) ?>";
</script>

<script src="script.js"></script>
</script>
<?php endif; ?>
</body>
</html>