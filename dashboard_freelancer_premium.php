<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'freelancer') {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$jobs = $conn->query("SELECT * FROM jobs ORDER BY id DESC");

// Initialize connection counter in session if not exists
if (!isset($_SESSION['connection_requests'])) {
    $_SESSION['connection_requests'] = 0;
}

// Initialize requested clients array if not exists
if (!isset($_SESSION['requested_clients'])) {
    $_SESSION['requested_clients'] = [];
}

// Fake clients data for connections
$fake_clients = [
    [
        'id' => 1,
        'name' => 'Sarah Johnson',
        'title' => 'Marketing Director',
        'company' => 'TechStart Inc.',
        'location' => 'New York, USA',
        'rating' => 4.8,
        'projects' => 45,
        'avatar' => '👩‍💼',
        'skills' => ['Digital Marketing', 'Brand Strategy', 'Content Creation'],
        'description' => 'Looking for talented freelancers to help grow our startup. We value creativity and results-driven work.'
    ],
    [
        'id' => 2,
        'name' => 'Michael Chen',
        'title' => 'Product Manager',
        'company' => 'InnovateCorp',
        'location' => 'San Francisco, USA',
        'rating' => 4.9,
        'projects' => 78,
        'avatar' => '👨‍💻',
        'skills' => ['Product Development', 'UI/UX Design', 'Agile Management'],
        'description' => 'Building innovative products that make a difference. Seeking passionate developers and designers.'
    ],
    [
        'id' => 3,
        'name' => 'Emma Rodriguez',
        'title' => 'Creative Director',
        'company' => 'Design Studio Pro',
        'location' => 'Los Angeles, USA',
        'rating' => 4.7,
        'projects' => 32,
        'avatar' => '👩‍🎨',
        'skills' => ['Graphic Design', 'Brand Identity', 'Creative Strategy'],
        'description' => 'Award-winning design studio looking for creative minds to join our projects.'
    ],
    [
        'id' => 4,
        'name' => 'David Kim',
        'title' => 'Startup Founder',
        'company' => 'NextGen Solutions',
        'location' => 'Austin, USA',
        'rating' => 4.6,
        'projects' => 23,
        'avatar' => '👨‍🚀',
        'skills' => ['Web Development', 'Mobile Apps', 'AI/ML'],
        'description' => 'Building the next big thing in tech. Need skilled developers and designers.'
    ]
];

// Handle connection requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['connect_client'])) {
    $client_id = $_POST['client_id'];
    $_SESSION['connection_requests']++; // Increase the counter
    
    // Add client to requested list if not already there
    if (!in_array($client_id, $_SESSION['requested_clients'])) {
        $_SESSION['requested_clients'][] = $client_id;
    }
    
    echo "<script>alert('Connection request sent to " . $fake_clients[$client_id-1]['name'] . "! Total requests sent: " . $_SESSION['connection_requests'] . "');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Freelancer Dashboard - Premium</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
        }
        
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            width: 280px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(255, 255, 255, 0.2);
            padding: 30px 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 2px 0 20px rgba(0,0,0,0.1);
        }
        
        .logo-section {
            text-align: center;
            padding: 0 30px 30px;
            border-bottom: 1px solid rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .logo {
            font-size: 28px;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            padding: 20px 30px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            margin: 0 20px 30px;
            border-radius: 15px;
            color: white;
        }
        
        .user-avatar {
            width: 50px;
            height: 50px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 20px;
        }
        
        .user-details h4 {
            font-size: 16px;
            margin-bottom: 5px;
        }
        
        .user-details p {
            font-size: 12px;
            opacity: 0.8;
        }
        
        .nav-menu {
            padding: 0 20px;
        }
        
        .nav-item {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            margin-bottom: 10px;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #666;
            text-decoration: none;
        }
        
        .nav-item:hover, .nav-item.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            transform: translateX(5px);
        }
        
        .nav-item i {
            margin-right: 15px;
            width: 20px;
            text-align: center;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
        }
        
        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .header h1 {
            font-size: 32px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
        }
        
        .header p {
            color: #666;
            font-size: 16px;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-icon {
            font-size: 40px;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #666;
            font-size: 14px;
            font-weight: 500;
        }
        
        /* Content Cards */
        .content-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .content-card h2 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
        }
        
        /* Job Cards */
        .job-card, .client-card {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            border: 1px solid rgba(255,255,255,0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .job-card::before, .client-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #667eea, #764ba2);
        }
        
        .job-card:hover, .client-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .job-title, .client-name {
            font-size: 22px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }
        
        .client-title {
            color: #667eea;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 15px;
        }
        
        .client-avatar {
            font-size: 50px;
            margin-bottom: 15px;
            text-align: center;
        }
        
        .meta-info {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin: 15px 0;
            font-size: 14px;
            color: #666;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .rating {
            color: #ffc107;
            font-weight: 600;
        }
        
        .skills-container {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 15px 0;
        }
        
        .skill-tag {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .job-desc, .client-desc {
            color: #666;
            line-height: 1.6;
            margin: 15px 0;
        }
        
        /* Buttons */
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 5px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d, #495057);
            color: white;
        }
        
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(108, 117, 125, 0.4);
        }
        
        /* Requested State */
        .client-card.requested {
            border: 2px solid #28a745;
            background: rgba(40, 167, 69, 0.05);
        }
        
        .requested-badge {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            text-align: center;
            margin: 15px 0;
            font-weight: 600;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 30px;
        }
        
        .empty-icon {
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .empty-title {
            font-size: 24px;
            font-weight: 600;
            color: #666;
            margin-bottom: 15px;
        }
        
        .empty-desc {
            color: #999;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.open {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* Tab Content */
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo-section">
            <div class="logo">FreelancePro</div>
            <p style="color: #666; font-size: 12px;">Premium Dashboard</p>
        </div>
        
        <div class="user-info">
            <div class="user-avatar">
                <i class="fas fa-user"></i>
            </div>
            <div class="user-details">
                <h4>Welcome Back!</h4>
                <p>Freelancer</p>
            </div>
        </div>
        
        <div class="nav-menu">
            <div class="nav-item active" onclick="showTab('overview')">
                <i class="fas fa-home"></i>
                <span>Overview</span>
            </div>
            <div class="nav-item" onclick="showTab('jobs')">
                <i class="fas fa-briefcase"></i>
                <span>Available Jobs</span>
            </div>
            <div class="nav-item" onclick="showTab('connections')">
                <i class="fas fa-users"></i>
                <span>Find Clients</span>
            </div>
            <div class="nav-item" onclick="showTab('proposals')">
                <i class="fas fa-file-alt"></i>
                <span>My Proposals</span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1>Freelancer Dashboard</h1>
            <p>Manage your freelance career and connect with amazing clients</p>
        </div>

        <!-- Overview Tab -->
        <div id="overview" class="tab-content active">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="stat-number">12</div>
                    <div class="stat-label">Active Jobs</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-paper-plane"></i>
                    </div>
                    <div class="stat-number">8</div>
                    <div class="stat-label">Proposals Sent</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <div class="stat-number">5</div>
                    <div class="stat-label">Connections</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="stat-number"><?= $_SESSION['connection_requests'] ?></div>
                    <div class="stat-label">Connection Requests</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-number">$2,450</div>
                    <div class="stat-label">Total Earnings</div>
                </div>
            </div>
            
            <div class="content-card">
                <h2><i class="fas fa-star" style="color: #ffc107; margin-right: 10px;"></i>Welcome to Your Premium Dashboard</h2>
                <div class="job-card">
                    <div class="job-title">🎉 Ready to Grow Your Freelance Career?</div>
                    <div class="job-desc">
                        Start exploring available jobs and connect with potential clients. 
                        Build your network and grow your freelance career with our premium platform.
                    </div>
                    <button class="btn btn-primary" onclick="showTab('jobs')">
                        <i class="fas fa-search"></i>Browse Jobs
                    </button>
                    <button class="btn btn-success" onclick="showTab('connections')">
                        <i class="fas fa-users"></i>Find Clients
                    </button>
                </div>
            </div>
        </div>

        <!-- Jobs Tab -->
        <div id="jobs" class="tab-content">
            <div class="content-card">
                <h2><i class="fas fa-briefcase" style="color: #667eea; margin-right: 10px;"></i>Available Jobs</h2>
                <?php 
                if ($jobs->num_rows > 0) {
                    while($row = $jobs->fetch_assoc()) { ?>
                        <div class="job-card">
                            <div class="job-title"><?= htmlspecialchars($row['title']) ?></div>
                            <div class="meta-info">
                                <div class="meta-item">
                                    <i class="fas fa-dollar-sign"></i>
                                    <span>Budget: $<?= $row['budget'] ?></span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-calendar"></i>
                                    <span>Deadline: <?= $row['deadline'] ?></span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-tag"></i>
                                    <span>Category: <?= $row['category'] ?></span>
                                </div>
                            </div>
                            <div class="job-desc"><?= nl2br(htmlspecialchars($row['description'])) ?></div>
                            <button class="btn btn-primary" onclick="applyNow(<?= $row['id'] ?>)">
                                <i class="fas fa-paper-plane"></i>Apply Now
                            </button>
                        </div>
                    <?php }
                } else { ?>
                    <div class="empty-state">
                        <div class="empty-icon">📭</div>
                        <div class="empty-title">No Jobs Available</div>
                        <div class="empty-desc">
                            Currently there are no active job postings available.<br>
                            Check back later or try connecting with clients to find opportunities.
                        </div>
                        <button class="btn btn-success" onclick="showTab('connections')">
                            <i class="fas fa-users"></i>Find Clients to Connect
                        </button>
                    </div>
                <?php } ?>
            </div>
        </div>

        <!-- Connections Tab -->
        <div id="connections" class="tab-content">
            <div class="content-card">
                <h2><i class="fas fa-users" style="color: #667eea; margin-right: 10px;"></i>Find Clients to Connect With</h2>
                <p style="color: #666; margin-bottom: 30px;">Connect with potential clients to increase your chances of getting hired.</p>
                
                <?php foreach($fake_clients as $client) { 
                    $is_requested = in_array($client['id'], $_SESSION['requested_clients']);
                ?>
                    <div class="client-card <?= $is_requested ? 'requested' : '' ?>">
                        <div class="client-avatar"><?= $client['avatar'] ?></div>
                        <div class="client-name"><?= $client['name'] ?></div>
                        <div class="client-title"><?= $client['title'] ?> at <?= $client['company'] ?></div>
                        <div class="meta-info">
                            <div class="meta-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?= $client['location'] ?></span>
                            </div>
                            <div class="meta-item rating">
                                <i class="fas fa-star"></i>
                                <span><?= $client['rating'] ?></span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-project-diagram"></i>
                                <span><?= $client['projects'] ?> projects</span>
                            </div>
                        </div>
                        <div class="skills-container">
                            <?php foreach($client['skills'] as $skill) { ?>
                                <span class="skill-tag"><?= $skill ?></span>
                            <?php } ?>
                        </div>
                        <div class="client-desc"><?= $client['description'] ?></div>
                        
                        <?php if ($is_requested) { ?>
                            <div class="requested-badge">
                                <i class="fas fa-check"></i> Connection Request Sent
                            </div>
                        <?php } else { ?>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="client_id" value="<?= $client['id'] ?>">
                                <button type="submit" name="connect_client" class="btn btn-success">
                                    <i class="fas fa-user-plus"></i>Send Connection Request
                                </button>
                            </form>
                        <?php } ?>
                        
                        <button class="btn btn-secondary" onclick="viewProfile(<?= $client['id'] ?>)">
                            <i class="fas fa-eye"></i>View Profile
                        </button>
                    </div>
                <?php } ?>
            </div>
        </div>

        <!-- Proposals Tab -->
        <div id="proposals" class="tab-content">
            <div class="content-card">
                <h2><i class="fas fa-file-alt" style="color: #667eea; margin-right: 10px;"></i>My Proposals</h2>
                <div class="job-card">
                    <div class="job-title">Web Development Project</div>
                    <div class="meta-info">
                        <div class="meta-item">
                            <i class="fas fa-dollar-sign"></i>
                            <span>Bid: $1,200</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-clock"></i>
                            <span>Submitted: 2 days ago</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-info-circle"></i>
                            <span>Status: Pending Review</span>
                        </div>
                    </div>
                    <div class="job-desc">
                        Submitted proposal for a full-stack web development project. 
                        Client is currently reviewing your application.
                    </div>
                </div>
                
                <div class="job-card">
                    <div class="job-title">Logo Design</div>
                    <div class="meta-info">
                        <div class="meta-item">
                            <i class="fas fa-dollar-sign"></i>
                            <span>Bid: $150</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-clock"></i>
                            <span>Submitted: 1 week ago</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-eye"></i>
                            <span>Status: Viewed</span>
                        </div>
                    </div>
                    <div class="job-desc">
                        Your logo design proposal has been viewed by the client. 
                        They may contact you soon for further discussion.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function showTab(tabName) {
        // Hide all tab contents
        const tabContents = document.querySelectorAll('.tab-content');
        tabContents.forEach(content => content.classList.remove('active'));
        
        // Remove active class from all nav items
        const navItems = document.querySelectorAll('.nav-item');
        navItems.forEach(item => item.classList.remove('active'));
        
        // Show selected tab content
        document.getElementById(tabName).classList.add('active');
        
        // Add active class to clicked nav item
        event.currentTarget.classList.add('active');
    }
    
    function applyNow(jobId) {
        window.location.href = 'submit_proposal.php?job_id=' + jobId;
    }
    
    function viewProfile(clientId) {
        alert('Client profile feature coming soon! This would show detailed client information and project history.');
    }
</script>

</body>
</html> 