<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="container px-6 mx-auto grid">
    <div class="flex justify-between items-center my-6">
        <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Exam Management
        </h2>
        <button id="addNewBtn" class="flex items-center justify-between px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
            <svg class="w-4 h-4 mr-2 -ml-1" fill="currentColor" aria-hidden="true" viewBox="0 0 20 20">
                <path d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" fill-rule="evenodd"></path>
            </svg>
            <span>Add New Exam</span>
        </button>
    </div>

    <!-- Tabs -->
    <div class="mb-8">
        <nav class="flex space-x-4" aria-label="Tabs">
            <button id="examsTab" class="px-3 py-2 text-sm font-medium rounded-md" aria-current="page">
                Exams List
            </button>
            <button id="gradesTab" class="px-3 py-2 text-sm font-medium rounded-md">
                Grade Management
            </button>
            <button id="reportsTab" class="px-3 py-2 text-sm font-medium rounded-md">
                Report Cards
            </button>
        </nav>
    </div>

    <!-- Search and Filter Section -->
    <div id="examsContent">
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div class="flex-1 w-full md:w-auto">
                <div class="relative w-full max-w-xl">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <input type="text" id="searchInput" class="w-full pl-10 pr-4 py-2 text-sm text-gray-700 placeholder-gray-500 bg-white border border-gray-300 rounded-lg focus:outline-none focus:shadow-outline-purple focus:border-purple-300" placeholder="Search exams...">
                </div>
            </div>
            <div class="flex gap-4">
                <select id="classFilter" class="w-48 px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg focus:outline-none focus:shadow-outline-purple focus:border-purple-300">
                    <option value="">All Classes</option>
                    <?php
                    $query = "SELECT * FROM classes ORDER BY name";
                    $result = $conn->query($query);
                    while($row = $result->fetch_assoc()) {
                        echo "<option value='".$row['id']."'>".$row['name']." ".$row['section']."</option>";
                    }
                    ?>
                </select>
                <select id="examTypeFilter" class="w-48 px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg focus:outline-none focus:shadow-outline-purple focus:border-purple-300">
                    <option value="">All Types</option>
                    <option value="midterm">Midterm</option>
                    <option value="final">Final</option>
                    <option value="quiz">Quiz</option>
                </select>
                <button id="exportBtn" class="flex items-center px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 focus:outline-none focus:shadow-outline-green">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Export
                </button>
            </div>
        </div>

        <!-- Exams List -->
        <div class="w-full overflow-hidden rounded-lg shadow-xs">
            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-no-wrap">
                    <thead>
                        <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                            <th class="px-4 py-3">Title</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Class</th>
                            <th class="px-4 py-3">Subject</th>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Total Marks</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800" id="examTableBody">
                        <?php
                        // Check if exams table exists
                        $check_table = $conn->query("SHOW TABLES LIKE 'exams'");
                        
                        if ($check_table->num_rows == 0) {
                            // Create the exams table with the correct structure
                            $create_table_query = "CREATE TABLE exams (
                                id INT PRIMARY KEY AUTO_INCREMENT,
                                title VARCHAR(255) NOT NULL,
                                type VARCHAR(50) NOT NULL,
                                exam_date DATE NOT NULL,
                                class_id INT NOT NULL,
                                subject_id INT NOT NULL,
                                total_marks INT NOT NULL,
                                pass_marks INT NOT NULL,
                                grading_system VARCHAR(50) NOT NULL,
                                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                            )";
                            
                            // Execute the create table query
                            if (!$conn->query($create_table_query)) {
                                echo "<tr><td colspan='7' class='px-4 py-3 text-center text-red-500'>Error creating exams table: " . $conn->error . "</td></tr>";
                            } else {
                                echo "<tr><td colspan='7' class='px-4 py-3 text-center text-green-500'>Exams table created successfully.</td></tr>";
                            }
                        } else {
                            // Check the structure of the existing table
                            $check_columns = $conn->query("DESCRIBE exams");
                            $existing_columns = [];
                            
                            while ($column = $check_columns->fetch_assoc()) {
                                $existing_columns[] = $column['Field'];
                            }
                            
                            // Check if required columns exist, if not, recreate the table
                            $required_columns = ['id', 'title', 'type', 'exam_date', 'class_id', 'subject_id', 'total_marks', 'pass_marks', 'grading_system'];
                            $missing_columns = array_diff($required_columns, $existing_columns);
                            
                            if (!empty($missing_columns)) {
                                // Drop and recreate the table
                                echo "<tr><td colspan='7' class='px-4 py-3 text-center text-yellow-500'>Exams table is missing columns: " . implode(', ', $missing_columns) . ". Recreating table...</td></tr>";
                                
                                // First check for foreign key constraints
                                $check_fk_query = "SELECT TABLE_NAME, COLUMN_NAME, CONSTRAINT_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
                                                  FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
                                                  WHERE REFERENCED_TABLE_NAME = 'exams'
                                                  AND CONSTRAINT_SCHEMA = DATABASE()";
                                $fk_result = $conn->query($check_fk_query);
                                
                                if ($fk_result && $fk_result->num_rows > 0) {
                                    echo "<tr><td colspan='7' class='px-4 py-3 text-center text-red-500'>Cannot recreate exams table because it is referenced by foreign keys. Please contact your administrator.</td></tr>";
                                    
                                    echo "<tr><td colspan='7' class='px-4 py-3 text-center'>Attempting to add missing columns instead...</td></tr>";
                                    
                                    // Try to add missing columns one by one
                                    $success = true;
                                    foreach ($missing_columns as $column) {
                                        $column_def = "";
                                        switch ($column) {
                                            case 'title':
                                                $column_def = "ADD COLUMN title VARCHAR(255) NOT NULL";
                                                break;
                                            case 'type':
                                                $column_def = "ADD COLUMN type VARCHAR(50) NOT NULL";
                                                break;
                                            case 'exam_date':
                                                $column_def = "ADD COLUMN exam_date DATE NOT NULL";
                                                break;
                                            case 'class_id':
                                                $column_def = "ADD COLUMN class_id INT NOT NULL";
                                                break;
                                            case 'subject_id':
                                                $column_def = "ADD COLUMN subject_id INT NOT NULL";
                                                break;
                                            case 'total_marks':
                                                $column_def = "ADD COLUMN total_marks INT NOT NULL";
                                                break;
                                            case 'pass_marks':
                                                $column_def = "ADD COLUMN pass_marks INT NOT NULL";
                                                break;
                                            case 'grading_system':
                                                $column_def = "ADD COLUMN grading_system VARCHAR(50) NOT NULL";
                                                break;
                                        }
                                        
                                        if (!empty($column_def)) {
                                            $alter_query = "ALTER TABLE exams $column_def";
                                            if (!$conn->query($alter_query)) {
                                                echo "<tr><td colspan='7' class='px-4 py-3 text-center text-red-500'>Failed to add column $column: " . $conn->error . "</td></tr>";
                                                $success = false;
                                            }
                                        }
                                    }
                                    
                                    if ($success) {
                                        echo "<tr><td colspan='7' class='px-4 py-3 text-center text-green-500'>Successfully added missing columns to exams table.</td></tr>";
                                    }
                                } else {
                                    // No foreign key constraints, safe to drop and recreate
                                    $drop_table = $conn->query("DROP TABLE exams");
                                    
                                    $create_table_query = "CREATE TABLE exams (
                                        id INT PRIMARY KEY AUTO_INCREMENT,
                                        title VARCHAR(255) NOT NULL,
                                        type VARCHAR(50) NOT NULL,
                                        exam_date DATE NOT NULL,
                                        class_id INT NOT NULL,
                                        subject_id INT NOT NULL,
                                        total_marks INT NOT NULL,
                                        pass_marks INT NOT NULL,
                                        grading_system VARCHAR(50) NOT NULL,
                                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                                    )";
                                    
                                    if (!$conn->query($create_table_query)) {
                                        echo "<tr><td colspan='7' class='px-4 py-3 text-center text-red-500'>Error recreating exams table: " . $conn->error . "</td></tr>";
                                    } else {
                                        echo "<tr><td colspan='7' class='px-4 py-3 text-center text-green-500'>Exams table recreated successfully.</td></tr>";
                                    }
                                }
                            } else {
                                echo "<tr><td colspan='7' class='px-4 py-3 text-center text-green-500'>Exams table structure is correct.</td></tr>";
                            }
                        }

                        // Check if the subjects table exists
                        $check_subjects = $conn->query("SHOW TABLES LIKE 'subjects'");
                        if ($check_subjects->num_rows == 0) {
                            // Create subjects table if it doesn't exist
                            $create_subjects_table = "CREATE TABLE subjects (
                                id INT PRIMARY KEY AUTO_INCREMENT,
                                name VARCHAR(255) NOT NULL,
                                code VARCHAR(50) NOT NULL,
                                description TEXT,
                                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                            )";
                            
                            if (!$conn->query($create_subjects_table)) {
                                echo "<tr><td colspan='7' class='px-4 py-3 text-center text-red-500'>Error creating subjects table: " . $conn->error . "</td></tr>";
                            } else {
                                echo "<tr><td colspan='7' class='px-4 py-3 text-center text-green-500'>Subjects table created successfully.</td></tr>";
                            }
                        }

                        // Now fetch the exam data - using a try/catch to handle any SQL errors
                        try {
                            $query = "SELECT e.*, c.name as class_name, c.section, s.name as subject_name 
                                    FROM exams e 
                                    LEFT JOIN classes c ON e.class_id = c.id 
                                    LEFT JOIN subjects s ON e.subject_id = s.id 
                                    ORDER BY e.exam_date DESC";
                            $result = $conn->query($query);
                            
                            if ($result) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr class='text-gray-700 dark:text-gray-400 hover:bg-gray-50'>";
                                    echo "<td class='px-4 py-3'>".$row['title']."</td>";
                                    echo "<td class='px-4 py-3'><span class='px-2 py-1 font-semibold leading-tight text-green-700 bg-green-100 rounded-full'>".$row['type']."</span></td>";
                                    echo "<td class='px-4 py-3'>".$row['class_name']." ".$row['section']."</td>";
                                    echo "<td class='px-4 py-3'>".$row['subject_name']."</td>";
                                    echo "<td class='px-4 py-3'>".date('d M Y', strtotime($row['exam_date']))."</td>";
                                    echo "<td class='px-4 py-3'>".$row['total_marks']."</td>";
                                    echo "<td class='px-4 py-3'>
                                            <div class='flex items-center space-x-4'>
                                                <button class='text-purple-600 hover:text-purple-900' onclick='editExam(".$row['id'].")'>
                                                    <svg class='w-5 h-5' fill='none' stroke='currentColor' viewBox='0 0 24 24'>
                                                        <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z'></path>
                                                    </svg>
                                                </button>
                                                <button class='text-blue-600 hover:text-blue-900' onclick='manageGrades(".$row['id'].")'>
                                                    <svg class='w-5 h-5' fill='none' stroke='currentColor' viewBox='0 0 24 24'>
                                                        <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'></path>
                                                    </svg>
                                                </button>
                                                <button class='text-red-600 hover:text-red-900' onclick='deleteExam(".$row['id'].")'>
                                                    <svg class='w-5 h-5' fill='none' stroke='currentColor' viewBox='0 0 24 24'>
                                                        <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16'></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </td>";
                                    echo "</tr>";
                                }
                            }
                        } catch (Exception $e) {
                            echo "<tr><td colspan='7' class='px-4 py-3 text-center text-red-500'>Error: " . $e->getMessage() . "</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Grades Content -->
    <div id="gradesContent" class="hidden">
        <!-- Grade management content will be added here -->
    </div>

    <!-- Reports Content -->
    <div id="reportsContent" class="hidden">
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Report Cards</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Generate and download report cards for students</p>
            </div>
            <div class="border-t border-gray-200 px-4 py-5 sm:p-6">
                <form id="reportCardForm" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="reportClass" class="block text-sm font-medium text-gray-700">Class</label>
                            <select id="reportClass" name="class_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200">
                                <option value="">Select Class</option>
                                <?php
                                $result = $conn->query("SELECT * FROM classes ORDER BY name");
                                while($row = $result->fetch_assoc()) {
                                    echo "<option value='".$row['id']."'>".$row['name']." ".$row['section']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div>
                            <label for="reportExam" class="block text-sm font-medium text-gray-700">Exam</label>
                            <select id="reportExam" name="exam_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200">
                                <option value="">Select Exam</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button type="submit" id="generateReportBtn" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Generate Report Cards
                            </button>
                        </div>
                    </div>
                </form>
                
                <div id="reportCardResult" class="mt-6 hidden">
                    <div class="bg-green-50 p-4 rounded-md">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-green-800">Report cards generated successfully!</h3>
                                <div class="mt-2 text-sm text-green-700">
                                    <p>The report cards have been generated and are ready for download.</p>
                                </div>
                                <div class="mt-4">
                                    <div class="-mx-2 -my-1.5 flex">
                                        <a id="downloadReportLink" href="#" class="bg-green-50 px-2 py-1.5 rounded-md text-sm font-medium text-green-800 hover:bg-green-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-green-50 focus:ring-green-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                            </svg>
                                            Download PDF
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Exam Form Modal -->
    <div id="examModal" class="fixed inset-0 z-30 hidden overflow-y-auto">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form id="examForm" class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Add New Exam</h3>
                    <div class="space-y-4">
                        <input type="hidden" name="exam_id" id="exam_id">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Exam Title</label>
                            <input type="text" name="title" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Exam Type</label>
                                <select name="type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200">
                                    <option value="">Select Type</option>
                                    <option value="midterm">Midterm</option>
                                    <option value="final">Final</option>
                                    <option value="quiz">Quiz</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Date</label>
                                <input type="date" name="exam_date" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Class</label>
                                <select name="class_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200">
                                    <option value="">Select Class</option>
                                    <?php
                                    $result = $conn->query("SELECT * FROM classes ORDER BY name");
                                    while($row = $result->fetch_assoc()) {
                                        echo "<option value='".$row['id']."'>".$row['name']." ".$row['section']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Subject</label>
                                <select name="subject_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200">
                                    <option value="">Select Subject</option>
                                    <?php
                                    $result = $conn->query("SELECT * FROM subjects ORDER BY name");
                                    while($row = $result->fetch_assoc()) {
                                        echo "<option value='".$row['id']."'>".$row['name']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Total Marks</label>
                                <input type="number" name="total_marks" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Pass Marks</label>
                                <input type="number" name="pass_marks" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Grading System</label>
                            <select name="grading_system" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200">
                                <option value="">Select Grading System</option>
                                <option value="letter">Letter Grade (A, B, C, D, F)</option>
                                <option value="percentage">Percentage</option>
                                <option value="gpa">GPA (0-4)</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-5 sm:mt-6 flex justify-end space-x-2">
                        <button type="button" class="closeModal inline-flex justify-center px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-transparent rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                            Cancel
                        </button>
                        <button type="submit" class="inline-flex justify-center px-4 py-2 text-sm font-medium text-white bg-purple-600 border border-transparent rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('examModal');
    const addNewBtn = document.getElementById('addNewBtn');
    const closeModalBtns = document.querySelectorAll('.closeModal');
    const searchInput = document.getElementById('searchInput');
    const classFilter = document.getElementById('classFilter');
    const examTypeFilter = document.getElementById('examTypeFilter');
    const examForm = document.getElementById('examForm');
    const examsTab = document.getElementById('examsTab');
    const gradesTab = document.getElementById('gradesTab');
    const reportsTab = document.getElementById('reportsTab');
    const examsContent = document.getElementById('examsContent');
    const gradesContent = document.getElementById('gradesContent');
    const reportsContent = document.getElementById('reportsContent');

    // Tab functionality
    function updateTabs() {
        const activeTab = document.querySelector('[aria-current="page"]');
        [examsTab, gradesTab, reportsTab].forEach(tab => {
            tab.classList.toggle('text-purple-600', tab === activeTab);
            tab.classList.toggle('bg-purple-50', tab === activeTab);
        });
    }

    function switchTab(tab) {
        [examsTab, gradesTab, reportsTab].forEach(t => t.removeAttribute('aria-current'));
        tab.setAttribute('aria-current', 'page');
        
        examsContent.classList.add('hidden');
        gradesContent.classList.add('hidden');
        reportsContent.classList.add('hidden');
        
        if (tab === examsTab) examsContent.classList.remove('hidden');
        if (tab === gradesTab) gradesContent.classList.remove('hidden');
        if (tab === reportsTab) reportsContent.classList.remove('hidden');
        
        updateTabs();
    }

    examsTab.addEventListener('click', () => switchTab(examsTab));
    gradesTab.addEventListener('click', () => switchTab(gradesTab));
    reportsTab.addEventListener('click', () => switchTab(reportsTab));

    updateTabs();

    // Show modal
    addNewBtn.addEventListener('click', () => {
        modal.classList.remove('hidden');
        examForm.reset();
        document.getElementById('exam_id').value = '';
    });

    // Hide modal
    closeModalBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            modal.classList.add('hidden');
        });
    });

    // Close modal when clicking outside
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    });

    // Form submission
    examForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        // Disable submit button to prevent double submission
        const submitBtn = examForm.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = `
            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Saving...
        `;
        
        try {
            // Get form data
            const formData = new FormData(examForm);
            const examId = document.getElementById('exam_id').value;
            formData.append('action', examId ? 'edit' : 'add');
            
            // Log form data for debugging
            console.log('Submitting form data:');
            for (let [key, value] of formData.entries()) {
                console.log(`${key}: ${value}`);
            }
            
            // Send request
            const response = await fetch('exam_actions.php', {
                method: 'POST',
                body: formData
            });
            
            // Log raw response for debugging
            const responseText = await response.text();
            console.log('Raw server response:', responseText);
            
            let result;
            try {
                result = JSON.parse(responseText);
            } catch (e) {
                console.error('Failed to parse server response:', e);
                console.error('Raw response:', responseText);
                throw new Error('Server returned invalid response. Check server logs for details.');
            }
            
            if (!result) {
                throw new Error('Empty response from server');
            }
            
            if (result.success) {
                // Show success message
                const successAlert = document.createElement('div');
                successAlert.className = 'bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4';
                successAlert.innerHTML = `
                    <strong class="font-bold">Success!</strong>
                    <span class="block sm:inline">${result.message}</span>
                `;
                examForm.insertBefore(successAlert, examForm.firstChild);
                
                // Close modal and reload after delay
                setTimeout(() => {
                    modal.classList.add('hidden');
                    location.reload();
                }, 1500);
            } else {
                throw new Error(result.message || 'Unknown error occurred');
            }
        } catch (error) {
            console.error('Error details:', error);
            const errorMessage = document.createElement('div');
            errorMessage.className = 'bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4';
            errorMessage.innerHTML = `
                <strong class="font-bold">Error!</strong>
                <span class="block sm:inline">${error.message}</span>
                <button class="text-sm text-red-500 hover:text-red-700 mt-2" onclick="toggleDebug(this)">Show Debug Info</button>
                <pre class="text-xs mt-2 hidden">${JSON.stringify(error, null, 2)}</pre>
            `;
            examForm.insertBefore(errorMessage, examForm.firstChild);
        } finally {
            // Re-enable submit button
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Save Exam';
        }
    });

    // Function to toggle debug information
    window.toggleDebug = function(button) {
        const pre = button.nextElementSibling;
        const isHidden = pre.classList.contains('hidden');
        pre.classList.toggle('hidden');
        button.textContent = isHidden ? 'Hide Debug Info' : 'Show Debug Info';
    };

    // Search and filter functionality
    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedClass = classFilter.value;
        const selectedType = examTypeFilter.value;
        const rows = document.querySelectorAll('#examTableBody tr');

        rows.forEach(row => {
            const title = row.cells[0].textContent.toLowerCase();
            const type = row.cells[1].textContent.toLowerCase();
            const className = row.cells[2].textContent.toLowerCase();
            
            const matchesSearch = title.includes(searchTerm);
            const matchesClass = !selectedClass || row.cells[2].textContent.includes(classFilter.options[classFilter.selectedIndex].text);
            const matchesType = !selectedType || type.includes(selectedType);

            row.style.display = matchesSearch && matchesClass && matchesType ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', filterTable);
    classFilter.addEventListener('change', filterTable);
    examTypeFilter.addEventListener('change', filterTable);
});

