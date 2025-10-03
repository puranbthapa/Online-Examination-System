<?php
/*
 * ========================================================================
 * ONLINE EXAMINATION SYSTEM - STUDENT LOGIN
 * ========================================================================
 * 
 * VENDOR: Eastlink Cloud Pvt. Ltd.
 * AUTHOR: Developer Team
 * CREATED: October 2025
 * CONTACT: puran@eastlink.net.np
 * WEBSITE: eastlink.com.np
 * PHONE: +977-01-4101181
 * ADDRESS: Tripureshwor, Kathmandu, Nepal
 * 
 * ========================================================================
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Examination System - Login | Eastlink Cloud</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <div class="login-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="login-card">
                        <div class="text-center mb-4">
                            <i class="fas fa-graduation-cap login-icon"></i>
                            <h2 class="mt-3 mb-2">Online Examination System</h2>
                            <p class="text-muted">Welcome to your exam portal</p>
                        </div>
                        
                        <?php if(isset($_GET['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <?php echo htmlspecialchars($_GET['error']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if(isset($_GET['message'])): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                <?php echo htmlspecialchars($_GET['message']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form action="login.php" method="POST" id="loginForm">
                            <div class="mb-3">
                                <label for="student_name" class="form-label">
                                    <i class="fas fa-user me-2"></i>Student Name
                                </label>
                                <input type="text" class="form-control" id="student_name" name="student_name" 
                                       placeholder="Enter your full name" required>
                                <div class="invalid-feedback">
                                    Please enter your name.
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="roll_number" class="form-label">
                                    <i class="fas fa-id-card me-2"></i>Roll Number
                                </label>
                                <input type="text" class="form-control" id="roll_number" name="roll_number" 
                                       placeholder="Enter your roll number" required>
                                <div class="invalid-feedback">
                                    Please enter your roll number.
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 login-btn">
                                <i class="fas fa-sign-in-alt me-2"></i>Start Examination
                            </button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <small class="text-muted">
                                <i class="fas fa-shield-alt me-1"></i>
                                Secure Examination Portal for Class 8 Computer Science
                            </small>
                        </div>
                        
                        <div class="text-center mt-3">
                            <a href="demo_students.php" class="btn btn-outline-success btn-sm me-1">
                                <i class="fas fa-users me-1"></i>Demo Students
                            </a>
                            <a href="students_by_class.php" class="btn btn-outline-info btn-sm me-1">
                                <i class="fas fa-school me-1"></i>Students by Class
                            </a>
                            <a href="admin.php" class="btn btn-outline-secondary btn-sm me-1">
                                <i class="fas fa-user-shield me-1"></i>Admin Panel
                            </a>
                        </div>
                        
                        <div class="text-center mt-2">
                            <a href="student_manual.php" class="btn btn-outline-primary btn-sm me-1">
                                <i class="fas fa-book me-1"></i>Student Manual
                            </a>
                            <a href="admin_manual.php" class="btn btn-outline-warning btn-sm me-1">
                                <i class="fas fa-cog me-1"></i>Admin Manual
                            </a>
                            <a href="quick_reference.php" class="btn btn-outline-dark btn-sm">
                                <i class="fas fa-bookmark me-1"></i>Quick Ref
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validation
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();

        // Smooth animations
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('.login-card').style.opacity = '0';
            document.querySelector('.login-card').style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                document.querySelector('.login-card').style.transition = 'all 0.5s ease';
                document.querySelector('.login-card').style.opacity = '1';
                document.querySelector('.login-card').style.transform = 'translateY(0)';
            }, 100);
        });
    </script>
    
    <!-- Vendor Footer -->
    <footer class="vendor-footer text-center" style="position: fixed; bottom: 0; width: 100%; background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); padding: 8px 0; border-top: 1px solid rgba(255,255,255,0.2);">
        <small class="text-white opacity-75">
            Powered by <strong>Eastlink Cloud Pvt. Ltd.</strong> | 
            <a href="mailto:puran@eastlink.net.np" class="text-white text-decoration-none">puran@eastlink.net.np</a> | 
            <a href="vendor_info.php" class="text-white text-decoration-none">System Info</a>
        </small>
    </footer>
</body>
</html>