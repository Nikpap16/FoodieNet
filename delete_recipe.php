<?php
include 'db.php';
session_start();

// Έλεγχος αν ο χρήστης είναι συνδεδεμένος και αν ήρθε ID
if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $recipe_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    //  Ελέγχουμε αν η συνταγή ανήκει όντως στον χρήστη πριν τη διαγράψουμε (Security!)
    $stmt = $conn->prepare("DELETE FROM recipes WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $recipe_id, $user_id);

    if ($stmt->execute()) {
        header("Location: my_recipes.php?msg=deleted");
    } else {
        echo "Σφάλμα κατά τη διαγραφή.";
    }
} else {
    header("Location: index.php");
}
?>