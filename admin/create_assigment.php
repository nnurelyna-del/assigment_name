<?php include("../header.php"); ?>

<?php
if ($_SESSION['user']['role'] != 'admin') {
    die("Access denied");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $desc = $_POST['description'];

    if (empty($title) || empty($desc)) {
        echo "All fields required";
    } else {
        $stmt = $conn->prepare("INSERT INTO assignments(title,description) VALUES (?,?)");
        $stmt->bind_param("ss", $title, $desc);
        $stmt->execute();
        echo "Assignment created";
    }
}
?>

<form method="POST">
<input name="title" required>
<textarea name="description" required></textarea>
<button type="submit">Create</button>
</form>