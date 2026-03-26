<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

if (!isset($_GET['id'])) {
    die("Invalid post ID.");
}

$post_id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $post_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Access denied.");
}

$post = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (empty($title) || empty($content)) {
        $message = "All fields are required.";
    } else {
        $update = $conn->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ? AND user_id = ?");
        $update->bind_param("ssii", $title, $content, $post_id, $user_id);

        if ($update->execute()) {
            header("Location: index.php");
            exit();
        } else {
            $message = "Failed to update post.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post | BlogSpace</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body.edit-page {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(59, 130, 246, 0.16), transparent 30%),
                radial-gradient(circle at bottom right, rgba(139, 92, 246, 0.16), transparent 30%),
                linear-gradient(135deg, #071120 0%, #0b1d35 50%, #111827 100%);
            color: #e5eefc;
            padding: 28px;
        }

        .edit-wrapper {
            max-width: 1100px;
            margin: 0 auto;
        }

        .edit-card {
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
            font-size: 38px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 14px;
            line-height: 1.15;
        }

        .left-panel p {
            font-size: 16px;
            line-height: 1.8;
            color: rgba(229, 238, 252, 0.82);
            margin-bottom: 22px;
        }

        .info-box {
            padding: 18px;
            border-radius: 18px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.08);
            color: rgba(229, 238, 252, 0.8);
            line-height: 1.8;
        }

        .right-panel h3 {
            font-size: 30px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 10px;
        }

        .subtext {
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

        .field input:focus,
        .field textarea:focus {
            border-color: rgba(96, 165, 250, 0.8);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.14);
        }

        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 8px;
        }

        .update-btn,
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

        .update-btn {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: #ffffff;
            box-shadow: 0 16px 30px rgba(37, 99, 235, 0.22);
        }

        .back-btn {
            background: rgba(255,255,255,0.08);
            color: #ffffff;
            border: 1px solid rgba(255,255,255,0.08);
        }

        .update-btn:hover,
        .back-btn:hover {
            transform: translateY(-2px);
        }

        @media (max-width: 991px) {
            .edit-card {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            body.edit-page {
                padding: 16px;
            }

            .edit-card,
            .left-panel,
            .right-panel {
                padding-left: 18px;
                padding-right: 18px;
            }

            .left-panel h2 {
                font-size: 28px;
            }

            .right-panel h3 {
                font-size: 24px;
            }

            .update-btn,
            .back-btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body class="edit-page">
    <div class="edit-wrapper">
        <div class="edit-card">
            <div class="left-panel">
                <h2>Edit your post professionally.</h2>
                <p>Update your blog title and content, then save the changes instantly to your published feed.</p>

                <div class="info-box">
                    <strong>Tip:</strong> Keep your title clear and your content readable so your readers get the best experience.
                </div>
            </div>

            <div class="right-panel">
                <h3>Edit Post</h3>
                <p class="subtext">Modify the details below and click update when you are done.</p>

                <?php if (!empty($message)): ?>
                    <div class="error-message"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>

                <form method="POST" class="post-form">
                    <div class="field">
                        <label for="title">Post Title</label>
                        <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
                    </div>

                    <div class="field">
                        <label for="content">Post Content</label>
                        <textarea id="content" name="content" required><?php echo htmlspecialchars($post['content']); ?></textarea>
                    </div>

                    <div class="actions">
                        <button type="submit" class="update-btn">Update Post</button>
                        <a href="index.php" class="back-btn">Back to Home</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>