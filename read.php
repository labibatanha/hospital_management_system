
<?php
include "config/db.php";

$sql = "SELECT * FROM patient ORDER BY Patient_Id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patient List</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        th { background: #176b87; color: white; }
        a { text-decoration: none; }
        .edit { color: green; }
        .delete { color: red; }
    </style>
</head>
<body>

<h2>All Patient Records</h2>

<a href="index.php">Home</a> |
<a href="create.php">Add New Patient</a>

<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Gender</th>
        <th>Date of Birth</th>
        <th>Blood Group</th>
        <th>Address</th>
        <th>Phone</th>
        <th>Emergency Contact</th>
        <th>Registration Date</th>
        <th>Action</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

    <tr>
        <td><?php echo htmlspecialchars($row['Patient_Id']); ?></td>
        <td><?php echo htmlspecialchars($row['Full_Name']); ?></td>
        <td><?php echo htmlspecialchars($row['Gender']); ?></td>
        <td><?php echo htmlspecialchars($row['Date_Of_Birth']); ?></td>
        <td><?php echo htmlspecialchars($row['Blood_Group']); ?></td>
        <td><?php echo htmlspecialchars($row['Address']); ?></td>
        <td><?php echo htmlspecialchars($row['Phone_Number']); ?></td>
        <td><?php echo htmlspecialchars($row['Emergency_Contact']); ?></td>
        <td><?php echo htmlspecialchars($row['Registration_Date']); ?></td>

        <td>
            <a class="edit"
               href="update.php?id=<?php echo urlencode($row['Patient_Id']); ?>">
               Edit
            </a>
            |
            <a class="delete"
               href="delete.php?id=<?php echo urlencode($row['Patient_Id']); ?>"
               onclick="return confirm('Are you sure you want to delete this patient?');">
               Delete
            </a>
        </td>
    </tr>

    <?php } ?>

</table>

</body>
</html>
