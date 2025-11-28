<?php
// Get user role for role-specific dashboard
$role = getUserRole();

// In a real app, these would be fetched from the database
$totalStudents = 1250;
$totalTeachers = 85;
$totalClasses = 45;
$totalRevenue = 825000;

// Get recent activities (in a real app, this would be from the database)
$recentActivities = [
    ['type' => 'login', 'user' => 'John Smith', 'time' => '2 minutes ago'],
    ['type' => 'fee_payment', 'user' => 'Sarah Johnson', 'amount' => '$250', 'time' => '1 hour ago'],
    ['type' => 'attendance', 'user' => 'Class 10A', 'status' => '95%', 'time' => '3 hours ago'],
    ['type' => 'exam_result', 'user' => 'Grade 8', 'subject' => 'Mathematics', 'time' => '5 hours ago'],
    ['type' => 'document', 'user' => 'Admin', 'document' => 'Term Calendar', 'time' => '1 day ago']
];

// Get upcoming events (in a real app, this would be from the database)
$upcomingEvents = [
    ['title' => 'Parent-Teacher Meeting', 'date' => date('Y-m-d', strtotime('+3 days')), 'time' => '09:00 AM - 03:00 PM'],
    ['title' => 'Annual Sports Day', 'date' => date('Y-m-d', strtotime('+7 days')), 'time' => '08:00 AM - 04:00 PM'],
    ['title' => 'Science Exhibition', 'date' => date('Y-m-d', strtotime('+10 days')), 'time' => '10:00 AM - 02:00 PM'],
    ['title' => 'Final Exam', 'date' => date('Y-m-d', strtotime('+15 days')), 'time' => '09:00 AM - 12:00 PM']
];
?>

