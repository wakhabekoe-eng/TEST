<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="main-content">
        <h2>Add New Employee</h2>
        
        <div class="employee-form">
            <form action="db.php" method="post">
                <div class="input-field">
                    <label for="emp_id">Employee ID:</label>
                    <input type="text" id="emp_id" name="employee_id" placeholder="Employee ID" required>
                </div>
                
                <div class="input-field">
                    <label for="emp_name">Employee Name:</label>
                    <input type="text" id="emp_name" name="employee_name" placeholder="Full Name" required>
                </div>
                
                <div class="input-field">
                    <label for="start_time">Starting Time:</label>
                    <input type="time" id="start_time" name="starting_time" required>
                </div>
                
                <div class="input-field">
                    <label for="end_time">Ending Time:</label>
                    <input type="time" id="end_time" name="ending_time" required>
                </div>
                
                <div class="input-field">
                    <label for="phone">Contact Number:</label>
                    <input type="tel" id="phone" name="contact_number" placeholder="Phone Number" required>
                </div>
                
                <button type="submit" class="submit-btn">Submit</button>
                <a href="index.php" class="cancel-btn">Cancel</a>
            </form>
        </div>
        
        <div class="navigation-links">
            <a href="view_employees.php">View All Employees</a>
        </div>
    </div>
</body>
</html>