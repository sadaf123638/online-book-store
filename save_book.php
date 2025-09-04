<?php
include './connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $thumbnail = $_POST['thumbnail'];
    $link = $_POST['link'];

    // Check if already exists
    $check = $conn->prepare("SELECT id FROM books WHERE title = ? AND author = ?");
    $check->bind_param("ss", $title, $author);
    $check->execute();
    $check->store_result();

    if ($check->num_rows === 0) {
        $stmt = $conn->prepare("INSERT INTO books (title, author, thumbnail, link) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $title, $author, $thumbnail, $link);
        $stmt->execute();
    }

    // Redirect to actual book
    header("Location: $link");
    exit();
}
?>