<div class="container mx-auto">
    <div class="flex flex-col md:flex-row items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
        <div class="mt-4 md:mt-0">
            <div class="flex items-center bg-white rounded-lg shadow-sm p-2">
                <span class="text-sm text-gray-500 mr-2">Academic Year:</span>
                <select class="text-sm border-0 focus:ring-0">
                    <option>2023-2024</option>
                    <option>2022-2023</option>
                </select>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="stat-card stat-card-students">
            <div class="flex items-center">
                <div class="rounded-full bg-indigo-100 p-3 mr-4">
                    <i class="fas fa-user-graduate text-indigo-600 text-xl"></i>
                </div>
                <div>
                    <div class="stat-card-title">Total Students</div>
                    <div class="stat-card-value"><?php echo number_format($totalStudents); ?></div>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-gray-500">
                <span class="text-green-500 flex items-center mr-2">
                    <i class="fas fa-arrow-up mr-1"></i> 12%
                </span>
                <span>Since last month</span>
            </div>
        </div>
        
        <div class="stat-card stat-card-teachers">
            <div class="flex items-center">
                <div class="rounded-full bg-green-100 p-3 mr-4">
                    <i class="fas fa-chalkboard-teacher text-green-600 text-xl"></i>
                </div>
                <div>
                    <div class="stat-card-title">Total Teachers</div>
                    <div class="stat-card-value"><?php echo number_format($totalTeachers); ?></div>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-gray-500">
                <span class="text-green-500 flex items-center mr-2">
                    <i class="fas fa-arrow-up mr-1"></i> 5%
                </span>
                <span>Since last month</span>
            </div>
        </div>
        
        <div class="stat-card stat-card-classes">
            <div class="flex items-center">
                <div class="rounded-full bg-yellow-100 p-3 mr-4">
                    <i class="fas fa-chalkboard text-yellow-600 text-xl"></i>
                </div>
                <div>
                    <div class="stat-card-title">Total Classes</div>
                    <div class="stat-card-value"><?php echo number_format($totalClasses); ?></div>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-gray-500">
                <span class="text-yellow-500 flex items-center mr-2">
                    <i class="fas fa-equals mr-1"></i> 0%
                </span>
                <span>Since last month</span>
            </div>
        </div>
        
        <div class="stat-card stat-card-revenue">
            <div class="flex items-center">
                <div class="rounded-full bg-blue-100 p-3 mr-4">
                    <i class="fas fa-dollar-sign text-blue-600 text-xl"></i>
                </div>
                <div>
                    <div class="stat-card-title">Total Revenue</div>
                    <div class="stat-card-value">$<?php echo number_format($totalRevenue); ?></div>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-gray-500">
                <span class="text-green-500 flex items-center mr-2">
                    <i class="fas fa-arrow-up mr-1"></i> 8%
                </span>
                <span>Since last month</span>
            </div>
        </div>
    </div>
    
    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="card">
            <div class="card-header flex justify-between items-center">
                <h2 class="text-lg font-semibold">Attendance Overview</h2>
                <div class="flex space-x-2">
                    <button class="px-3 py-1 text-sm rounded-full bg-indigo-100 text-indigo-700">Daily</button>
                    <button class="px-3 py-1 text-sm rounded-full text-gray-500 hover:bg-gray-100">Weekly</button>
                    <button class="px-3 py-1 text-sm rounded-full text-gray-500 hover:bg-gray-100">Monthly</button>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="attendanceChart"></canvas>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header flex justify-between items-center">
                <h2 class="text-lg font-semibold">Fee Collection</h2>
                <div class="flex space-x-2">
                    <button class="px-3 py-1 text-sm rounded-full bg-indigo-100 text-indigo-700">Monthly</button>
                    <button class="px-3 py-1 text-sm rounded-full text-gray-500 hover:bg-gray-100">Quarterly</button>
                    <button class="px-3 py-1 text-sm rounded-full text-gray-500 hover:bg-gray-100">Yearly</button>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="feeCollectionChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Additional Charts and Data -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="card lg:col-span-2">
            <div class="card-header flex justify-between items-center">
                <h2 class="text-lg font-semibold">Recent Activities</h2>
                <a href="#" class="text-sm text-indigo-600 hover:text-indigo-800">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="overflow-x-auto">
                    <table class="table table-hover w-full">
                        <thead>
                            <tr>
                                <th class="px-4 py-3">Activity</th>
                                <th class="px-4 py-3">User</th>
                                <th class="px-4 py-3">Details</th>
                                <th class="px-4 py-3">Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentActivities as $activity): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <?php if ($activity['type'] === 'login'): ?>
                                        <span class="badge badge-info">Login</span>
                                    <?php elseif ($activity['type'] === 'fee_payment'): ?>
                                        <span class="badge badge-success">Payment</span>
                                    <?php elseif ($activity['type'] === 'attendance'): ?>
                                        <span class="badge badge-primary">Attendance</span>
                                    <?php elseif ($activity['type'] === 'exam_result'): ?>
                                        <span class="badge badge-warning">Exam</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">Document</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3"><?php echo $activity['user']; ?></td>
                                <td class="px-4 py-3">
                                    <?php if (isset($activity['amount'])): ?>
                                        Paid <?php echo $activity['amount']; ?>
                                    <?php elseif (isset($activity['status'])): ?>
                                        Marked <?php echo $activity['status']; ?>
                                    <?php elseif (isset($activity['subject'])): ?>
                                        Added <?php echo $activity['subject']; ?> results
                                    <?php elseif (isset($activity['document'])): ?>
                                        Uploaded <?php echo $activity['document']; ?>
                                    <?php else: ?>
                                        Logged in
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 text-gray-500 text-sm"><?php echo $activity['time']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2 class="text-lg font-semibold">Grade Distribution</h2>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="gradeDistributionChart"></canvas>
                </div>
                <div class="mt-4 grid grid-cols-5 gap-2 text-center text-xs">
                    <div>
                        <div class="w-4 h-4 bg-green-500 rounded-full mx-auto mb-1"></div>
                        <span>A</span>
                    </div>
                    <div>
                        <div class="w-4 h-4 bg-blue-500 rounded-full mx-auto mb-1"></div>
                        <span>B</span>
                    </div>
                    <div>
                        <div class="w-4 h-4 bg-yellow-500 rounded-full mx-auto mb-1"></div>
                        <span>C</span>
                    </div>
                    <div>
                        <div class="w-4 h-4 bg-indigo-500 rounded-full mx-auto mb-1"></div>
                        <span>D</span>
                    </div>
                    <div>
                        <div class="w-4 h-4 bg-red-500 rounded-full mx-auto mb-1"></div>
                        <span>F</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Calendar and Events -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="card">
            <div class="card-header flex justify-between items-center">
                <h2 class="text-lg font-semibold">Upcoming Events</h2>
                <a href="<?php echo SITE_URL; ?>/index.php?page=calendar" class="text-sm text-indigo-600 hover:text-indigo-800">View Calendar</a>
            </div>
            <div class="card-body p-0">
                <ul class="divide-y divide-gray-200">
                    <?php foreach ($upcomingEvents as $event): ?>
                    <li class="p-4 hover:bg-gray-50 transition-colors">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 bg-gradient-to-br from-indigo-500 to-purple-600 text-white rounded-lg p-3 text-center w-14">
                                <div class="text-xs font-medium"><?php echo date('M', strtotime($event['date'])); ?></div>
                                <div class="text-xl font-bold"><?php echo date('d', strtotime($event['date'])); ?></div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-base font-medium text-gray-800"><?php echo $event['title']; ?></h3>
                                <p class="text-sm text-gray-600 mt-1">
                                    <i class="far fa-clock mr-1"></i> <?php echo $event['time']; ?>
                                </p>
                            </div>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        
        <?php if ($role === 'admin' || $role === 'super_admin'): ?>
        <div class="card">
            <div class="card-header">
                <h2 class="text-lg font-semibold">Quick Actions</h2>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-2 gap-4">
                    <a href="<?php echo SITE_URL; ?>/index.php?page=student/admission" class="group bg-gradient-to-br from-indigo-50 to-indigo-100 hover:from-indigo-100 hover:to-indigo-200 p-4 rounded-lg flex flex-col items-center justify-center text-center transition-all transform hover:-translate-y-1">
                        <div class="rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 text-white p-3 mb-3 group-hover:scale-110 transition-transform">
                            <i class="fas fa-user-plus text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-800">New Admission</span>
                    </a>
                    
                    <a href="<?php echo SITE_URL; ?>/index.php?page=attendance" class="group bg-gradient-to-br from-green-50 to-green-100 hover:from-green-100 hover:to-green-200 p-4 rounded-lg flex flex-col items-center justify-center text-center transition-all transform hover:-translate-y-1">
                        <div class="rounded-full bg-gradient-to-r from-green-500 to-emerald-600 text-white p-3 mb-3 group-hover:scale-110 transition-transform">
                            <i class="fas fa-calendar-check text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-800">Mark Attendance</span>
                    </a>
                    
                    <a href="<?php echo SITE_URL; ?>/index.php?page=finance/payments" class="group bg-gradient-to-br from-yellow-50 to-yellow-100 hover:from-yellow-100 hover:to-yellow-200 p-4 rounded-lg flex flex-col items-center justify-center text-center transition-all transform hover:-translate-y-1">
                        <div class="rounded-full bg-gradient-to-r from-yellow-500 to-amber-600 text-white p-3 mb-3 group-hover:scale-110 transition-transform">
                            <i class="fas fa-money-bill-wave text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-800">Collect Fee</span>
                    </a>
                    
                    <a href="<?php echo SITE_URL; ?>/index.php?page=reports" class="group bg-gradient-to-br from-purple-50 to-purple-100 hover:from-purple-100 hover:to-purple-200 p-4 rounded-lg flex flex-col items-center justify-center text-center transition-all transform hover:-translate-y-1">
                        <div class="rounded-full bg-gradient-to-r from-purple-500 to-violet-600 text-white p-3 mb-3 group-hover:scale-110 transition-transform">
                            <i class="fas fa-chart-bar text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-800">Generate Reports</span>
                    </a>
                </div>
            </div>
        </div>
        <?php elseif ($role === 'teacher'): ?>
        <div class="card">
            <div class="card-header flex justify-between items-center">
                <h2 class="text-lg font-semibold">My Classes</h2>
                <a href="#" class="text-sm text-indigo-600 hover:text-indigo-800">View All</a>
            </div>
            <div class="card-body p-0">
                <ul class="divide-y divide-gray-200">
                    <li class="p-4 hover:bg-gray-50">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-base font-medium text-gray-800">Class 10A - Mathematics</h3>
                                <p class="text-sm text-gray-600">30 students</p>
                            </div>
                            <div class="flex space-x-2">
                                <a href="#" class="p-2 text-indigo-600 hover:text-indigo-800 hover:bg-indigo-50 rounded-full" title="Take Attendance">
                                    <i class="fas fa-calendar-check"></i>
                                </a>
                                <a href="#" class="p-2 text-green-600 hover:text-green-800 hover:bg-green-50 rounded-full" title="Add Grades">
                                    <i class="fas fa-graduation-cap"></i>
                                </a>
                                <a href="#" class="p-2 text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-full" title="Class Details">
                                    <i class="fas fa-info-circle"></i>
                                </a>
                            </div>
                        </div>
                    </li>
                    <li class="p-4 hover:bg-gray-50">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-base font-medium text-gray-800">Class 9B - Mathematics</h3>
                                <p class="text-sm text-gray-600">28 students</p>
                            </div>
                            <div class="flex space-x-2">
                                <a href="#" class="p-2 text-indigo-600 hover:text-indigo-800 hover:bg-indigo-50 rounded-full" title="Take Attendance">
                                    <i class="fas fa-calendar-check"></i>
                                </a>
                                <a href="#" class="p-2 text-green-600 hover:text-green-800 hover:bg-green-50 rounded-full" title="Add Grades">
                                    <i class="fas fa-graduation-cap"></i>
                                </a>
                                <a href="#" class="p-2 text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-full" title="Class Details">
                                    <i class="fas fa-info-circle"></i>
                                </a>
                            </div>
                        </div>
                    </li>
                    <li class="p-4 hover:bg-gray-50">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-base font-medium text-gray-800">Class 8C - Mathematics</h3>
                                <p class="text-sm text-gray-600">32 students</p>
                            </div>
                            <div class="flex space-x-2">
                                <a href="#" class="p-2 text-indigo-600 hover:text-indigo-800 hover:bg-indigo-50 rounded-full" title="Take Attendance">
                                    <i class="fas fa-calendar-check"></i>
                                </a>
                                <a href="#" class="p-2 text-green-600 hover:text-green-800 hover:bg-green-50 rounded-full" title="Add Grades">
                                    <i class="fas fa-graduation-cap"></i>
                                </a>
                                <a href="#" class="p-2 text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-full" title="Class Details">
                                    <i class="fas fa-info-circle"></i>
                                </a>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize charts
    initDashboardCharts();
});

