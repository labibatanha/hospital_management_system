
<?php
include "config/db.php";

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("Invalid Patient ID");
}

$id = (int) $_GET['id'];

$sql = "DELETE FROM patient WHERE Patient_Id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        header("Location: read.php");
        exit();
    } else {
        echo "Patient not found!";
    }

} else {
    echo "Delete failed: " . mysqli_error($conn);
}
?>
<br>
<a href="read.php">Back to Patient List</a>
