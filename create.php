
<?php
include "config/db.php";

$message = "";

if (isset($_POST['submit'])) {

    $name = $_POST['Full_Name'];
    $gender = $_POST['Gender'];
    $dob = $_POST['Date_Of_Birth'];
    $blood = $_POST['Blood_Group'];
    $address = $_POST['Address'];
    $phone = $_POST['Phone_Number'];
    $emergency = $_POST['Emergency_Contact'];
    $date = $_POST['Registration_Date'];

    $sql = "INSERT INTO patient
    (Full_Name, Gender, Date_Of_Birth, Blood_Group,
    Address, Phone_Number, Emergency_Contact, Registration_Date)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "ssssssss",
        $name, $gender, $dob, $blood,
        $address, $phone, $emergency, $date
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: read.php");
        exit();
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Patient</title>
</head>
<body>

<h2>Add New Patient</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    Full Name:
    <input type="text" name="Full_Name" required><br><br>

    Gender:
    <select name="Gender" required>
        <option value="">Select Gender</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
        <option value="Other">Other</option>
    </select><br><br>

    Date of Birth:
    <input type="date" name="Date_Of_Birth" required><br><br>

    Blood Group:
    <input type="text" name="Blood_Group"><br><br>

    Address:
    <input type="text" name="Address"><br><br>

    Phone Number:
    <input type="text" name="Phone_Number"><br><br>

    Emergency Contact:
    <input type="text" name="Emergency_Contact"><br><br>

    Registration Date:
    <input type="date" name="Registration_Date"
           value="<?php echo date('Y-m-d'); ?>" required><br><br>

    <button type="submit" name="submit">Add Patient</button>

</form>

<br>
<a href="index.php">Back to Home</a>

</body>
</html>
