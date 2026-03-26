<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$total_posts = 0;
$post_count_query = $conn->prepare("SELECT COUNT(*) AS total FROM posts WHERE user_id = ?");
$post_count_query->bind_param("i", $user_id);
$post_count_query->execute();
$post_count_result = $post_count_query->get_result();
if ($post_count_result && $row = $post_count_result->fetch_assoc()) {
    $total_posts = $row['total'];
}

$recent_posts = $conn->prepare("SELECT id, title, created_at FROM posts WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$recent_posts->bind_param("i", $user_id);
$recent_posts->execute();
$recent_result = $recent_posts->get_result();

$today = date("d M Y");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | BlogSpace</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body.dashboard-page {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(59, 130, 246, 0.16), transparent 30%),
                radial-gradient(circle at bottom right, rgba(139, 92, 246, 0.16), transparent 30%),
                linear-gradient(135deg, #071120 0%, #0b1d35 50%, #111827 100%);
            color: #e5eefc;
            padding: 28px;
        }

        .dashboard-wrapper {
            max-width: 1320px;
            margin: 0 auto;
        }

        .topbar {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(14px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.28);
            border-radius: 24px;
            padding: 26px 28px;
            margin-bottom: 28px;
        }

        .topbar-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .brand-area h1 {
            font-size: 40px;
            line-height: 1.1;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 8px;
        }

        .brand-area p {
            font-size: 15px;
            color: rgba(229, 238, 252, 0.82);
            line-height: 1.7;
        }

        .nav-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .nav-btn {
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 700;
            transition: 0.25s ease;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .nav-btn.primary {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: #ffffff;
            box-shadow: 0 14px 28px rgba(37, 99, 235, 0.22);
        }

        .nav-btn.secondary {
            background: rgba(255, 255, 255, 0.07);
            color: #ffffff;
        }

        .nav-btn.danger {
            background: rgba(239, 68, 68, 0.12);
            color: #fecaca;
            border-color: rgba(239, 68, 68, 0.18);
        }

        .nav-btn:hover {
            transform: translateY(-2px);
        }

        .hero-card {
            background: linear-gradient(180deg, rgba(255,255,255,0.08), rgba(255,255,255,0.04));
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 28px;
            padding: 34px 30px;
            box-shadow: 0 24px 60px rgba(0,0,0,0.25);
            margin-bottom: 28px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 24px;
            align-items: center;
        }

        .hero-left h2 {
            font-size: 46px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 12px;
            line-height: 1.15;
        }

        .hero-left p {
            font-size: 17px;
            color: rgba(229, 238, 252, 0.84);
            line-height: 1.8;
            margin-bottom: 24px;
            max-width: 760px;
        }

        .hero-buttons {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .hero-buttons a {
            text-decoration: none;
            padding: 14px 20px;
            border-radius: 16px;
            font-weight: 700;
            font-size: 14px;
            transition: 0.25s ease;
        }

        .hero-buttons .solid-btn {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: #ffffff;
            box-shadow: 0 16px 30px rgba(37, 99, 235, 0.22);
        }

        .hero-buttons .outline-btn {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.10);
            color: #ffffff;
        }

        .hero-buttons a:hover {
            transform: translateY(-2px);
        }

        .profile-box {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            padding: 24px;
        }

        .profile-chip {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(255,255,255,0.10);
            color: #dbeafe;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 18px;
        }

        .profile-name {
            font-size: 26px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 8px;
            word-break: break-word;
        }

        .profile-role {
            color: rgba(229, 238, 252, 0.78);
            font-size: 15px;
            margin-bottom: 16px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: linear-gradient(180deg, rgba(255,255,255,0.09), rgba(255,255,255,0.04));
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            padding: 26px 22px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.22);
        }

        .stat-label {
            font-size: 14px;
            color: rgba(229, 238, 252, 0.68);
            margin-bottom: 10px;
            font-weight: 600;
        }

        .stat-value {
            font-size: 34px;
            font-weight: 800;
            color: #ffffff;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            gap: 22px;
        }

        .glass-card {
            background: linear-gradient(180deg, rgba(255,255,255,0.09), rgba(255,255,255,0.04));
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            padding: 26px 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.22);
        }

        .section-title {
            font-size: 28px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 12px;
        }

        .section-subtitle {
            font-size: 15px;
            line-height: 1.8;
            color: rgba(229, 238, 252, 0.78);
            margin-bottom: 22px;
        }

        .quick-links {
            display: grid;
            gap: 14px;
        }

        .quick-link {
            text-decoration: none;
            display: block;
            padding: 18px;
            border-radius: 18px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.08);
            transition: 0.25s ease;
        }

        .quick-link:hover {
            transform: translateY(-2px);
            background: rgba(255,255,255,0.09);
        }

        .quick-link h4 {
            color: #ffffff;
            font-size: 18px;
            margin-bottom: 6px;
            font-weight: 700;
        }

        .quick-link p {
            color: rgba(229, 238, 252, 0.72);
            font-size: 14px;
            line-height: 1.7;
        }

        .posts-list {
            display: grid;
            gap: 16px;
        }

        .post-item {
            padding: 18px;
            border-radius: 18px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.08);
        }

        .post-item h4 {
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 8px;
            line-height: 1.4;
            word-break: break-word;
        }

        .post-item .date {
            font-size: 14px;
            color: rgba(229, 238, 252, 0.66);
            margin-bottom: 14px;
        }

        .post-item a {
            display: inline-block;
            text-decoration: none;
            color: #bfdbfe;
            background: rgba(37, 99, 235, 0.15);
            border: 1px solid rgba(37, 99, 235, 0.2);
            padding: 10px 16px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
        }

        .empty-posts {
            padding: 28px 18px;
            border-radius: 18px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            color: rgba(229, 238, 252, 0.78);
            text-align: center;
            font-size: 15px;
        }

        @media (max-width: 1100px) {
            .hero-grid,
            .content-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .hero-left h2 {
                font-size: 36px;
            }
        }

        @media (max-width: 640px) {
            body.dashboard-page {
                padding: 16px;
            }

            .topbar,
            .hero-card,
            .glass-card,
            .stat-card {
                padding-left: 18px;
                padding-right: 18px;
            }

            .brand-area h1 {
                font-size: 30px;
            }

            .hero-left h2 {
                font-size: 28px;
            }

            .section-title {
                font-size: 24px;
            }

            .stat-value {
                font-size: 28px;
            }
        }
    </style>
