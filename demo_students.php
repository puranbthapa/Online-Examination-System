<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo Students - Online Examination System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        .demo-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .demo-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 20px;
        }
        .student-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 4px solid var(--primary-color);
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .student-card:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .section-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            color: white;
            margin-left: 10px;
        }
        .section-a { background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); }
        .section-b { background: linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%); }
        .section-c { background: linear-gradient(135deg, #45b7d1 0%, #96c93d 100%); }
        .section-d { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .section-e { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .copy-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }
        .copy-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        }
        .quick-login-form {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }
        .form-control {
            border: 2px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .form-control::placeholder {
            color: rgba(255,255,255,0.7);
        }
        .form-control:focus {
            border-color: white;
            box-shadow: 0 0 0 0.2rem rgba(255,255,255,0.25);
            background: rgba(255,255,255,0.2);
        }
    </style>
</head>
<body class="demo-container">
    <div class="container">
        <!-- Header -->
        <div class="demo-card">
            <div class="text-center mb-4">
                <i class="fas fa-users" style="font-size: 4rem; color: var(--primary-color);"></i>
                <h2 class="mt-3 mb-2 text-gradient">Demo Students</h2>
                <p class="text-muted">Sample student accounts for testing the examination system</p>
            </div>
            
            <div class="alert alert-info" role="alert">
                <i class="fas fa-info-circle me-2"></i>
                <strong>How to use:</strong> Click on any student card to copy their login details, then use them on the 
                <a href="index.php" class="alert-link">login page</a> to test the exam system.
            </div>
        </div>

        <!-- Quick Login Form -->
        <div class="demo-card">
            <div class="quick-login-form">
                <h4 class="mb-3">
                    <i class="fas fa-rocket me-2"></i>Quick Login Test
                </h4>
                <p class="mb-3">Test the system quickly with any demo student:</p>
                <form action="login.php" method="POST" class="row g-3">
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="student_name" placeholder="Student Name" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="roll_number" placeholder="Roll Number" required>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-light w-100">
                            <i class="fas fa-play me-2"></i>Start Exam
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Students by Section -->
        <?php
        $sections = [
            'A' => [
                ['name' => 'Aarav Sharma', 'roll' => 'CS801'],
                ['name' => 'Diya Patel', 'roll' => 'CS802'],
                ['name' => 'Arjun Singh', 'roll' => 'CS803'],
                ['name' => 'Anaya Gupta', 'roll' => 'CS804']
            ],
            'B' => [
                ['name' => 'Vivaan Kumar', 'roll' => 'CS805'],
                ['name' => 'Isha Agarwal', 'roll' => 'CS806'],
                ['name' => 'Reyansh Jain', 'roll' => 'CS807'],
                ['name' => 'Myra Verma', 'roll' => 'CS808']
            ],
            'C' => [
                ['name' => 'Kabir Mehta', 'roll' => 'CS809'],
                ['name' => 'Saanvi Reddy', 'roll' => 'CS810'],
                ['name' => 'Atharv Mishra', 'roll' => 'CS811'],
                ['name' => 'Kiara Nair', 'roll' => 'CS812']
            ],
            'D' => [
                ['name' => 'Vihaan Sood', 'roll' => 'CS813'],
                ['name' => 'Aadya Bansal', 'roll' => 'CS814'],
                ['name' => 'Aryan Kapoor', 'roll' => 'CS815'],
                ['name' => 'Navya Choudhary', 'roll' => 'CS816']
            ],
            'E' => [
                ['name' => 'Ishaan Saxena', 'roll' => 'CS817'],
                ['name' => 'Riya Bhatt', 'roll' => 'CS818'],
                ['name' => 'Ayaan Das', 'roll' => 'CS819'],
                ['name' => 'Avni Malhotra', 'roll' => 'CS820']
            ]
        ];

        foreach ($sections as $section => $students): ?>
            <div class="demo-card">
                <h4 class="mb-3">
                    <i class="fas fa-users me-2"></i>Section <?= $section ?>
                    <span class="section-badge section-<?= strtolower($section) ?>"><?= count($students) ?> Students</span>
                </h4>
                
                <div class="row">
                    <?php foreach ($students as $student): ?>
                        <div class="col-md-6">
                            <div class="student-card" onclick="copyCredentials('<?= $student['name'] ?>', '<?= $student['roll'] ?>')">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">
                                            <i class="fas fa-user me-2 text-primary"></i>
                                            <?= $student['name'] ?>
                                        </h6>
                                        <small class="text-muted">
                                            <i class="fas fa-id-badge me-1"></i>
                                            <?= $student['roll'] ?>
                                        </small>
                                    </div>
                                    <button class="copy-btn" type="button">
                                        <i class="fas fa-copy me-1"></i>Copy
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Instructions -->
        <div class="demo-card">
            <h4 class="mb-3">
                <i class="fas fa-lightbulb me-2"></i>Testing Instructions
            </h4>
            
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-play-circle me-2 text-success"></i>How to Test:</h6>
                    <ol class="ps-3">
                        <li>Click on any student card above to copy their details</li>
                        <li>Go to the <a href="index.php">login page</a></li>
                        <li>Paste the student name and roll number</li>
                        <li>Click "Start Examination"</li>
                        <li>Follow the exam flow and test all features</li>
                    </ol>
                </div>
                
                <div class="col-md-6">
                    <h6><i class="fas fa-check-circle me-2 text-info"></i>Features to Test:</h6>
                    <ul class="ps-3">
                        <li>Login validation and session management</li>
                        <li>Pre-exam instructions page</li>
                        <li>Question navigation and timer</li>
                        <li>Answer selection and progress tracking</li>
                        <li>Exam submission and results</li>
                        <li>Detailed answer review</li>
                    </ul>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="index.php" class="btn btn-primary me-3">
                    <i class="fas fa-sign-in-alt me-2"></i>Go to Login Page
                </a>
                <a href="admin.php" class="btn btn-secondary me-3">
                    <i class="fas fa-user-shield me-2"></i>Admin Panel
                </a>
                <a href="setup_database.php" class="btn btn-warning">
                    <i class="fas fa-database me-2"></i>Setup Database
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function copyCredentials(name, roll) {
            // Copy to clipboard
            const textToCopy = `Name: ${name}\nRoll: ${roll}`;
            
            if (navigator.clipboard) {
                navigator.clipboard.writeText(textToCopy).then(() => {
                    showToast('Credentials copied to clipboard!', 'success');
                    
                    // Auto-fill the quick login form
                    document.querySelector('input[name="student_name"]').value = name;
                    document.querySelector('input[name="roll_number"]').value = roll;
                    
                }).catch(() => {
                    fallbackCopy(textToCopy);
                });
            } else {
                fallbackCopy(textToCopy);
            }
        }
        
        function fallbackCopy(text) {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);
            showToast('Credentials copied!', 'success');
        }
        
        function showToast(message, type) {
            // Create toast element
            const toast = document.createElement('div');
            toast.className = `alert alert-${type} position-fixed`;
            toast.style.cssText = `
                top: 20px;
                right: 20px;
                z-index: 9999;
                min-width: 300px;
                opacity: 0;
                transition: all 0.3s ease;
            `;
            toast.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check' : 'info'}-circle me-2"></i>
                ${message}
            `;
            
            document.body.appendChild(toast);
            
            // Show toast
            setTimeout(() => {
                toast.style.opacity = '1';
                toast.style.transform = 'translateY(0)';
            }, 100);
            
            // Hide toast after 3 seconds
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(-20px)';
                setTimeout(() => {
                    document.body.removeChild(toast);
                }, 300);
            }, 3000);
        }
        
        // Add hover effects
        document.addEventListener('DOMContentLoaded', function() {
            const studentCards = document.querySelectorAll('.student-card');
            
            studentCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(5px) scale(1.02)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0) scale(1)';
                });
            });
            
            // Add animation to cards on load
            studentCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html>