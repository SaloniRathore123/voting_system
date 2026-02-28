<?php
include 'db.php';

if (isset($_COOKIE['has_voted'])) {
    header("Location: index.php?status=already_voted");
    exit();
}

if (isset($_POST['submit_vote']) && isset($_POST['color_id'])) {
    $id = $_POST['color_id'];

    $stmt = $conn->prepare("UPDATE colors SET votes = votes + 1 WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        setcookie("has_voted", "true", time() + (86400 * 30), "/");
        header("Location: index.php?status=success");
        exit();
    } else {
        echo "Database Error: " . $stmt->error;
    }
    $stmt->close();
}
$conn->close();
?>