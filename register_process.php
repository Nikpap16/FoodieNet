<?php
include 'db.php';

$error_message = ""; // Μεταβλητή για μηνυμα λαθους

if (isset($_POST['register'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

   
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

    // Έλεγχος αν υπάρχει ήδη το username 
    $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check_stmt->bind_param("s", $user);
    $check_stmt->execute();
    $res = $check_stmt->get_result();

    if ($res->num_rows > 0) {
        $error_message = "Το όνομα χρήστη χρησιμοποιείται ήδη!";
    } else {
        // Εισαγωγή στη βάση
        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $user, $hashed_pass);

        if ($stmt->execute()) {
            // ανακατευθυνση στο login με μήνυμα επιτυχίας
            header("Location: login.php?msg=success");
            exit();
        } else {
            $error_message = "Σφάλμα κατά την εγγραφή. Παρακαλώ δοκιμάστε ξανά.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodieNet - Εγγραφή</title>
    
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
  
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="text-center mb-4">Γίνε μέλος στο FoodieNet</h3>
                    
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" name="register" class="btn btn-success w-100">Δημιουργία Λογαριασμού</button>
                    </form>
                    
                    <div class="mt-3 text-center">
                        <small>Έχεις ήδη λογαριασμό; <a href="login.php">Συνδέσου εδώ</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript για το SweetAlert2 -->
<script>
    // Αν η PHP βρήκε σφάλμ εμφάνισε το SweetAlert2
    <?php if (!empty($error_message)): ?>
        Swal.fire({
            icon: 'error',
            title: 'Πρόβλημα Εγγραφής',
            text: '<?php echo $error_message; ?>',
            confirmButtonColor: '#198754', 
            confirmButtonText: 'Επιλέξτε νέο όνομα χρήστη'
        });
    <?php endif; ?>
</script>

</body>
</html>