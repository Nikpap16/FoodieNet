<?php
include 'db.php';
session_start();
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>FoodieNet - Αρχική</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">🍴 FoodieNet</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a href="my_recipes.php" class="btn btn-outline-info btn-sm me-2">Οι Συνταγές μου</a>
                    </li>
                    <li class="nav-item">
                        <a href="add_recipe.php" class="btn btn-success btn-sm me-3">Νέα Συνταγή</a>
                    </li>
                    <li class="nav-item">
                        <span class="navbar-text text-light me-3">
                            Γεια σου, <strong><?php echo $_SESSION['username']; ?></strong>!
                        </span>
                    </li>
                    <li class="nav-item">
                        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a href="login.php" class="btn btn-primary btn-sm me-2">Είσοδος</a>
                    </li>
                    <li class="nav-item">
                        <a href="register.php" class="btn btn-outline-light btn-sm">Εγγραφή</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <h2 class="mb-4">Πρόσφατες Συνταγές</h2>
    <div class="row">
        <?php
        // SQL query για να πάρουμε τις συνταγές και το όνομα του χρήστη που τις ανέβασε
        $sql = "SELECT recipes.*, users.username FROM recipes 
                JOIN users ON recipes.user_id = users.id 
                ORDER BY recipes.created_at DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <img src="uploads/<?php echo $row['image']; ?>" class="card-img-top" alt="recipe image" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                            <p class="card-text text-muted small">Από: @<?php echo $row['username']; ?></p>
                            <p class="card-text"><?php echo substr(htmlspecialchars($row['description']), 0, 100); ?>...</p>
                        </div>
                        <div class="card-footer bg-transparent border-top-0">
                            <a href="view_recipe.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary btn-sm w-100">Διαβάστε περισσότερα</a>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div class='col-12'><p class='alert alert-info'>Δεν υπάρχουν ακόμα συνταγές. Γίνε ο πρώτος που θα ανεβάσει!</p></div>";
        }
        ?>
    </div>
</div>
<script>
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('status') === 'success') {
        Swal.fire({
            title: 'Συγχαρητήρια!',
            text: 'Η συνταγή σας δημοσιεύτηκε με επιτυχία στο FoodieNet!',
            icon: 'success',
            confirmButtonColor: '#198754' // Το πράσινο (success) του Bootstrap
        });
        
        // Καθαρίζουμε το URL για να μην ξαναβγαίνει το μήνυμα στο refresh
        window.history.replaceState({}, document.title, window.location.pathname);
    }
</script>
</body>
</html>