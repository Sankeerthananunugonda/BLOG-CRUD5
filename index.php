<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

if ($search != "") {
    $stmt = $conn->prepare("
        SELECT posts.*, users.username 
        FROM posts 
        JOIN users ON posts.user_id = users.id
        WHERE posts.title LIKE ? OR posts.content LIKE ?
        ORDER BY posts.created_at DESC
    ");
    $like = "%" . $search . "%";
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "
        SELECT posts.*, users.username 
        FROM posts 
        JOIN users ON posts.user_id = users.id
        ORDER BY posts.created_at DESC
    ";
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Blog</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body.home-page {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(59, 130, 246, 0.16), transparent 30%),
                radial-gradient(circle at bottom right, rgba(139, 92, 246, 0.16), transparent 30%),
                linear-gradient(135deg, #071120 0%, #0b1d35 50%, #111827 100%);
            color: #e5eefc;
            padding: 28px;
        }

        .home-wrapper {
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
            font-size: 42px;
            line-height: 1.1;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 8px;
        }

        .brand-area p {
            font-size: 16px;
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

        .hero-card h2 {
            font-size: 40px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 12px;
        }

        .hero-card p {
            font-size: 17px;
            color: rgba(229, 238, 252, 0.82);
            line-height: 1.8;
            max-width: 840px;
            margin-bottom: 24px;
        }

        .search-form {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .search-form input {
            flex: 1;
            min-width: 260px;
            height: 56px;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.10);
            background: rgba(255,255,255,0.08);
            color: #ffffff;
            padding: 0 18px;
            font-size: 15px;
            outline: none;
        }

        .search-form input::placeholder {
            color: rgba(255,255,255,0.56);
        }

        .search-form input:focus {
            border-color: rgba(96, 165, 250, 0.8);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.14);
        }

        .search-form button {
            height: 56px;
            padding: 0 22px;
            border: none;
            border-radius: 16px;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 16px 30px rgba(37, 99, 235, 0.22);
            transition: 0.25s ease;
        }

        .search-form button:hover {
            transform: translateY(-2px);
        }

        .posts-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .post-card {
            background: linear-gradient(180deg, rgba(255,255,255,0.09), rgba(255,255,255,0.04));
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.22);
            transition: 0.25s ease;
        }

        .post-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 24px 50px rgba(0, 0, 0, 0.28);
        }

        .post-title {
            font-size: 28px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 10px;
            line-height: 1.3;
        }

        .post-meta {
            font-size: 14px;
            color: rgba(229, 238, 252, 0.68);
            margin-bottom: 18px;
        }

        .post-content {
            font-size: 15px;
            line-height: 1.8;
            color: rgba(229, 238, 252, 0.9);
            margin-bottom: 22px;
            word-break: break-word;
        }

        .post-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .post-actions a {
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            transition: 0.2s ease;
        }

        .edit-btn {
            background: rgba(37, 99, 235, 0.15);
            color: #bfdbfe;
            border: 1px solid rgba(37, 99, 235, 0.2);
        }

        .delete-btn {
            background: rgba(239, 68, 68, 0.14);
            color: #fecaca;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .post-actions a:hover {
            transform: translateY(-2px);
        }

        .empty-state {
            grid-column: 1 / -1;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            padding: 40px 24px;
            text-align: center;
            color: rgba(229, 238, 252, 0.84);
            font-size: 17px;
        }

        @media (max-width: 991px) {
            .posts-grid {
                grid-template-columns: 1fr;
            }

            .brand-area h1 {
                font-size: 34px;
            }

            .hero-card h2 {
                font-size: 32px;
            }
        }

        @media (max-width: 640px) {
            body.home-page {
                padding: 16px;
            }

            .topbar,
            .hero-card,
            .post-card {
                padding-left: 18px;
                padding-right: 18px;
            }

            .brand-area h1 {
                font-size: 28px;
            }

            .hero-card h2 {
                font-size: 26px;
            }

            .post-title {
                font-size: 22px;
            }

            .search-form input,
            .search-form button {
                width: 100%;
            }
        }
    </style>
</head>
<body class="home-page">
    <div class="home-wrapper">

        <div class="topbar">
            <div class="topbar-inner">
                <div class="brand-area">
                    <h1>BlogSpace</h1>
                    <p>Welcome back, <?php echo htmlspecialchars($username); ?>. Explore and manage your posts with a modern dashboard.</p>
                </div>

                <div class="nav-actions">
                    <a href="dashboard.php" class="nav-btn secondary">Dashboard</a>
                    <a href="create_post.php" class="nav-btn primary">Create Post</a>
                    <a href="logout.php" class="nav-btn danger">Logout</a>
                </div>
            </div>
        </div>

        <div class="hero-card">
            <h2>Discover Latest Posts</h2>
            <p>Search articles by title or content, or browse the latest published posts below in a clean and professional reading layout.</p>

            <form method="GET" class="search-form">
                <input type="text" name="search" placeholder="Search articles, topics, or keywords..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Search</button>
            </form>
        </div>

        <div class="posts-grid">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="post-card">
                        <h3 class="post-title"><?php echo htmlspecialchars($row['title']); ?></h3>
                        <div class="post-meta">
                            By <?php echo htmlspecialchars($row['username']); ?> • <?php echo htmlspecialchars($row['created_at']); ?>
                        </div>
                        <div class="post-content">
                            <?php echo nl2br(htmlspecialchars($row['content'])); ?>
                        </div>

                        <?php if ($row['user_id'] == $_SESSION['user_id']): ?>
                            <div class="post-actions">
                                <a class="edit-btn" href="edit_post.php?id=<?php echo $row['id']; ?>">Edit</a>
                                <a class="delete-btn" href="delete_post.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this post?')">Delete</a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    No posts found. Try a different search or create your first post.
                </div>
            <?php endif; ?>
        </div>

    </div>
</body>
</html>