<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

 <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
     <div class="container">
         <a class="navbar-brand" href="index.php">
             WE Student Portal
         </a>

        <div class="navbar-nav ms-auto">
            <?php if (isset($_SESSION["user_id"])): ?>

                 <span class="navbar-text text-white me-3">
                     Hi, <?= htmlspecialchars($_SESSION["username"]) ?>
                 </span>

                 <a class="nav-link" href="logout.php">Logout</a>

            <?php else: ?>

                 <a class="nav-link" href="login.php">Login</a>

             <?php endif; ?>
        </div>
   </div>
 </nav>