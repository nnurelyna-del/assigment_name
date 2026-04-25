<?php include("../header.php"); ?>

<?php
$query = "
SELECT users.name, assignments.title, submissions.file_path
FROM submissions
JOIN users ON submissions.user_id = users.id
JOIN assignments ON submissions.assignment_id = assignments.id
";

$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
    echo $row['name'] . " - " . $row['title'];
    echo "<a href='".$row['file_path']."'>Download</a><br>";
}
?>