async function editExam(id) {
    try {
        const response = await fetch(`exam_actions.php?action=get&id=${id}`);
        const data = await response.json();
        
        if (data.success) {
            const modal = document.getElementById('examModal');
            const form = document.getElementById('examForm');
            
            document.getElementById('exam_id').value = data.exam.id;
            form.querySelector('[name="title"]').value = data.exam.title;
            form.querySelector('[name="type"]').value = data.exam.type;
            form.querySelector('[name="exam_date"]').value = data.exam.exam_date;
            form.querySelector('[name="class_id"]').value = data.exam.class_id;
            form.querySelector('[name="subject_id"]').value = data.exam.subject_id;
            form.querySelector('[name="total_marks"]').value = data.exam.total_marks;
            form.querySelector('[name="pass_marks"]').value = data.exam.pass_marks;
            form.querySelector('[name="grading_system"]').value = data.exam.grading_system;
            
            modal.classList.remove('hidden');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error loading exam data');
    }
}

function deleteExam(id) {
    if (confirm('Are you sure you want to delete this exam?')) {
        fetch(`exam_actions.php?action=delete&id=${id}`)
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    location.reload();
                } else {
                    alert(result.message || 'Error deleting exam');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error deleting exam');
            });
    }
}

function manageGrades(examId) {
    // Redirect to grade management page for this exam
    window.location.href = `manage_grades.php?exam_id=${examId}`;
}

