<?php
include 'db.php';
session_start();

$recipe_id = $_GET['id'];

// Φέρνει τη συνταγή και το όνομα του δημιουργού
$stmt = $conn->prepare("SELECT recipes.*, users.username FROM recipes JOIN users ON recipes.user_id = users.id WHERE recipes.id = ?");
$stmt->bind_param("i", $recipe_id);
$stmt->execute();
$recipe = $stmt->get_result()->fetch_assoc();

if (!$recipe) {
    die("Η συνταγή δεν βρέθηκε!");
}

$count_stmt = $conn->prepare("SELECT COUNT(*) as total FROM likes WHERE recipe_id = ?");
$count_stmt->bind_param("i", $recipe_id);
$count_stmt->execute();
$likes_total = $count_stmt->get_result()->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title><?php echo $recipe['title']; ?> - FoodieNet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">🍴 FoodieNet</a>
    </div>
</nav>

<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <img src="uploads/<?php echo $recipe['image']; ?>" class="card-img-top" alt="recipe image">
                <div class="card-body">
                    <h1 class="card-title"><?php echo htmlspecialchars($recipe['title']); ?></h1>
                    <p class="text-muted">Από τον χρήστη: <strong>@<?php echo $recipe['username']; ?></strong></p>
                    <hr>
                    <h5>Εκτέλεση</h5>
                    <p style="white-space: pre-line;"><?php echo htmlspecialchars($recipe['description']); ?></p>
                </div>
                <div class="card-footer bg-white">
                    <button class="btn btn-outline-danger" id="likeBtn">❤️ Like</button>
                    <span id="likeCount" class="ms-2"><?php echo $likes_total; ?> likes</span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">Σχόλια</div>
                <div class="card-body" id="commentsSection" style="max-height: 500px; overflow-y: auto;">
                    <?php
                    $comm_stmt = $conn->prepare("SELECT comments.*, users.username FROM comments JOIN users ON comments.user_id = users.id WHERE recipe_id = ? ORDER BY id DESC");
                    $comm_stmt->bind_param("i", $recipe_id);
                    $comm_stmt->execute();
                    $comments = $comm_stmt->get_result();

                    while($c = $comments->fetch_assoc()): ?>
                        <div class="mb-3 p-2 bg-light rounded shadow-sm">
                            <div class="d-flex justify-content-between">
                                <strong>@<?php echo $c['username']; ?>:</strong>
                                
                                <?php if(isset($_SESSION['user_id']) && $_SESSION['user_id'] == $c['user_id']): ?>
                                    <div>
                                        <button class="btn btn-sm text-warning p-0 me-1 edit-comment-btn" 
                                                data-id="<?php echo $c['id']; ?>" 
                                                data-comment="<?php echo htmlspecialchars($c['comment']); ?>">
                                            ✎
                                        </button>
                                        <button class="btn btn-sm text-danger p-0 delete-comment-btn" 
                                                data-id="<?php echo $c['id']; ?>">
                                            &times;
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <p class="mb-0 small"><?php echo htmlspecialchars($c['comment']); ?></p>
                        </div>
                    <?php endwhile; ?>
                </div>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                <div class="card-footer">
                    <form action="add_comment.php" method="POST">
                        <input type="hidden" name="recipe_id" value="<?php echo $recipe_id; ?>">
                        <textarea name="comment" class="form-control mb-2" placeholder="Γράψε ένα σχόλιο..." required></textarea>
                        <button type="submit" class="btn btn-primary btn-sm w-100">Δημοσίευση</button>
                    </form>
                </div>
                <?php else: ?>
                    <div class="card-footer text-center small text-muted">
                        Πρέπει να <a href="login.php">συνδεθείς</a> για να σχολιάσεις.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="edit_comment.php" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Επεξεργασία Σχολίου</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="comment_id" id="modal_comment_id">
                <input type="hidden" name="recipe_id" value="<?php echo $recipe_id; ?>">
                <textarea name="new_comment" id="modal_comment_text" class="form-control" rows="3" required></textarea>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Αποθήκευση</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// --- ΛΟΓΙΚΗ LIKE ---
document.getElementById('likeBtn').addEventListener('click', function() {
    let recipeId = <?php echo $recipe_id; ?>;
    let formData = new FormData();
    formData.append('recipe_id', recipeId);

    fetch('like_process.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById('likeCount').innerText = data + " likes";
        this.classList.toggle('btn-danger');
        this.classList.toggle('btn-outline-danger');
    });
});

// --- ΛΟΓΙΚΗ ΕΠΕΞΕΡΓΑΣΙΑΣ ΣΧΟΛΙΟΥ ---
document.querySelectorAll('.edit-comment-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        const text = this.getAttribute('data-comment');
        
        document.getElementById('modal_comment_id').value = id;
        document.getElementById('modal_comment_text').value = text;
        
        new bootstrap.Modal(document.getElementById('editModal')).show();
    });
});

// --- ΛΟΓΙΚΗ ΔΙΑΓΡΑΦΗΣ ΣΧΟΛΙΟΥ ---
document.querySelectorAll('.delete-comment-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        const recipeId = <?php echo $recipe_id; ?>;

        Swal.fire({
            title: 'Είσαι σίγουρος;',
            text: "Το σχόλιο θα διαγραφεί οριστικά!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ναι, διαγραφή!',
            cancelButtonText: 'Άκυρο'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `delete_comment.php?id=${id}&recipe_id=${recipeId}`;
            }
        });
    });
});

// --- ΕΜΦΑΝΙΣΗ SUCCESS MESSAGES ---
const urlParams = new URLSearchParams(window.location.search);
if (urlParams.get('msg') === 'success') {
    Swal.fire('Τέλεια!', 'Το σχόλιό σου δημοσιεύτηκε!', 'success');
} else if (urlParams.get('msg') === 'deleted') {
    Swal.fire('Διαγράφηκε!', 'Το σχόλιο αφαιρέθηκε.', 'success');
} else if (urlParams.get('msg') === 'updated') {
    Swal.fire('Ενημερώθηκε!', 'Το σχόλιο τροποποιήθηκε.', 'success');
}
if (urlParams.has('msg')) {
    window.history.replaceState({}, document.title, window.location.pathname + "?id=<?php echo $recipe_id; ?>");
}
</script>
</body>
</html>