<?php
include("db.php");

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>

<nav>
<a href="#">Dashboard</a>
<a href="../auth/logout.php">Logout</a>
</nav>