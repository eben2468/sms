<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
require_once __DIR__ . '/includes/db.php';

echo "<h1>Database Test</h1>";

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "<p>Database connection successful!</p>";
}

// Check if classes table exists
$result = $conn->query("SHOW TABLES LIKE 'classes'");
if ($result->num_rows > 0) {
    echo "<p>Classes table exists.</p>";
    
    // Check table structure
    $result = $conn->query("DESCRIBE classes");
    echo "<h2>Classes Table Structure:</h2>";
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
    $result = $conn->query("SELECT * FROM classes LIMIT 10");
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
        echo "<p>No data in classes table.</p>";
    }
} else {
    echo "<p>Classes table does not exist.</p>";
    
    // Create classes table
    echo "<h2>Creating Classes Table:</h2>";
    $sql = "CREATE TABLE IF NOT EXISTS classes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        section VARCHAR(10) NOT NULL,
        teacher_id INT NOT NULL,
        academic_session VARCHAR(20) NOT NULL,
        stream VARCHAR(50) DEFAULT 'General',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_class (name, section, academic_session),
        FOREIGN KEY (teacher_id) REFERENCES teachers(id)
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p>Classes table created successfully!</p>";
    } else {
        echo "<p>Error creating classes table: " . $conn->error . "</p>";
    }
}

// Check if teachers table exists
$result = $conn->query("SHOW TABLES LIKE 'teachers'");
if ($result->num_rows > 0) {
    echo "<p>Teachers table exists.</p>";
    
    // Check table structure
    $result = $conn->query("DESCRIBE teachers");
    echo "<h2>Teachers Table Structure:</h2>";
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
    $result = $conn->query("SELECT t.*, u.name FROM teachers t JOIN users u ON t.user_id = u.id LIMIT 10");
    echo "<h2>Sample Teachers:</h2>";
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
        echo "<p>No data in teachers table.</p>";
    }
} else {
    echo "<p>Teachers table does not exist.</p>";
}

// Close connection
$conn->close();
?> 