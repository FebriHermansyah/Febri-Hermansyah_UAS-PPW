<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background: #e9ecef; display: flex; align-items: center; justify-content: center; height: 100vh; }</style>
</head>
<body>
    <div class="card shadow p-4" style="width: 350px;">
        <h4 class="text-center mb-4 text-primary"><strong>LOGIN ADMIN</strong></h4>
        <form action="proses.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="user" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="pass" class="form-control" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100">MASUK</button>
        </form>
    </div>
</body>
</html>