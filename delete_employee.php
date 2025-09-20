<!DOCTYPE html>
<html>
<head>
    <title>Delete Employee</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="main-content">
        <h2>Delete Employee</h2>
        
        <?php
if(isset($_GET['id'])){
    $employee_id=$_GET['id'];
    
    $servername="localhost";
    $username="root";
    $password="";
    $dbname="employee_entry";
    
    $conn=new mysqli($servername,$username,$password,$dbname);
    
    if($conn->connect_error){
        die("connection failed: ".$conn->connect_error);
    }
    
    $sql="DELETE FROM information WHERE employee_id=?";
    $stmt=$conn->prepare($sql);
    $stmt->bind_param("s",$employee_id);
    
    if($stmt->execute()){
        if($stmt->affected_rows>0){
            echo "<div class='success-message'>Employee record deleted successfully!</div>";
        }else{
            echo "<div class='error-message'>No employee found with that ID</div>";
        }
    }else{
        echo "<div class='error-message'>Error deleting record: ".$stmt->error."</div>";
    }
    
    $stmt->close();
    $conn->close();
    
}else{
    echo "<div class='error-message'>No employee ID provided</div>";
}
?>
        
        <div class="navigation-links">
            <a href="view_employees.php">Back to List</a>
            <a href="index.php">Home</a>
        </div>
    </div>
</body>
</html>

