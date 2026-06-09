<?php
include 'db.php';
session_start();

if (isset($_POST['recipe_id']) && isset($_SESSION['user_id'])) {
    $recipe_id = $_POST['recipe_id'];
    $user_id = $_SESSION['user_id'];

    // Ελέγχοει αν έχει ήδη κάνει like (
    $check = $conn->prepare("SELECT id FROM likes WHERE recipe_id = ? AND user_id = ?");
    $check->bind_param("ii", $recipe_id, $user_id);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows == 0) {
        // Αν δεν έχει κάνει, προσθέτει το λαικ
        $ins = $conn->prepare("INSERT INTO likes (recipe_id, user_id) VALUES (?, ?)");
        $ins->bind_param("ii", $recipe_id, $user_id);
        $ins->execute();
    } else {
        // Αλλιώς κάνει unlike
        $del = $conn->prepare("DELETE FROM likes WHERE recipe_id = ? AND user_id = ?");
        $del->bind_param("ii", $recipe_id, $user_id);
        $del->execute();
    }

    // Επιστρέφουμε τον νέο σύνολο likes
    $count = $conn->prepare("SELECT COUNT(*) as total FROM likes WHERE recipe_id = ?");
    $count->bind_param("i", $recipe_id);
    $count->execute();
    $total = $count->get_result()->fetch_assoc();
    
    echo $total['total']; // Αυτό το νούμερο θα διαβάσει η JS
}
?>