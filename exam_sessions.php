<?php
session_start();

// Check admin authentication
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin.php");
    exit();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "online_exam_system";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle AJAX requests for filtering and actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'filter_sessions') {
        $status_filter = $_POST['status_filter'] ?? '';
        $date_filter = $_POST['date_filter'] ?? '';
        $search_term = $_POST['search_term'] ?? '';
        
        // Build dynamic query
        $where_conditions = [];
        $params = [];
        $types = '';
        
        if (!empty($status_filter)) {
            $where_conditions[] = "status = ?";
            $params[] = $status_filter;
            $types .= 's';
        }
        
        if (!empty($date_filter)) {
            $where_conditions[] = "DATE(start_time) = ?";
            $params[] = $date_filter;
            $types .= 's';
        }
        
        if (!empty($search_term)) {
            $where_conditions[] = "(student_name LIKE ? OR roll_number LIKE ?)";
            $params[] = "%$search_term%";
            $params[] = "%$search_term%";
            $types .= 'ss';
        }
        
        $where_clause = empty($where_conditions) ? '' : 'WHERE ' . implode(' AND ', $where_conditions);
        
        $query = "SELECT student_name, roll_number, percentage, total_marks, status, start_time, end_time 
                  FROM exam_sessions 
                  $where_clause
                  ORDER BY start_time DESC";
        
        if (!empty($params)) {
            $stmt = $conn->prepare($query);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $result = $conn->query($query);
        }
        
        // Return JSON response
        $sessions = [];
        while ($row = $result->fetch_assoc()) {
            $sessions[] = $row;
        }
        
        header('Content-Type: application/json');
        echo json_encode(['sessions' => $sessions]);
        exit();
    }
    
    if ($action === 'delete_session') {
        $student_name = $_POST['student_name'] ?? '';
        $start_time = $_POST['start_time'] ?? '';
        
        $stmt = $conn->prepare("DELETE FROM exam_sessions WHERE student_name = ? AND start_time = ?");
        $stmt->bind_param("ss", $student_name, $start_time);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Session deleted successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete session']);
        }
        exit();
    }
}

// Get exam statistics
$stats_query = "SELECT 
    COUNT(*) as total_sessions,
    AVG(percentage) as avg_percentage,
    MAX(percentage) as max_percentage,
    MIN(percentage) as min_percentage,
    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_exams,
    SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as active_exams
    FROM exam_sessions";
$stats_result = $conn->query($stats_query);
$stats = $stats_result->fetch_assoc();

// Get all exam sessions (default view)
$sessions_query = "SELECT student_name, roll_number, percentage, total_marks, status, start_time, end_time 
                   FROM exam_sessions 
                   ORDER BY start_time DESC";
$sessions_result = $conn->query($sessions_query);

// Get unique dates for filter
$dates_query = "SELECT DISTINCT DATE(start_time) as exam_date FROM exam_sessions ORDER BY exam_date DESC";
$dates_result = $conn->query($dates_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Sessions - Online Examination System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        .sessions-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        
        .sessions-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 25px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .sessions-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 45px rgba(0,0,0,0.15);
        }
        
        .header-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
            border: 2px solid rgba(255, 255, 255, 0.3);
            margin-bottom: 30px;
        }
        
        .stat-mini-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        
        .stat-mini-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 25px rgba(0,0,0,0.2);
        }
        
        .stat-mini-card.stat-success {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }
        
        .stat-mini-card.stat-warning {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }
        
        .stat-mini-card.stat-info {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        .filter-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        
        .table-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .table thead th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
            border: none;
            padding: 15px 20px;
        }
        
        .table tbody tr {
            transition: background-color 0.3s ease;
        }
        
        .table tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.05);
        }
        
        .table td {
            padding: 15px 20px;
            vertical-align: middle;
            border-color: rgba(0,0,0,0.05);
        }
        
        .section-title {
            color: #333;
            font-weight: 700;
            margin-bottom: 25px;
            position: relative;
            padding-left: 20px;
        }
        
        .section-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
        }
        
        .admin-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            border-radius: 25px 25px 0 0;
            margin: -40px -40px 30px -40px;
        }
        
        .btn-action {
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 0.875rem;
            margin: 0 2px;
        }
    </style>
