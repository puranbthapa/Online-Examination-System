<?php
/*
 * ========================================================================
 * ONLINE EXAMINATION SYSTEM - VENDOR INFORMATION
 * ========================================================================
 * 
 * VENDOR: Eastlink Cloud Pvt. Ltd.
 * AUTHOR: Developer Team
 * CREATED: October 2025
 * CONTACT: puran@eastlink.net.np
 * WEBSITE: eastlink.com.np
 * PHONE: +977-01-4101181
 * DEVELOPER: 9801901140
 * BUSINESS: 9801901141
 * ADDRESS: Tripureshwor, Kathmandu, Nepal
 * 
 * ========================================================================
 * This software is developed by Eastlink Cloud Pvt. Ltd.
 * All rights reserved. Unauthorized copying, distribution, or modification
 * of this software is strictly prohibited.
 * ========================================================================
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Information - Online Examination System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        .vendor-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 0;
        }
        
        .vendor-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 30px;
            transition: transform 0.3s ease;
        }
        
        .vendor-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0,0,0,0.2);
        }
        
        .vendor-logo {
            font-size: 4rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 20px;
        }
        
        .company-name {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .contact-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        
        .contact-card:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        
        .contact-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            opacity: 0.9;
        }
        
        .info-badge {
            background: rgba(102, 126, 234, 0.1);
            border: 2px solid rgba(102, 126, 234, 0.3);
            color: #667eea;
            padding: 8px 16px;
            border-radius: 25px;
            font-weight: 600;
            margin: 5px;
            display: inline-block;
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
        
        .feature-list {
            list-style: none;
            padding: 0;
        }
        
        .feature-list li {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
        }
        
        .feature-list li:last-child {
            border-bottom: none;
        }
        
        .feature-list li i {
            color: #667eea;
            margin-right: 15px;
            width: 20px;
        }
        
        .copyright-footer {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            color: white;
            margin-top: 30px;
        }
    </style>
</head>
<body class="vendor-container">
    <div class="container">
        <!-- Header -->
        <div class="vendor-card text-center">
            <div class="vendor-logo">
                <i class="fas fa-cloud"></i>
            </div>
            <h1 class="company-name">Eastlink Cloud Pvt. Ltd.</h1>
            <p class="lead text-muted mb-4">Professional Software Development & Cloud Solutions</p>
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <p class="text-muted">
                        Leading provider of innovative software solutions and cloud services in Nepal. 
                        Specializing in educational technology, enterprise applications, and digital transformation.
                    </p>
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="row">
            <div class="col-md-4">
                <div class="contact-card text-center">
                    <i class="fas fa-envelope contact-icon"></i>
                    <h5>Email</h5>
                    <p class="mb-0">
                        <a href="mailto:puran@eastlink.net.np" class="text-white text-decoration-none">
                            puran@eastlink.net.np
                        </a>
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="contact-card text-center">
                    <i class="fas fa-globe contact-icon"></i>
                    <h5>Website</h5>
                    <p class="mb-0">
                        <a href="https://eastlink.com.np" target="_blank" class="text-white text-decoration-none">
                            eastlink.com.np
                        </a>
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="contact-card text-center">
                    <i class="fas fa-map-marker-alt contact-icon"></i>
                    <h5>Location</h5>
                    <p class="mb-0">Tripureshwor<br>Kathmandu, Nepal</p>
                </div>
            </div>
        </div>

        <!-- Phone Numbers -->
        <div class="vendor-card">
            <h4 class="section-title"><i class="fas fa-phone me-2"></i>Contact Numbers</h4>
            <div class="row">
                <div class="col-md-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-building text-primary" style="font-size: 2rem;"></i>
                        <h6 class="mt-2">Office Phone</h6>
                        <span class="info-badge">
                            <i class="fas fa-phone me-2"></i>+977-01-4101181
                        </span>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-code text-success" style="font-size: 2rem;"></i>
                        <h6 class="mt-2">Developer Support</h6>
                        <span class="info-badge">
                            <i class="fas fa-mobile-alt me-2"></i>9801901140
                        </span>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-handshake text-warning" style="font-size: 2rem;"></i>
                        <h6 class="mt-2">Business Inquiries</h6>
                        <span class="info-badge">
                            <i class="fas fa-mobile-alt me-2"></i>9801901141
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Information -->
        <div class="vendor-card">
            <h4 class="section-title"><i class="fas fa-graduation-cap me-2"></i>Online Examination System</h4>
            <div class="row">
                <div class="col-md-6">
                    <h6 class="text-primary mb-3">Product Details</h6>
                    <ul class="feature-list">
                        <li><i class="fas fa-calendar-alt"></i>Development Period: October 2025</li>
                        <li><i class="fas fa-users"></i>Development Team: Expert Developers</li>
                        <li><i class="fas fa-code"></i>Technology: PHP, MySQL, Bootstrap</li>
                        <li><i class="fas fa-shield-alt"></i>Security: Advanced Protection</li>
                        <li><i class="fas fa-mobile-alt"></i>Responsive: All Devices</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6 class="text-primary mb-3">Key Features</h6>
                    <ul class="feature-list">
                        <li><i class="fas fa-user-graduate"></i>Student Portal & Exam Interface</li>
                        <li><i class="fas fa-user-cog"></i>Admin Dashboard & Management</li>
                        <li><i class="fas fa-question-circle"></i>Question Bank Management</li>
                        <li><i class="fas fa-chart-bar"></i>Real-time Analytics & Reports</li>
                        <li><i class="fas fa-download"></i>Data Export & Import</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Services -->
        <div class="vendor-card">
            <h4 class="section-title"><i class="fas fa-cogs me-2"></i>Our Services</h4>
            <div class="row">
                <div class="col-md-3 text-center mb-4">
                    <i class="fas fa-laptop-code text-primary" style="font-size: 3rem;"></i>
                    <h6 class="mt-3">Software Development</h6>
                    <p class="text-muted small">Custom software solutions tailored to your needs</p>
                </div>
                <div class="col-md-3 text-center mb-4">
                    <i class="fas fa-cloud text-info" style="font-size: 3rem;"></i>
                    <h6 class="mt-3">Cloud Solutions</h6>
                    <p class="text-muted small">Scalable cloud infrastructure and services</p>
                </div>
                <div class="col-md-3 text-center mb-4">
                    <i class="fas fa-graduation-cap text-success" style="font-size: 3rem;"></i>
                    <h6 class="mt-3">Educational Tech</h6>
                    <p class="text-muted small">Learning management and examination systems</p>
                </div>
                <div class="col-md-3 text-center mb-4">
                    <i class="fas fa-headset text-warning" style="font-size: 3rem;"></i>
                    <h6 class="mt-3">Support & Maintenance</h6>
                    <p class="text-muted small">24/7 technical support and system maintenance</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="vendor-card">
            <h4 class="section-title"><i class="fas fa-external-link-alt me-2"></i>Quick Actions</h4>
            <div class="row">
                <div class="col-md-6">
                    <a href="index.php" class="btn btn-primary btn-lg w-100 mb-3">
                        <i class="fas fa-sign-in-alt me-2"></i>Student Portal
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="admin.php" class="btn btn-success btn-lg w-100 mb-3">
                        <i class="fas fa-user-shield me-2"></i>Admin Dashboard
                    </a>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <a href="question_bank.php" class="btn btn-info btn-lg w-100 mb-3">
                        <i class="fas fa-question-circle me-2"></i>Question Bank
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="exam_sessions.php" class="btn btn-warning btn-lg w-100 mb-3">
                        <i class="fas fa-clock me-2"></i>Exam Sessions
                    </a>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <a href="mailto:puran@eastlink.net.np" class="btn btn-outline-primary w-100 mb-2">
                        <i class="fas fa-envelope me-2"></i>Email Support
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="https://eastlink.com.np" target="_blank" class="btn btn-outline-info w-100 mb-2">
                        <i class="fas fa-globe me-2"></i>Visit Website
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="tel:+977014101181" class="btn btn-outline-success w-100 mb-2">
                        <i class="fas fa-phone me-2"></i>Call Office
                    </a>
                </div>
            </div>
        </div>

        <!-- Copyright Footer -->
        <div class="copyright-footer">
            <div class="row align-items-center">
                <div class="col-md-6 text-start">
                    <h6 class="mb-1">
                        <i class="fas fa-copyright me-2"></i>
                        © 2025 Eastlink Cloud Pvt. Ltd.
                    </h6>
                    <small class="opacity-75">All rights reserved.</small>
                </div>
                <div class="col-md-6 text-end">
                    <small class="opacity-75">
                        Developed with <i class="fas fa-heart text-danger"></i> in Nepal
                        <br>
                        Version 2.0 - October 2025
                    </small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add smooth scrolling for internal links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Add animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.vendor-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
    </script>
</body>
</html>