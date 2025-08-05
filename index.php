<?php
session_start();
include 'db.php';

$category = isset($_GET['category']) ? $_GET['category'] : '';
$jobs_query = $category 
    ? "SELECT * FROM jobs WHERE category='$category' ORDER BY id DESC" 
    : "SELECT * FROM jobs ORDER BY id DESC";
$jobs = $conn->query($jobs_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upwork Pro - Find Your Next Opportunity</title>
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
        
        /* Header */
        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 20px 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 32px;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .nav-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .nav-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: rgba(255, 255, 255, 0.9);
            color: #667eea;
            border: 2px solid #667eea;
        }
        
        .btn-secondary:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }
        
        /* Hero Section */
        .hero {
            text-align: center;
            padding: 80px 30px;
            color: white;
        }
        
        .hero h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        
        .hero p {
            font-size: 20px;
            margin-bottom: 40px;
            opacity: 0.9;
        }
        
        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .hero-btn {
            padding: 15px 30px;
            border: none;
            border-radius: 30px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-white {
            background: white;
            color: #667eea;
        }
        
        .btn-white:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(255,255,255,0.3);
        }
        
        .btn-outline {
            background: transparent;
            color: white;
            border: 2px solid white;
        }
        
        .btn-outline:hover {
            background: white;
            color: #667eea;
            transform: translateY(-3px);
        }
        
        /* Category Section */
        .category-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            margin: 40px auto;
            max-width: 1200px;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .section-title {
            text-align: center;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 40px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .category-card {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid rgba(255,255,255,0.3);
            position: relative;
            overflow: hidden;
        }
        
        .category-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #667eea, #764ba2);
        }
        
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .category-icon {
            font-size: 50px;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .category-name {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }
        
        .category-desc {
            color: #666;
            font-size: 14px;
            line-height: 1.5;
        }
        
        /* Jobs Section */
        .jobs-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            margin: 40px auto;
            max-width: 1200px;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .job-card {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            border: 1px solid rgba(255,255,255,0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .job-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #667eea, #764ba2);
        }
        
        .job-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .job-title {
            font-size: 24px;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
        }
        
        .job-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin: 15px 0;
            font-size: 14px;
            color: #666;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .job-desc {
            color: #666;
            line-height: 1.6;
            margin: 15px 0;
        }
        
        .apply-btn {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .apply-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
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
            .header-content {
                flex-direction: column;
                gap: 20px;
            }
            
            .hero h1 {
                font-size: 36px;
            }
            
            .hero p {
                font-size: 18px;
            }
            
            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .category-grid {
                grid-template-columns: 1fr;
            }
            
            .job-meta {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="header">
    <div class="header-content">
        <div class="logo">Upwork Pro</div>
        <div class="nav-buttons">
            <?php if (!isset($_SESSION['id'])) { ?>
                <a href="login.php" class="nav-btn btn-primary">
                    <i class="fas fa-sign-in-alt"></i>Login
                </a>
                <a href="signup.php" class="nav-btn btn-secondary">
                    <i class="fas fa-user-plus"></i>Sign Up
                </a>
            <?php } else { ?>
                <a href="dashboard_<?php echo $_SESSION['role']; ?>.php" class="nav-btn btn-primary">
                    <i class="fas fa-tachometer-alt"></i>Dashboard
                </a>
                <a href="logout.php" class="nav-btn btn-secondary">
                    <i class="fas fa-sign-out-alt"></i>Logout
                </a>
            <?php } ?>
        </div>
    </div>
</div>

<!-- Hero Section -->
<div class="hero">
    <h1>Find Your Next Freelance Opportunity</h1>
    <p>Connect with amazing clients and grow your freelance career with our premium platform</p>
    <div class="hero-buttons">
        <?php if (!isset($_SESSION['id'])) { ?>
            <a href="signup.php" class="hero-btn btn-white">
                <i class="fas fa-rocket"></i>Get Started
            </a>
            <a href="login.php" class="hero-btn btn-outline">
                <i class="fas fa-sign-in-alt"></i>Sign In
            </a>
        <?php } else { ?>
            <a href="dashboard_<?php echo $_SESSION['role']; ?>.php" class="hero-btn btn-white">
                <i class="fas fa-tachometer-alt"></i>Go to Dashboard
            </a>
            <a href="#jobs" class="hero-btn btn-outline">
                <i class="fas fa-search"></i>Browse Jobs
            </a>
        <?php } ?>
    </div>
</div>

<!-- Category Section -->
<div class="category-section">
    <h2 class="section-title">Browse by Category</h2>
    <div class="category-grid">
        <div class="category-card" onclick="filterCategory('Design')">
            <div class="category-icon">
                <i class="fas fa-palette"></i>
            </div>
            <div class="category-name">Design</div>
            <div class="category-desc">UI/UX, Graphic Design, Brand Identity</div>
        </div>
        <div class="category-card" onclick="filterCategory('Writing')">
            <div class="category-icon">
                <i class="fas fa-pen-fancy"></i>
            </div>
            <div class="category-name">Writing</div>
            <div class="category-desc">Content, Copywriting, Technical Writing</div>
        </div>
        <div class="category-card" onclick="filterCategory('Development')">
            <div class="category-icon">
                <i class="fas fa-code"></i>
            </div>
            <div class="category-name">Development</div>
            <div class="category-desc">Web, Mobile, Full-Stack Development</div>
        </div>
        <div class="category-card" onclick="filterCategory('Graphic Designing')">
            <div class="category-icon">
                <i class="fas fa-paint-brush"></i>
            </div>
            <div class="category-name">Graphic Designing</div>
            <div class="category-desc">Logos, Illustrations, Visual Design</div>
        </div>
        <div class="category-card" onclick="filterCategory('Video Editing')">
            <div class="category-icon">
                <i class="fas fa-video"></i>
            </div>
            <div class="category-name">Video Editing</div>
            <div class="category-desc">Post-Production, Motion Graphics</div>
        </div>
        <div class="category-card" onclick="filterCategory('Coding')">
            <div class="category-icon">
                <i class="fas fa-laptop-code"></i>
            </div>
            <div class="category-name">Coding</div>
            <div class="category-desc">Programming, Scripting, Automation</div>
        </div>
    </div>
</div>

<!-- Jobs Section -->
<div class="jobs-section" id="jobs">
    <h2 class="section-title">Latest Opportunities</h2>
    <?php 
    if ($jobs->num_rows > 0) {
        while($row = $jobs->fetch_assoc()) { ?>
            <div class="job-card">
                <div class="job-title"><?= htmlspecialchars($row['title']) ?></div>
                <div class="job-meta">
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
                <button class="apply-btn" onclick="goTo('submit_proposal.php?job_id=<?= $row['id'] ?>')">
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
                Check back later or sign up to get notified when new opportunities arrive.
            </div>
            <?php if (!isset($_SESSION['id'])) { ?>
                <a href="signup.php" class="hero-btn btn-white">
                    <i class="fas fa-user-plus"></i>Sign Up for Updates
                </a>
            <?php } ?>
        </div>
    <?php } ?>
</div>

<script>
    function filterCategory(cat) {
        window.location.href = 'index.php' + (cat ? '?category=' + cat : '');
    }
    
    function goTo(page) {
        window.location.href = page;
    }
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
</script>

</body>
</html>
