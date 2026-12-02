
<?php
include "config/db.php";

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("Invalid Patient ID");
}

$id = (int) $_GET['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM patient WHERE Patient_Id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$patient = mysqli_fetch_assoc($result);

if (!$patient) {
    die("Patient not found!");
}

if (isset($_POST['update'])) {

    $name = $_POST['Full_Name'];
    $gender = $_POST['Gender'];
    $dob = $_POST['Date_Of_Birth'];
    $blood = $_POST['Blood_Group'];
    $address = $_POST['Address'];
    $phone = $_POST['Phone_Number'];
    $emergency = $_POST['Emergency_Contact'];
    $date = $_POST['Registration_Date'];

    $sql = "UPDATE patient SET
        Full_Name = ?,
        Gender = ?,
        Date_Of_Birth = ?,
        Blood_Group = ?,
        Address = ?,
        Phone_Number = ?,
        Emergency_Contact = ?,
        Registration_Date = ?
        WHERE Patient_Id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "ssssssssi",
        $name, $gender, $dob, $blood,
        $address, $phone, $emergency, $date, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: read.php");
        exit();
    } else {
        echo "Update failed: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Patient</title>
</head>
<body>

<h2>Update Patient Information</h2>

<form method="POST">

    Full Name:
    <input type="text" name="Full_Name"
    value="<?php echo htmlspecialchars($patient['Full_Name']); ?>" required>
    <br><br>

    Gender:
    <select name="Gender" required>
        <option value="Male" <?php if($patient['Gender']=="Male") echo "selected"; ?>>Male</option>
        <option value="Female" <?php if($patient['Gender']=="Female") echo "selected"; ?>>Female</option>
        <option value="Other" <?php if($patient['Gender']=="Other") echo "selected"; ?>>Other</option>
    </select>
    <br><br>

    Date of Birth:
    <input type="date" name="Date_Of_Birth"
    value="<?php echo htmlspecialchars($patient['Date_Of_Birth']); ?>">
    <br><br>

    Blood Group:
    <input type="text" name="Blood_Group"
    value="<?php echo htmlspecialchars($patient['Blood_Group']); ?>">
    <br><br>

    Address:
    <input type="text" name="Address"
    value="<?php echo htmlspecialchars($patient['Address']); ?>">
    <br><br>

    Phone Number:
    <input type="text" name="Phone_Number"
    value="<?php echo htmlspecialchars($patient['Phone_Number']); ?>">
    <br><br>

    Emergency Contact:
    <input type="text" name="Emergency_Contact"
    value="<?php echo htmlspecialchars($patient['Emergency_Contact']); ?>">
    <br><br>

    Registration Date:
    <input type="date" name="Registration_Date"
    value="<?php echo htmlspecialchars($patient['Registration_Date']); ?>" required>
    <br><br>

    <button type="submit" name="update">Update Patient</button>

</form>

<br>
<a href="read.php">Back to Patient List</a>

</body>
</html>
