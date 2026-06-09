<?php
include 'db.php';
session_start();

// Αν δεν είναι συνδεδεμένος ο χρήστης, ανακατεύθυνση στο login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Οι Συνταγές Μου - FoodieNet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4 shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">🍴 FoodieNet</a>
        <a href="index.php" class="btn btn-outline-light btn-sm">Επιστροφή στην Αρχική</a>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Οι Συνταγές Μου</h2>
        <a href="add_recipe.php" class="btn btn-success">Προσθήκη Νέας</a>
    </div>

    <div class="row">
        <?php
        // SQL query για να φέρουμε μονο τις συνταγές του συνδεδεμένου χρήστη
        $stmt = $conn->prepare("SELECT * FROM recipes WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0):
            while($row = $result->fetch_assoc()): ?>
                
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-primary">
                        
                        <img src="uploads/<?php echo $row['image']; ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Συνταγή">
                        
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                            <p class="card-text text-muted small">
                                Δημοσιεύτηκε: <?php echo date('d/m/Y', strtotime($row['created_at'])); ?>
                            </p>
                        </div>

         <div class="card-footer bg-white d-flex justify-content-between align-items-center">
            <a href="view_recipe.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Προβολή</a>
            <a href="edit_recipe.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-warning btn-sm">Επεξεργασία</a>
    
             <a href="#" 
                data-href="delete_recipe.php?id=<?php echo $row['id']; ?>" 
                class="btn btn-outline-danger btn-sm delete-btn">Διαγραφή</a>
                    </div>

                    </div> </div> <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    Δεν έχετε ανέβάσει ακόμα κάποια συνταγή. <br>
                    <a href="add_recipe.php" class="alert-link">Πατήστε εδώ για να ξεκινήσετε!</a>
                </div>
            </div>
        <?php endif; ?>
    </div> </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Επιλέγουμε όλα τα κουμπιά με την κλάση delete-btn
document.querySelectorAll('.delete-btn').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault(); // Σταματάει το άμεσο άνοιγμα του link
        
        const deleteUrl = this.getAttribute('data-href');

        Swal.fire({
            title: 'Είστε σίγουρος;',
            text: "Η συνταγή θα διαγραφεί οριστικά!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ναι, διαγραφή!',
            cancelButtonText: 'Ακύρωση'
        }).then((result) => {
            if (result.isConfirmed) {
                // Αν ο χρήστης πατήσει το κόκκινο κουμπί, τον στέλνουμε στο delete_recipe.php
                window.location.href = deleteUrl;
            }
        });
    });
});
</script>
<script>
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('msg') === 'deleted') {
        Swal.fire(
            'Διαγράφηκε!',
            'Η συνταγή σου αφαιρέθηκε με επιτυχία.',
            'success'
        );
        // Καθαρισμός του URL
        window.history.replaceState({}, document.title, window.location.pathname);

    }
    // Έλεγχος για το μήνυμα "updated"
if (urlParams.get('msg') === 'updated') {
    Swal.fire({
        title: 'Ενημερώθηκε!',
        text: 'Οι αλλαγές στη συνταγή σου αποθηκεύτηκαν.',
        icon: 'success',
        confirmButtonColor: '#ffc107' 
    });
    window.history.replaceState({}, document.title, window.location.pathname);
}
</script>


</body>
</html>