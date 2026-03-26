<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (empty($title) || empty($content)) {
        $message = "Please fill in both title and content.";
    } else {
        $stmt = $conn->prepare("INSERT INTO posts (user_id, title, content) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $title, $content);

        if ($stmt->execute()) {
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Failed to publish post.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Post | BlogSpace</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body.create-page {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(59, 130, 246, 0.16), transparent 30%),
                radial-gradient(circle at bottom right, rgba(139, 92, 246, 0.16), transparent 30%),
                linear-gradient(135deg, #071120 0%, #0b1d35 50%, #111827 100%);
            color: #e5eefc;
            padding: 28px;
        }

        .create-wrapper {
            max-width: 1180px;
            margin: 0 auto;
        }

        .topbar {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(14px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.28);
            border-radius: 24px;
            padding: 24px 28px;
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
            font-size: 38px;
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

        .nav-btn:hover {
            transform: translateY(-2px);
        }

        .create-card {
            display: grid;
            grid-template-columns: 0.95fr 1.05fr;
            gap: 24px;
            background: linear-gradient(180deg, rgba(255,255,255,0.08), rgba(255,255,255,0.04));
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 28px;
            padding: 30px;
            box-shadow: 0 24px 60px rgba(0,0,0,0.25);
        }

        .left-panel,
        .right-panel {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            padding: 28px;
        }

        .left-panel h2 {
            font-size: 40px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 14px;
            line-height: 1.15;
        }

        .left-panel p {
            font-size: 16px;
            line-height: 1.8;
            color: rgba(229, 238, 252, 0.82);
            margin-bottom: 26px;
        }

        .tips-box {
            display: grid;
            gap: 14px;
        }

        .tip-item {
            padding: 16px 18px;
            border-radius: 18px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.08);
        }

        .tip-item h4 {
            font-size: 17px;
            color: #ffffff;
            margin-bottom: 6px;
            font-weight: 700;
        }

        .tip-item p {
            font-size: 14px;
            line-height: 1.7;
            color: rgba(229, 238, 252, 0.74);
            margin-bottom: 0;
        }

        .right-panel h3 {
            font-size: 30px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 10px;
        }

        .right-panel .subtext {
            font-size: 15px;
            color: rgba(229, 238, 252, 0.76);
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .error-message {
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 14px;
            background: rgba(239, 68, 68, 0.16);
            color: #fecaca;
            border: 1px solid rgba(239, 68, 68, 0.22);
            font-size: 14px;
            font-weight: 600;
        }

        .post-form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .field label {
            font-size: 14px;
            font-weight: 700;
            color: #e5eefc;
        }

        .field input,
        .field textarea {
            width: 100%;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.10);
            background: rgba(255,255,255,0.08);
            color: #ffffff;
            padding: 16px 18px;
            font-size: 15px;
            outline: none;
            transition: 0.25s ease;
        }

        .field input {
            height: 56px;
        }

        .field textarea {
            min-height: 230px;
            resize: vertical;
        }

        .field input::placeholder,
        .field textarea::placeholder {
            color: rgba(255,255,255,0.5);
        }

        .field input:focus,
        .field textarea:focus {
            border-color: rgba(96, 165, 250, 0.8);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.14);
        }

        .form-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 8px;
        }

        .publish-btn,
        .back-btn {
            text-decoration: none;
            padding: 14px 22px;
            border-radius: 16px;
            font-size: 15px;
            font-weight: 700;
            transition: 0.25s ease;
            border: none;
            cursor: pointer;
        }

        .publish-btn {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: #ffffff;
            box-shadow: 0 16px 30px rgba(37, 99, 235, 0.22);
        }

        .back-btn {
            background: rgba(255,255,255,0.08);
            color: #ffffff;
            border: 1px solid rgba(255,255,255,0.08);
        }

        .publish-btn:hover,
        .back-btn:hover {
            transform: translateY(-2px);
        }

        @media (max-width: 991px) {
            .create-card {
                grid-template-columns: 1fr;
            }

            .left-panel h2 {
                font-size: 32px;
            }
        }

        @media (max-width: 640px) {
            body.create-page {
                padding: 16px;
            }

            .topbar,
            .create-card,
            .left-panel,
            .right-panel {
                padding-left: 18px;
                padding-right: 18px;
            }

            .brand-area h1 {
                font-size: 30px;
            }

            .left-panel h2 {
                font-size: 28px;
            }

            .right-panel h3 {
                font-size: 24px;
            }

            .publish-btn,
            .back-btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body class="create-page">
    <div class="create-wrapper">

        <div class="topbar">
            <div class="topbar-inner">
                <div class="brand-area">
                    <h1>BlogSpace</h1>
                    <p>Create and publish a new article as <?php echo htmlspecialchars($username); ?>.</p>
                </div>

                <div class="nav-actions">
                    <a href="dashboard.php" class="nav-btn secondary">Dashboard</a>
                    <a href="index.php" class="nav-btn secondary">Home</a>
                    <a href="create_post.php" class="nav-btn primary">Create Post</a>
                </div>
            </div>
        </div>

        <div class="create-card">
            <div class="left-panel">
                <h2>Create a post that readers will remember.</h2>
                <p>
                    Start writing your next blog article with a clean, focused, and professional writing space that matches your dashboard experience.
                </p>

                <div class="tips-box">
                    <div class="tip-item">
                        <h4>Write a strong title</h4>
                        <p>Make your title clear, relevant, and engaging so readers know what your post is about.</p>
                    </div>

                    <div class="tip-item">
                        <h4>Keep content readable</h4>
                        <p>Use simple paragraphs and clean wording to make your article easier to read.</p>
                    </div>

                    <div class="tip-item">
                        <h4>Publish confidently</h4>
                        <p>Once your content is ready, publish it and view it instantly on your blog pages.</p>
                    </div>
                </div>
            </div>

            <div class="right-panel">
                <h3>Create New Post</h3>
                <p class="subtext">Fill in your title and content below to publish a new blog article.</p>

                <?php if (!empty($message)): ?>
                    <div class="error-message"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>

                <form method="POST" class="post-form">
                    <div class="field">
                        <label for="title">Post Title</label>
                        <input type="text" id="title" name="title" placeholder="Enter your post title" required>
                    </div>

                    <div class="field">
                        <label for="content">Post Content</label>
                        <textarea id="content" name="content" placeholder="Write your post content here..." required></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="publish-btn">Publish Post</button>
                        <a href="dashboard.php" class="back-btn">Back to Dashboard</a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</body>
</html>