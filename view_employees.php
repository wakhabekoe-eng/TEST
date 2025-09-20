<!DOCTYPE html>
<html>
<head>
    <title>View Employees</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="main-content">
        <h2>Employee Records</h2>
        
        <div class="navigation-links">
            <a href="login.php">Add Employee</a>
            <a href="index.php">Home</a>
        </div>
        
        <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "employee_entry";
    
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    if($conn->connect_error){
        die("Connection failed: " . $conn->connect_error);
    }
    
    $sql = "SELECT employee_id, employee_name, starting_time, ending_time, contact_number FROM information";
    $result = $conn->query($sql);
    
    if($result->num_rows > 0){
        echo "<table class='employee-table'>";
        echo "<tr><th>Employee ID</th><th>Name</th><th>Start Time</th><th>End Time</th><th>Contact</th><th>Actions</th></tr>";
        
        while($row = $result->fetch_assoc()){
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row["employee_id"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["employee_name"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["starting_time"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["ending_time"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["contact_number"]) . "</td>";
            echo "<td>";
            echo "<a href='update_employee.php?id=" . urlencode($row["employee_id"]) . "' class='edit-link'>Edit</a>";
            echo "<a href='delete_employee.php?id=" . urlencode($row["employee_id"]) . "' class='delete-link' onclick='return confirm(\"Are you sure?\")'>Delete</a>";
            echo "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<div class='no-data'>No employee records found</div>";
    }
    
    $conn->close();
    ?>
    </div>
</body>
</html>
