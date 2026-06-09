<?php
include 'db.php';
session_start();

if (isset($_POST['update']) && isset($_SESSION['user_id'])) {
    $recipe_id = $_POST['recipe_id'];
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $user_id = $_SESSION['user_id'];

    // Ανέβασμα νέας εικόνας αν υπάρχει
    if ($_FILES['recipe_image']['name'] != "") {
        $img_name = "recipe_" . time() . "_" . $_FILES['recipe_image']['name'];
        move_uploaded_file($_FILES['recipe_image']['tmp_name'], "uploads/" . $img_name);
        
        $stmt = $conn->prepare("UPDATE recipes SET title=?, description=?, image=? WHERE id=? AND user_id=?");
        $stmt->bind_param("sssii", $title, $desc, $img_name, $recipe_id, $user_id);
    } else {
        // Διατήρηση παλιάς εικόνας
        $stmt = $conn->prepare("UPDATE recipes SET title=?, description=? WHERE id=? AND user_id=?");
        $stmt->bind_param("ssii", $title, $desc, $recipe_id, $user_id);
    }

    if ($stmt->execute()) {
        header("Location: my_recipes.php?msg=updated");
    } else {
        echo "Σφάλμα κατά την ενημέρωση.";
    }
}
?>