<?php
// Ξεκινάμε το session για να δουμε αν ο χρηστης ειναι συνδεδεμενος
session_start();

// Αν δεν είναι συνδεδεμένος, ανακατευθύνεται 
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>FoodieNet - Προσθήκη Συνταγής</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Προσθήκη SweetAlert2 Library -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">FoodieNet</a>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Ανέβασε τη Συνταγή σου</h4>
                </div>
                <div class="card-body">
                    
                    <form action="upload_recipe.php" method="POST" enctype="multipart/form-data" id="recipeForm">
                        
                        <div class="mb-3">
                            <label class="form-label">Τίτλος Συνταγής</label>
                            <input type="text" name="title" id="title" class="form-control" placeholder="π.χ. Γεμιστά με Κιμά" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Εκτέλεση & Υλικά</label>
                            <textarea name="description" id="description" class="form-control" rows="5" placeholder="Περίγραψε τη διαδικασία..." required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Φωτογραφία Συνταγής</label>
                            <input type="file" name="recipe_image" id="recipe_image" class="form-control" accept="image/*">
                            <div class="form-text">Ανέβασε μια ωραία φωτό για να πάρεις περισσότερα Likes!</div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="submit" class="btn btn-success btn-lg">Upload to FoodieNet</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('recipeForm').onsubmit = function(e) {
    let title = document.getElementById('title').value.trim();
    let desc = document.getElementById('description').value.trim();

    if(title.length < 5) {
        e.preventDefault(); // Σταματάει την αποστολή της φόρμας
        Swal.fire({
            icon: 'error',
            title: 'Προσοχή!',
            text: 'Ο τίτλος πρέπει να είναι τουλάχιστον 5 χαρακτήρες!',
            confirmButtonColor: '#0d6efd'
        });
        return false;
    }
    
    if(desc.length < 10) {
        e.preventDefault(); // Σταματάει την αποστολή της φόρμας
        Swal.fire({
            icon: 'error',
            title: 'Προσοχή!',
            text: 'Η περιγραφή είναι πολύ μικρή, δώσε περισσότερες λεπτομέρειες!',
            confirmButtonColor: '#0d6efd'
        });
        return false;
    }
};
</script>

</body>
</html>