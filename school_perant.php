<!-- <?php

// $host = "localhost";
// $dbname = "school_db";
// $username = "root";
// $password = "";

// try {
//     $pdo = new PDO(
//         "mysql:host=$host;dbname=$dbname;charset=utf8",
//         $username,
//         $password
//     );

//     $pdo->setAttribute(
//         PDO::ATTR_ERRMODE,
//         PDO::ERRMODE_EXCEPTION
//     );

// } catch (PDOException $e) {
//     die("Database Connection Failed: " . $e->getMessage());

// }


// /////////////////////////////////////////////////////////////////////
// <?php
// require_once "auth_check.php";

// if ($_SESSION["role"] != "admin") {
//     header("Location: student.php");
//     exit();
// }
// ///////////////////////////////////////////////////////////////////

// <?php
// session_start();
// require_once "config.php";

// $error = "";

// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     $username = trim($_POST["username"]);
//     $password = $_POST["password"];

//     $stmt = $pdo->prepare(
//         "SELECT * FROM users WHERE username = ?"
//     );

//     $stmt->execute([$username]);
//     $user = $stmt->fetch(PDO::FETCH_ASSOC);

//     if ($user && password_verify($password, $user["password"])) {
//         session_regenerate_id(true);

//         $_SESSION["user_id"] = $user["id"];
//         $_SESSION["username"] = $user["username"];
//         $_SESSION["role"] = $user["role"];

//         if ($_SESSION["role"] == "admin") {
//             header("Location: index.php");
//         } else {
//             header("Location: student.php");
//         }

//         exit();
//     } else {
//         $error = "Invalid username or password!";
//     }
// }
// ?>

// <!DOCTYPE html>
// <html>
// <head>
//     <title>Login</title>
//     <link rel="stylesheet"
//           href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
// </head>
// <body>
// <div class="container mt-5">
//     <h2>Login</h2>

//     <?php if ($error != ""): ?>
//         <div class="alert alert-danger"><?= $error ?></div>
//     <?php endif; ?>

//     <form method="POST">
//         <div class="mb-3">
//             <label>Username</label>
//             <input type="text" name="username"
//                    class="form-control" required>
//         </div>

//         <div class="mb-3">
//             <label>Password</label>
//             <input type="password" name="password"
//                    class="form-control" required>
//         </div>

//         <button type="submit" class="btn btn-primary w-100">
//             Login
//         </button>
//     </form>

//     <p class="mt-3">
//         No account? <a href="register.php">Register here</a>
//     </p>
// </div>
// </body>
// </html>
// ////////////////////////////////////////////////////////////////////
// <?php
// session_start();

// session_unset();
// session_destroy();

// header("Location: login.php");
// exit();
// /////////////////////////////////////////////////////////////////
// <?php
// if (session_status() === PHP_SESSION_NONE) {
//     session_start();
// }
// ?>

// <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
//     <div class="container">
//         <a class="navbar-brand" href="index.php">
//             WE Student Portal
//         </a>

//         <div class="navbar-nav ms-auto">
//             <?php if (isset($_SESSION["user_id"])): ?>

//                 <span class="navbar-text text-white me-3">
//                     Hi, <?= htmlspecialchars($_SESSION["username"]) ?>
//                 </span>

//                 <a class="nav-link" href="logout.php">Logout</a>

//             <?php else: ?>

//                 <a class="nav-link" href="login.php">Login</a>

//             <?php endif; ?>
//         </div>
//     </div>
// </nav>
// /////////////////////////////////////////////////////////////////////////

// <?php
// require_once "config.php";

// $msg = "";

// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     $username = trim($_POST["username"]);
//     $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
//     $role = $_POST["role"];

//     if (!in_array($role, ["student", "admin"], true)) {
//         $msg = '<div class="alert alert-danger">Invalid role!</div>';
//     } else {
//         try {
//             $stmt = $pdo->prepare(
//                 "INSERT INTO users (username, password, role) VALUES (?, ?, ?)"
//             );

//             $stmt->execute([$username, $password, $role]);

//             $msg = '<div class="alert alert-success">
//                 Registration successful!
//                 <a href="login.php">Login here</a>
//             </div>';
//         } catch (PDOException $e) {
//             if ($e->getCode() == 23000) {
//                 $msg = '<div class="alert alert-danger">
//                     Username already exists!
//                 </div>';
//             } else {
//                 $msg = '<div class="alert alert-danger">
//                     Registration failed!
//                 </div>';
//             }
//         }
//     }
// }
// ////////////////////////////////////////////////////////////////////////////////
// <?php
// require_once "auth_check.php";
// ?> -->