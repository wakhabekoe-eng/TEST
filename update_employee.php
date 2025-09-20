<!DOCTYPE html>
<html>
<head>
    <title>Update Employee</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="main-content">
        <h2>Update Employee</h2>
        
        <?php
$servername="localhost";
$username="root";
$password="";
$dbname="employee_entry";

$conn=new mysqli($servername,$username,$password,$dbname);

if($conn->connect_error){
    die("connection failed: ".$conn->connect_error);
}

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $employee_id=$_POST["employee_id"];
    $employee_name=$_POST["employee_name"];
    $starting_time=$_POST["starting_time"];
    $ending_time=$_POST["ending_time"];
    $contact_number=$_POST["contact_number"];
    
    $sql="UPDATE information SET employee_name=?,starting_time=?,ending_time=?,contact_number=? WHERE employee_id=?";
    $stmt=$conn->prepare($sql);
    $stmt->bind_param("sssss",$employee_name,$starting_time,$ending_time,$contact_number,$employee_id);
    
    if($stmt->execute()){
        echo "<div class='success-message'>Record updated successfully!</div>";
        echo "<div class='navigation-links'>";
        echo "<a href='view_employees.php'>Back to List</a>";
        echo "</div>";
    }else{
        echo "<div class='error-message'>Error updating record: ".$stmt->error."</div>";
    }
    $stmt->close();
}else{
    if(isset($_GET['id'])){
        $employee_id=$_GET['id'];
        
        $sql="SELECT * FROM information WHERE employee_id=?";
        $stmt=$conn->prepare($sql);
        $stmt->bind_param("s",$employee_id);
        $stmt->execute();
        $result=$stmt->get_result();
        
        if($result->num_rows==1){
            $row=$result->fetch_assoc();
?>

        <div class="employee-form">
            <form action="update_employee.php" method="post">
                <input type="hidden" name="employee_id" value="<?php echo htmlspecialchars($row['employee_id']); ?>">
                
                <div class="input-field">
                    <label for="emp_id_display">Employee ID:</label>
                    <input type="text" id="emp_id_display" value="<?php echo htmlspecialchars($row['employee_id']); ?>" disabled>
                </div>
                
                <div class="input-field">
                    <label for="emp_name">Employee Name:</label>
                    <input type="text" id="emp_name" name="employee_name" value="<?php echo htmlspecialchars($row['employee_name']); ?>" required>
                </div>
                
                <div class="input-field">
                    <label for="start_time">Starting Time:</label>
                    <input type="time" id="start_time" name="starting_time" value="<?php echo htmlspecialchars($row['starting_time']); ?>" required>
                </div>
                
                <div class="input-field">
                    <label for="end_time">Ending Time:</label>
                    <input type="time" id="end_time" name="ending_time" value="<?php echo htmlspecialchars($row['ending_time']); ?>" required>
                </div>
                
                <div class="input-field">
                    <label for="phone">Contact Number:</label>
                    <input type="tel" id="phone" name="contact_number" value="<?php echo htmlspecialchars($row['contact_number']); ?>" required>
                </div>
                
                <button type="submit" class="submit-btn">Update</button>
                <a href="view_employees.php" class="cancel-btn">Cancel</a>
            </form>
        </div>

<?php
        }else{
            echo "<div class='error-message'>Employee not found</div>";
            echo "<div class='navigation-links'>";
            echo "<a href='view_employees.php'>Back to List</a>";
            echo "</div>";
        }
        $stmt->close();
    }else{
        echo "<div class='error-message'>No employee ID provided</div>";
        echo "<div class='navigation-links'>";
        echo "<a href='view_employees.php'>Back to List</a>";
        echo "</div>";
    }
}

$conn->close();
?>
    </div>
</body>
</html>