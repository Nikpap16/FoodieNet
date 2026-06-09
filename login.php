<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>FoodieNet - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="text-center mb-4">Είσοδος στο FoodieNet</h3>
                    <form action="login_process.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary w-100">Σύνδεση</button>
                    </form>
                    <div class="mt-3 text-center">
                        <small>Δεν έχεις λογαριασμό; <a href="register.php">Γράψου εδώ</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>