</head>
<body class="dashboard-page">
    <div class="dashboard-wrapper">

        <div class="topbar">
            <div class="topbar-inner">
                <div class="brand-area">
                    <h1>BlogSpace</h1>
                    <p>Dashboard panel for managing your content professionally.</p>
                </div>

                <div class="nav-actions">
                    <a href="dashboard.php" class="nav-btn secondary">Dashboard</a>
                    <a href="index.php" class="nav-btn secondary">Home</a>
                    <a href="create_post.php" class="nav-btn primary">Create Post</a>
                    <a href="logout.php" class="nav-btn danger">Logout</a>
                </div>
            </div>
        </div>

        <div class="hero-card">
            <div class="hero-grid">
                <div class="hero-left">
                    <h2>Welcome back, <?php echo htmlspecialchars($username); ?> 👋</h2>
                    <p>
                        Manage your content, publish new ideas, and track your activity with a modern dashboard designed to match your blog experience.
                    </p>

                    <div class="hero-buttons">
                        <a href="create_post.php" class="solid-btn">Create New Post</a>
                        <a href="index.php" class="outline-btn">Browse Posts</a>
                    </div>
                </div>

                <div class="profile-box">
                    <div class="profile-chip">PROFILE</div>
                    <div class="profile-name"><?php echo htmlspecialchars($username); ?></div>
                    <div class="profile-role">Editor</div>
                </div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Your Posts</div>
                <div class="stat-value"><?php echo $total_posts; ?></div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Role</div>
                <div class="stat-value" style="font-size: 28px;">Editor</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Today</div>
                <div class="stat-value" style="font-size: 28px;"><?php echo $today; ?></div>
            </div>
        </div>

        <div class="content-grid">
            <div class="glass-card">
                <h3 class="section-title">Quick Actions</h3>
                <p class="section-subtitle">
                    Create professional posts, manage your existing content, and navigate your workspace from one place.
                </p>

                <div class="quick-links">
                    <a href="create_post.php" class="quick-link">
                        <h4>Create Post</h4>
                        <p>Write and publish a new article for your readers.</p>
                    </a>

                    <a href="index.php" class="quick-link">
                        <h4>View Posts</h4>
                        <p>See all available blog posts in your published feed.</p>
                    </a>

                    <a href="logout.php" class="quick-link">
                        <h4>Logout</h4>
                        <p>Securely sign out of your account when your work is done.</p>
                    </a>
                </div>
            </div>

            <div class="glass-card">
                <h3 class="section-title">Recent Posts</h3>
                <p class="section-subtitle">
                    Here are the latest posts you created recently.
                </p>

                <div class="posts-list">
                    <?php if ($recent_result && $recent_result->num_rows > 0): ?>
                        <?php while ($post = $recent_result->fetch_assoc()): ?>
                            <div class="post-item">
                                <h4><?php echo htmlspecialchars($post['title']); ?></h4>
                                <div class="date"><?php echo htmlspecialchars($post['created_at']); ?></div>
                                <a href="edit_post.php?id=<?php echo $post['id']; ?>">Edit Post</a>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="empty-posts">
                            No posts available yet. Create your first post to get started.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</body>
</html>