function initDashboardCharts() {
    // Attendance Chart
    const attendanceCtx = document.getElementById('attendanceChart');
    if (attendanceCtx) {
        new Chart(attendanceCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Student Attendance',
                    data: [95, 92, 90, 85, 87, 82, 80, 91, 89, 88, 86, 90],
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    tension: 0.3,
                    fill: true,
                    pointBackgroundColor: '#4f46e5',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: false,
                        min: 70,
                        max: 100,
                        ticks: {
                            callback: function(value) {
                                return value + '%';
                            }
                        }
                    }
                }
            }
        });
    }
    
    // Fee Collection Chart
    const feeCtx = document.getElementById('feeCollectionChart');
    if (feeCtx) {
        new Chart(feeCtx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Fee Collection',
                    data: [12000, 19000, 15000, 14000, 22000, 30000, 15000, 21000, 18000, 19000, 23000, 25000],
                    backgroundColor: 'rgba(79, 70, 229, 0.8)',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    }
    
    // Grade Distribution Chart
    const gradeCtx = document.getElementById('gradeDistributionChart');
    if (gradeCtx) {
        new Chart(gradeCtx, {
            type: 'doughnut',
            data: {
                labels: ['A', 'B', 'C', 'D', 'F'],
                datasets: [{
                    data: [30, 40, 15, 10, 5],
                    backgroundColor: [
                        '#10B981', // green
                        '#3B82F6', // blue
                        '#F59E0B', // yellow
                        '#6366F1', // indigo
                        '#EF4444'  // red
                    ],
                    borderWidth: 0,
                    hoverOffset: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }
}
</script> 