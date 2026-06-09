<?php
include 'db.php';
session_start();

$error_message = ""; // Μεταβλητή για μηνυμα λαθους

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Αναζήτηση του χρήστη στη βάση δεδομένων
    $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        
        // Έλεγχος κωδικού
        if (password_verify($pass, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $user;
            header("Location: index.php"); // Ανακατεύθυνση στην αρχική
            exit(); 
        } else {
            $error_message = "Λάθος κωδικός!";
        }
    } else {
        $error_message = "Ο χρήστης δεν βρέθηκε!";
    }
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodieNet - Σύνδεση</title>
    
    

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
   
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="text-center mb-4">Σύνδεση στο FoodieNet</h3>
                    
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                       
                        <button type="submit" name="login" class="btn btn-primary w-100">Είσοδος</button>
                    </form>
                    
                    <div class="mt-3 text-center">
                        <small>Δεν έχεις λογαριασμό; <a href="register.php">Γίνε μέλος εδώ</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    // Αν η PHP βρήκε σφάλμα, το SweetAlert2 θα το εμφανίσει ομοιόμορφα
    <?php if (!empty($error_message)): ?>
        Swal.fire({
            icon: 'error',
            title: 'Αποτυχία Σύνδεσης',
            text: '<?php echo $error_message; ?>',
            confirmButtonColor: '#0d6efd', 
            confirmButtonText: 'Δοκίμασε ξανά'
        });
    <?php endif; ?>
</script>

</body>
</html>