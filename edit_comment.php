<?php
include 'db.php';
session_start();

if (isset($_POST['comment_id'])) {
    $id = $_POST['comment_id'];
    $recipe_id = $_POST['recipe_id'];
    $new_text = $_POST['new_comment'];
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("UPDATE comments SET comment = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("sii", $new_text, $id, $user_id);

    if ($stmt->execute()) {
        header("Location: view_recipe.php?id=$recipe_id&msg=updated");
    }
}
?>