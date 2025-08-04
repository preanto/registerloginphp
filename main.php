<?php
include 'db.php';

$userData = null;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["search_user"])) {
    $username = $_POST["username"];
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $userData = $result->fetch_assoc();
    } else {
        $error = "No user found with that username.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User and Employee Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Search User by Username</h2>
    <form id="search" method="POST" action="">
        <input type="text" name="username" placeholder="Enter username" required>
        <button type="submit" name="search_user">Search</button>
    </form>

    <?php if ($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <?php if ($userData): ?>
        <h3>User Details:</h3>
        <p><strong>ID:</strong> <?php echo $userData['id']; ?></p>
        <p><strong>Username:</strong> <?php echo $userData['username']; ?></p>
        <p><strong>Email:</strong> <?php echo $userData['email']; ?></p>
        <p><strong>Role:</strong> <?php echo $userData['role']; ?></p>
    <?php endif; ?>

    <hr>

    <h2>Employee Data Entry</h2>
    <form id="employeeForm" method="POST" action="#">
        <label for="empName">Employee Name:</label>
        <input type="text" id="empName" name="empName" required>

        <label for="empGender">Gender:</label>
        <select id="empGender" name="empGender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>

        <label for="empEmail">Email ID:</label>
        <input type="email" id="empEmail" name="empEmail" required>

        <label for="empDept">Department:</label>
        <input type="text" id="empDept" name="empDept" required>

        <label for="empAddress">Address:</label>
        <textarea id="empAddress" name="empAddress" rows="3" required></textarea>

        <div class="button-group">
            <button type="submit" name="save">Save</button>
            <button type="submit" name="modify">Modify</button>
            <button type="submit" name="delete">Delete</button>
        </div>
    </form>

</body>
</html>

<?php
$conn->close();
?>
