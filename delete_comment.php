<?php
include 'db.php';
session_start();

// Έλεγχος αν υπάρχουν τα απαραίτητα δεδομένα και αν ο χρήστης είναι συνδεδεμένος
if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $id = $_GET['id'];
    $recipe_id = $_GET['recipe_id'];
    $user_id = $_SESSION['user_id'];

    // Διαγραφή ΜΟΝΟ αν το σχόλιο ανήκει στον συνδεδεμένο χρήστη (Ασφάλεια)
    $stmt = $conn->prepare("DELETE FROM comments WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $id, $user_id);

    if ($stmt->execute()) {
        // Επιστροφή στη συνταγή με μήνυμα επιτυχίας
        header("Location: view_recipe.php?id=$recipe_id&msg=deleted");
        exit();
    } else {
        echo "Σφάλμα κατά τη διαγραφή: " . $conn->error;
    }
} else {
    echo "Μη εξουσιοδοτημένη πρόσβαση.";
}
?>