<!DOCTYPE html>
<html>
<head>
    <title>Employee Added</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="main-content">
        <h2>Employee Registration</h2>
        
        <?php
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $employee_name=$_POST["employee_name"];
    $employee_id=$_POST["employee_id"];
    $starting_time=$_POST["starting_time"];
    $ending_time=$_POST["ending_time"];
    $contact_number=$_POST["contact_number"];
    
    $servername="localhost";
    $username="root";
    $password="";
    $dbname="employee_entry";
    
    $conn=new mysqli($servername,$username,$password,$dbname);
    
    if($conn->connect_error){
        die("connection failed: ".$conn->connect_error);
    }
    
    // Check if employee ID already exists
    $check_stmt=$conn->prepare("SELECT employee_id FROM information WHERE employee_id=?");
    $check_stmt->bind_param("s",$employee_id);
    $check_stmt->execute();
    $check_result=$check_stmt->get_result();
    
    if($check_result->num_rows > 0){
        echo "<div class='error-message'>";
        echo "Error: Employee ID already exists!";
        echo "</div>";
        $check_stmt->close();
    } else {
        $check_stmt->close();
        
        $stmt=$conn->prepare("INSERT INTO information (employee_id,employee_name,starting_time,ending_time,contact_number) VALUES (?,?,?,?,?)");
        $stmt->bind_param("sssss",$employee_id,$employee_name,$starting_time,$ending_time,$contact_number);
        
        if($stmt->execute()){
            echo "<div class='success-message'>";
            echo "Employee record created successfully!<br>";
            echo "Employee: ".htmlspecialchars($employee_name)."<br>";
            echo "ID: ".htmlspecialchars($employee_id);
            echo "</div>";
        }else{
            echo "<div class='error-message'>";
            echo "Error: ".$stmt->error;
            echo "</div>";
        }
        $stmt->close();
    }
    
    $conn->close();
}else{
    echo "<div class='error-message'>Invalid request</div>";
}
?>
        
        <div class="navigation-links">
            <a href="login.php">Add Another</a>
            <a href="view_employees.php">View Employees</a>
            <a href="index.php">Home</a>
        </div>
    </div>
</body>
</html>
