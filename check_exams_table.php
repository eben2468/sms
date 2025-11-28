<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
require_once __DIR__ . '/includes/db.php';

echo "<h1>Exams Table Check</h1>";

// Check if exams table exists
$result = $conn->query("SHOW TABLES LIKE 'exams'");
if ($result->num_rows > 0) {
    echo "<p>Exams table exists.</p>";
    
    // Check table structure
    $result = $conn->query("DESCRIBE exams");
    echo "<h2>Exams Table Structure:</h2>";
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Check data
    $result = $conn->query("SELECT * FROM exams LIMIT 10");
    echo "<h2>Sample Data:</h2>";
    if ($result->num_rows > 0) {
        echo "<table border='1'>";
        // Get field names
        $fields = $result->fetch_fields();
        echo "<tr>";
        foreach ($fields as $field) {
            echo "<th>" . $field->name . "</th>";
        }
        echo "</tr>";
        
        // Reset result pointer
        $result->data_seek(0);
        
        // Get data
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            foreach ($row as $value) {
                echo "<td>" . $value . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No data in exams table.</p>";
    }
} else {
    echo "<p>Exams table does not exist. Creating it now...</p>";
    
    // Create exams table
    $sql = "CREATE TABLE IF NOT EXISTS exams (
        id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(255) NOT NULL,
        type VARCHAR(50) NOT NULL,
        exam_date DATE NOT NULL,
        class_id INT NOT NULL,
        subject_id INT NOT NULL,
        total_marks INT NOT NULL,
        pass_marks INT NOT NULL,
        grading_system VARCHAR(50) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (class_id) REFERENCES classes(id),
        FOREIGN KEY (subject_id) REFERENCES subjects(id)
    )";
    
    if ($conn->query($sql)) {
        echo "<p>Exams table created successfully!</p>";
    } else {
        echo "<p>Error creating exams table: " . $conn->error . "</p>";
    }
}

// Close connection
$conn->close();
?> 