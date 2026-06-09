<?php
include 'db.php';
session_start();

// Έλεγχος αν ο χρήστης πάτησε το κουμπί και αν είναι συνδεδεμένος
if (isset($_POST['submit']) && isset($_SESSION['user_id'])) {
    
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $user_id = $_SESSION['user_id'];
    $upload_dir = "uploads/";

    //  Προεπιλεγμένο όνομα εικόνας
    $new_img_name = "default.jpg"; 

    //  Έλεγχος αν ο χρήστης ανέβασε όντως αρχείο χωρίς σφάλματα
    if (isset($_FILES['recipe_image']) && $_FILES['recipe_image']['error'] === 0) {
        $img_name = $_FILES['recipe_image']['name'];
        $tmp_name = $_FILES['recipe_image']['tmp_name'];
        
        $file_extension = pathinfo($img_name, PATHINFO_EXTENSION);
        // Δημιουργία μοναδικού ονόματος 
        $new_img_name = "recipe_" . time() . "_" . uniqid() . "." . $file_extension;

        // Μεταφορά του αρχείου στον φάκελο uploads
        move_uploaded_file($tmp_name, $upload_dir . $new_img_name);
    }

    //  Εισαγωγή στη βάση είτε με εικόνα είτε με την default
    $stmt = $conn->prepare("INSERT INTO recipes (user_id, title, description, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $title, $desc, $new_img_name);
    
    if ($stmt->execute()) {
        //  Επιστροφή στην αρχική με το σήμα για το SweetAlert
        header("Location: index.php?status=success");
        exit();
    } else {
        echo "Σφάλμα στη βάση: " . $conn->error;
    }

} else {
    echo "Μη εξουσιοδοτημένη πρόσβαση.";
}
?>