// Export functionality
document.getElementById('exportBtn').addEventListener('click', function() {
    const table = document.querySelector('table');
    const rows = Array.from(table.querySelectorAll('tr:not([style*="display: none"])'));
    
    let csvContent = "data:text/csv;charset=utf-8,";
    
    // Add headers
    const headers = Array.from(rows[0].querySelectorAll('th'));
    csvContent += headers.map(header => header.textContent).join(',') + '\n';
    
    // Add visible rows
    rows.slice(1).forEach(row => {
        const cells = Array.from(row.querySelectorAll('td'));
        csvContent += cells.map(cell => `"${cell.textContent}"`).join(',') + '\n';
    });
    
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement('a');
    link.setAttribute('href', encodedUri);
    link.setAttribute('download', 'exam_data.csv');
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
});

// Report Card Generation
document.getElementById('reportClass').addEventListener('change', function() {
    const classId = this.value;
    if (!classId) {
        document.getElementById('reportExam').innerHTML = '<option value="">Select Exam</option>';
        return;
    }
    
    // Fetch exams for the selected class
    fetch(`exam_actions.php?action=get_exams_by_class&class_id=${classId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const examSelect = document.getElementById('reportExam');
                examSelect.innerHTML = '<option value="">Select Exam</option>';
                
                data.exams.forEach(exam => {
                    const option = document.createElement('option');
                    option.value = exam.id;
                    option.textContent = `${exam.title} (${exam.subject_name}) - ${exam.exam_date}`;
                    examSelect.appendChild(option);
                });
            } else {
                alert(data.message || 'Error loading exams');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading exams');
        });
});

// Handle report card form submission
document.getElementById('reportCardForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const examId = document.getElementById('reportExam').value;
    if (!examId) {
        alert('Please select an exam');
        return;
    }
    
    // Disable submit button and show loading state
    const submitBtn = document.getElementById('generateReportBtn');
    const originalBtnContent = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = `
        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        Generating...
    `;
    
    try {
        // Send request to generate report cards
        const formData = new FormData();
        formData.append('action', 'generate_report_cards');
        formData.append('exam_id', examId);
        
        const response = await fetch('exam_actions.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Show success message and download link
            const resultDiv = document.getElementById('reportCardResult');
            resultDiv.classList.remove('hidden');
            
            // Set download link
            document.getElementById('downloadReportLink').href = result.file_url;
            
            // Scroll to result
            resultDiv.scrollIntoView({ behavior: 'smooth' });
        } else {
            alert(result.message || 'Error generating report cards');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error generating report cards');
    } finally {
        // Restore button state
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnContent;
    }
});
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?> 