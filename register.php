<?php
require_once "config.php";

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $role = $_POST["role"];

    if (!in_array($role, ["student", "admin"], true)) {
        $msg = '<div class="alert alert-danger">Invalid role!</div>';
    } else {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO users (username, password, role) VALUES (?, ?, ?)"
            );

            $stmt->execute([$username, $password, $role]);

            $msg = '<div class="alert alert-success">
                Registration successful!
                <a href="login.php">Login here</a>
            </div>';
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $msg = '<div class="alert alert-danger">
                    Username already exists!
                </div>';
            } else {
                $msg = '<div class="alert alert-danger">
                    Registration failed!
                </div>';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Register</h2>

    <?= $msg ?>

    <form method="POST">
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username"
                   class="form-control" maxlength="50" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-control">
                <option value="student">Student</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success w-100">
            Register
        </button>
    </form>
</div>
</body>
</html>