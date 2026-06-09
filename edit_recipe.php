<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$recipe_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Φέρνουμε τη συνταγή αλλά ελέγχουμε να ανήκει στον χρήστη
$stmt = $conn->prepare("SELECT * FROM recipes WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $recipe_id, $user_id);
$stmt->execute();
$recipe = $stmt->get_result()->fetch_assoc();

if (!$recipe) { die("Δεν έχετε δικαίωμα επεξεργασίας."); }
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Επεξεργασία - FoodieNet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow col-md-8 mx-auto">
        <div class="card-header bg-warning"><h4>Επεξεργασία Συνταγής</h4></div>
        <div class="card-body">
            <form action="update_process.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="recipe_id" value="<?php echo $recipe['id']; ?>">
                
                <div class="mb-3">
                    <label class="form-label">Τίτλος</label>
                    <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($recipe['title']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Εκτέλεση</label>
                    <textarea name="description" class="form-control" rows="5" required><?php echo htmlspecialchars($recipe['description']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Αλλαγή Φωτογραφίας (προαιρετικά)</label>
                    <input type="file" name="recipe_image" class="form-control">
                    <small>Τωρινή: <?php echo $recipe['image']; ?></small>
                </div>

                <button type="submit" name="update" class="btn btn-primary">Αποθήκευση Αλλαγών</button>
                <a href="my_recipes.php" class="btn btn-secondary">Ακύρωση</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>