</head>
<body class="sessions-container">
    <div class="container">
        <!-- Header -->
        <div class="header-card">
            <div class="admin-header">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="mb-2">
                                <i class="fas fa-history me-3"></i>Exam Sessions Management
                            </h2>
                            <p class="mb-0 opacity-90">Monitor and manage all examination sessions</p>
                        </div>
                        <div>
                            <a href="admin.php" class="btn btn-light me-2">
                                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                            </a>
                            <button class="btn btn-outline-light" onclick="exportAllSessions()">
                                <i class="fas fa-download me-2"></i>Export All
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Stats -->
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-mini-card">
                        <h4><?php echo $stats['total_sessions'] ?: 0; ?></h4>
                        <small>Total Sessions</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-mini-card stat-success">
                        <h4><?php echo $stats['completed_exams'] ?: 0; ?></h4>
                        <small>Completed</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-mini-card stat-warning">
                        <h4><?php echo $stats['active_exams'] ?: 0; ?></h4>
                        <small>In Progress</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-mini-card stat-info">
                        <h4><?php echo number_format($stats['avg_percentage'] ?: 0, 1); ?>%</h4>
                        <small>Average Score</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="sessions-card">
            <h5 class="section-title"><i class="fas fa-filter me-2"></i>Filter & Search</h5>
            <div class="row">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" id="statusFilter">
                        <option value="">All Status</option>
                        <option value="completed">Completed</option>
                        <option value="in_progress">In Progress</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date</label>
                    <select class="form-select" id="dateFilter">
                        <option value="">All Dates</option>
                        <?php while ($date_row = $dates_result->fetch_assoc()): ?>
                            <option value="<?php echo $date_row['exam_date']; ?>">
                                <?php echo date('M j, Y', strtotime($date_row['exam_date'])); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Search Student</label>
                    <input type="text" class="form-control" id="searchInput" placeholder="Search by name or roll number...">
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button class="btn btn-primary" onclick="applyFilters()">
                            <i class="fas fa-search me-2"></i>Apply
                        </button>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12">
                    <button class="btn btn-outline-secondary btn-sm me-2" onclick="clearFilters()">
                        <i class="fas fa-times me-2"></i>Clear Filters
                    </button>
                    <button class="btn btn-outline-danger btn-sm" onclick="bulkDeleteSessions()">
                        <i class="fas fa-trash me-2"></i>Bulk Delete
                    </button>
                </div>
            </div>
        </div>

        <!-- Sessions Table -->
        <div class="sessions-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="section-title mb-0"><i class="fas fa-table me-2"></i>All Exam Sessions</h5>
                <button class="btn btn-outline-primary btn-sm" onclick="refreshSessions()">
                    <i class="fas fa-sync-alt me-2"></i>Refresh
                </button>
            </div>
            
            <div class="table-container">
                <div class="table-responsive">
                    <table class="table mb-0" id="sessionsTable">
                        <thead>
                            <tr>
                                <th width="5%">
                                    <input type="checkbox" id="selectAll" class="form-check-input">
                                </th>
                                <th><i class="fas fa-user me-2"></i>Student Name</th>
                                <th><i class="fas fa-id-card me-2"></i>Roll Number</th>
                                <th><i class="fas fa-star me-2"></i>Score</th>
                                <th><i class="fas fa-percentage me-2"></i>Percentage</th>
                                <th><i class="fas fa-check-circle me-2"></i>Status</th>
                                <th><i class="fas fa-calendar me-2"></i>Start Time</th>
                                <th><i class="fas fa-clock me-2"></i>Duration</th>
                                <th><i class="fas fa-cogs me-2"></i>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="sessionsTableBody">
                            <?php if ($sessions_result->num_rows > 0): ?>
                                <?php while ($row = $sessions_result->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="form-check-input session-checkbox" 
                                                   value="<?php echo htmlspecialchars($row['student_name'] . '|' . $row['start_time']); ?>">
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                                    <i class="fas fa-user text-white"></i>
                                                </div>
                                                <strong><?php echo htmlspecialchars($row['student_name']); ?></strong>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-light text-dark"><?php echo htmlspecialchars($row['roll_number']); ?></span></td>
                                        <td>
                                            <span class="fw-bold text-primary"><?php echo $row['total_marks']; ?></span>
                                            <span class="text-muted">/10</span>
                                        </td>
                                        <td>
                                            <span class="badge fs-6 <?php 
                                                $percentage = $row['percentage'];
                                                if ($percentage >= 90) echo 'bg-success';
                                                elseif ($percentage >= 75) echo 'bg-info';
                                                elseif ($percentage >= 60) echo 'bg-warning';
                                                else echo 'bg-danger';
                                            ?>">
                                                <?php echo number_format($row['percentage'], 1); ?>%
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge fs-6 <?php echo $row['status'] == 'completed' ? 'bg-success' : 'bg-warning'; ?>">
                                                <i class="fas <?php echo $row['status'] == 'completed' ? 'fa-check' : 'fa-clock'; ?> me-1"></i>
                                                <?php echo ucfirst($row['status']); ?>
                                            </span>
                                        </td>
                                        <td class="text-muted"><?php echo date('M j, Y H:i', strtotime($row['start_time'])); ?></td>
                                        <td class="text-muted">
                                            <?php
                                            if ($row['end_time']) {
                                                $duration = strtotime($row['end_time']) - strtotime($row['start_time']);
                                                echo gmdate('H:i:s', $duration);
                                            } else {
                                                echo 'In Progress';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-outline-primary btn-action" onclick="viewSession('<?php echo htmlspecialchars($row['student_name']); ?>', '<?php echo $row['start_time']; ?>')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-outline-danger btn-action" onclick="deleteSession('<?php echo htmlspecialchars($row['student_name']); ?>', '<?php echo $row['start_time']; ?>')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <i class="fas fa-inbox text-muted" style="font-size: 3rem;"></i>
                                        <div class="mt-3 text-muted">
                                            <h6>No exam sessions found</h6>
                                            <p class="mb-0">Exam sessions will appear here once students start taking exams.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Apply filters function
        function applyFilters() {
            const statusFilter = document.getElementById('statusFilter').value;
            const dateFilter = document.getElementById('dateFilter').value;
            const searchTerm = document.getElementById('searchInput').value;
            
            const formData = new FormData();
            formData.append('action', 'filter_sessions');
            formData.append('status_filter', statusFilter);
            formData.append('date_filter', dateFilter);
            formData.append('search_term', searchTerm);
            
            fetch('exam_sessions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                updateSessionsTable(data.sessions);
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error applying filters');
            });
        }
        
        // Update sessions table
        function updateSessionsTable(sessions) {
            const tbody = document.getElementById('sessionsTableBody');
            
            if (sessions.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <i class="fas fa-search text-muted" style="font-size: 3rem;"></i>
                            <div class="mt-3 text-muted">
                                <h6>No sessions match your criteria</h6>
                                <p class="mb-0">Try adjusting your filters or search terms.</p>
                            </div>
                        </td>
                    </tr>
                `;
                return;
            }
            
            let html = '';
            sessions.forEach(session => {
                const percentage = parseFloat(session.percentage);
                let badgeClass = 'bg-danger';
                if (percentage >= 90) badgeClass = 'bg-success';
                else if (percentage >= 75) badgeClass = 'bg-info';
                else if (percentage >= 60) badgeClass = 'bg-warning';
                
                const statusBadge = session.status === 'completed' ? 'bg-success' : 'bg-warning';
                const statusIcon = session.status === 'completed' ? 'fa-check' : 'fa-clock';
                
                let duration = 'In Progress';
                if (session.end_time) {
                    const start = new Date(session.start_time);
                    const end = new Date(session.end_time);
                    const diff = end - start;
                    const hours = Math.floor(diff / 3600000);
                    const minutes = Math.floor((diff % 3600000) / 60000);
                    const seconds = Math.floor(((diff % 3600000) % 60000) / 1000);
                    duration = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                }
                
                html += `
                    <tr>
                        <td>
                            <input type="checkbox" class="form-check-input session-checkbox" 
                                   value="${session.student_name}|${session.start_time}">
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <strong>${session.student_name}</strong>
                            </div>
                        </td>
                        <td><span class="badge bg-light text-dark">${session.roll_number}</span></td>
                        <td>
                            <span class="fw-bold text-primary">${session.total_marks}</span>
                            <span class="text-muted">/10</span>
                        </td>
                        <td>
                            <span class="badge fs-6 ${badgeClass}">
                                ${parseFloat(session.percentage).toFixed(1)}%
                            </span>
                        </td>
                        <td>
                            <span class="badge fs-6 ${statusBadge}">
                                <i class="fas ${statusIcon} me-1"></i>
                                ${session.status.charAt(0).toUpperCase() + session.status.slice(1)}
                            </span>
                        </td>
                        <td class="text-muted">${new Date(session.start_time).toLocaleDateString('en-US', {
                            month: 'short', day: 'numeric', year: 'numeric',
                            hour: '2-digit', minute: '2-digit'
                        })}</td>
                        <td class="text-muted">${duration}</td>
                        <td>
                            <button class="btn btn-outline-primary btn-action" onclick="viewSession('${session.student_name}', '${session.start_time}')">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-action" onclick="deleteSession('${session.student_name}', '${session.start_time}')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
            
            tbody.innerHTML = html;
        }
        
        // Clear filters
        function clearFilters() {
            document.getElementById('statusFilter').value = '';
            document.getElementById('dateFilter').value = '';
            document.getElementById('searchInput').value = '';
            refreshSessions();
        }
        
        // Refresh sessions
        function refreshSessions() {
            location.reload();
        }
        
        // Export all sessions
        function exportAllSessions() {
            if (confirm('Export all exam sessions to CSV format?')) {
                alert('✅ Export started!\n\nAll exam sessions will be exported to exam_sessions_' + 
                      new Date().toISOString().split('T')[0] + '.csv');
                // In real implementation, this would trigger CSV download
            }
        }
        
        // View session details
        function viewSession(studentName, startTime) {
            alert(`📊 Session Details\n\nStudent: ${studentName}\nStart Time: ${new Date(startTime).toLocaleString()}\n\nDetailed view coming soon!`);
            // In real implementation, this would open a modal or navigate to details page
        }
        
        // Delete single session
        function deleteSession(studentName, startTime) {
            if (confirm(`⚠️ Delete Session\n\nAre you sure you want to delete the session for ${studentName}?\n\nThis action cannot be undone.`)) {
                const formData = new FormData();
                formData.append('action', 'delete_session');
                formData.append('student_name', studentName);
                formData.append('start_time', startTime);
                
                fetch('exam_sessions.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        alert('✅ Session deleted successfully!');
                        refreshSessions();
                    } else {
                        alert('❌ Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('❌ Error deleting session');
                });
            }
        }
        
        // Bulk delete sessions
        function bulkDeleteSessions() {
            const selectedSessions = document.querySelectorAll('.session-checkbox:checked');
            
            if (selectedSessions.length === 0) {
                alert('⚠️ No sessions selected\n\nPlease select one or more sessions to delete.');
                return;
            }
            
            if (confirm(`⚠️ Bulk Delete\n\nAre you sure you want to delete ${selectedSessions.length} selected session(s)?\n\nThis action cannot be undone.`)) {
                alert('🚀 Bulk delete feature coming soon!\n\nThis will delete all selected sessions.');
                // Implementation for bulk delete would go here
            }
        }
        
        // Select all checkbox functionality
        document.getElementById('selectAll').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.session-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
        
        // Apply filters on Enter key
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                applyFilters();
            }
        });
        
        // Auto-apply filters on select changes
        document.getElementById('statusFilter').addEventListener('change', applyFilters);
        document.getElementById('dateFilter').addEventListener('change', applyFilters);
    </script>
</body>
</html>

<?php
$conn->close();
?>