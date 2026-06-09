<?php
include 'db.php';
session_start();

if (isset($_POST['comment']) && isset($_SESSION['user_id'])) {
    $recipe_id = $_POST['recipe_id'];
    $user_id = $_SESSION['user_id'];
    $text = $_POST['comment'];

    $stmt = $conn->prepare("INSERT INTO comments (recipe_id, user_id, comment) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $recipe_id, $user_id, $text);
    $stmt->execute();

    // Επιστροφή στη συνταγή
    header("Location: view_recipe.php?id=" . $recipe_id . "&msg=success");
    exit();
}
?>