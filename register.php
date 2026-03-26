<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password != $confirm_password) {
        $message = "Passwords do not match!";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = "Email already exists!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hashed_password);

            if ($stmt->execute()) {
                header("Location: login.php");
                exit();
            } else {
                $message = "Registration failed!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Blog CMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(59, 130, 246, 0.18), transparent 30%),
                radial-gradient(circle at bottom right, rgba(139, 92, 246, 0.18), transparent 30%),
                linear-gradient(135deg, #071120 0%, #0b1d35 50%, #111827 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px;
        }

        .register-wrapper {
            width: 100%;
            max-width: 1240px;
        }

        .register-card {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            min-height: 720px;
            border-radius: 28px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.35);
            backdrop-filter: blur(16px);
        }

        .register-left {
            padding: 70px 60px;
            color: #fff;
            background:
                linear-gradient(180deg, rgba(255,255,255,0.04), rgba(255,255,255,0.01)),
                linear-gradient(145deg, #0b1220 0%, #14213d 45%, #1d2f5f 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-badge {
            display: inline-flex;
            width: fit-content;
            padding: 10px 18px;
            border-radius: 999px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.14);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.4px;
            margin-bottom: 26px;
        }

        .register-left h1 {
            font-size: 52px;
            line-height: 1.08;
            font-weight: 800;
            max-width: 560px;
            margin-bottom: 18px;
        }

        .subtitle {
            max-width: 520px;
            font-size: 16px;
            line-height: 1.9;
            color: rgba(255,255,255,0.8);
            margin-bottom: 38px;
        }

        .feature-list {
            display: grid;
            gap: 18px;
            max-width: 520px;
        }

        .feature-card {
            display: flex;
            gap: 16px;
            align-items: flex-start;
            padding: 18px 20px;
            border-radius: 20px;
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.1);
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.06);
        }

        .feature-number {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            flex-shrink: 0;
            color: white;
        }

        .feature-card h3 {
            font-size: 17px;
            margin-bottom: 5px;
            font-weight: 700;
        }

        .feature-card p {
            font-size: 14px;
            line-height: 1.7;
            color: rgba(255,255,255,0.75);
        }

        .register-right {
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
            padding: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-box {
            width: 100%;
            max-width: 440px;
        }

        .form-header {
            margin-bottom: 26px;
        }

        .form-header h2 {
            font-size: 36px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .form-header p {
            color: #64748b;
            font-size: 15px;
            line-height: 1.7;
        }

        .error-message {
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 14px;
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            font-size: 14px;
            font-weight: 600;
        }

        .register-form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .field-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .field label {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
        }

        .field input {
            width: 100%;
            height: 56px;
            border-radius: 16px;
            border: 1px solid #dbe4ee;
            background: #ffffff;
            padding: 0 16px;
            font-size: 15px;
            color: #0f172a;
            outline: none;
            transition: 0.25s ease;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
        }

        .field input::placeholder {
            color: #94a3b8;
        }

        .field input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .register-btn {
            margin-top: 6px;
            height: 58px;
            border: none;
            border-radius: 18px;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 18px 30px rgba(37, 99, 235, 0.22);
        }

        .register-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 22px 36px rgba(37, 99, 235, 0.28);
        }

        .login-link {
            margin-top: 22px;
            text-align: center;
            font-size: 15px;
            color: #475569;
        }

        .login-link a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 700;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 1100px) {
            .register-card {
                grid-template-columns: 1fr;
            }

            .register-left,
            .register-right {
                padding: 36px 28px;
            }

            .register-left h1 {
                font-size: 38px;
            }

            .form-box {
                max-width: 100%;
            }
        }

        @media (max-width: 640px) {
            body {
                padding: 16px;
            }

            .register-card {
                min-height: auto;
                border-radius: 22px;
            }

            .register-left,
            .register-right {
                padding: 24px 18px;
            }

            .register-left h1 {
                font-size: 30px;
            }

            .form-header h2 {
                font-size: 28px;
            }

            .field-row {
                grid-template-columns: 1fr;
            }

            .field input,
            .register-btn {
                height: 52px;
            }
        }
    </style>
</head>
<body>
    <div class="register-wrapper">
        <div class="register-card">
            <div class="register-left">
                <div class="brand-badge">BLOG CMS</div>
                <h1>Build your writing space with confidence.</h1>
                <p class="subtitle">
                    Create your account to manage posts, publish ideas, and grow your blog
                    with a clean, secure, and professional dashboard.
                </p>

                <div class="feature-list">
                    <div class="feature-card">
                        <div class="feature-number">01</div>
                        <div>
                            <h3>Secure Registration</h3>
                            <p>Strong account creation flow for safe access and user protection.</p>
                        </div>
                    </div>

                    <div class="feature-card">
                        <div class="feature-number">02</div>
                        <div>
                            <h3>Content Control</h3>
                            <p>Create, edit, organize, and manage blog posts with ease.</p>
                        </div>
                    </div>

                    <div class="feature-card">
                        <div class="feature-number">03</div>
                        <div>
                            <h3>Modern Dashboard</h3>
                            <p>Professional interface designed for a clean and productive workflow.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="register-right">
                <div class="form-box">
                    <div class="form-header">
                        <h2>Create Account</h2>
                        <p>Please fill in your details to get started.</p>
                    </div>

                    <?php if (!empty($message)): ?>
                        <div class="error-message"><?php echo htmlspecialchars($message); ?></div>
                    <?php endif; ?>

                    <form method="POST" class="register-form">
                        <div class="field">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" placeholder="Enter your username" required>
                        </div>

                        <div class="field">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" placeholder="Enter your email address" required>
                        </div>

                        <div class="field-row">
                            <div class="field">
                                <label for="password">Password</label>
                                <input type="password" id="password" name="password" placeholder="Enter password" required>
                            </div>

                            <div class="field">
                                <label for="confirm_password">Confirm Password</label>
                                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm password" required>
                            </div>
                        </div>

                        <button type="submit" class="register-btn">Create Account</button>
                    </form>

                    <p class="login-link">
                        Already have an account? <a href="login.php">Sign in</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>