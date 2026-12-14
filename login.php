<?php
session_start();
require_once "config.php";

$pesan = "";
$tipePesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username !== "" && $password !== "") {
        $stmt = $conn->prepare("SELECT id, username, password_hash FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password_hash'])) {
                $_SESSION['logged_in'] = true;
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                header("Location: index.php");
                exit;
            } else {
                $pesan = "Username dan Password Salah";
                $tipePesan = "danger";
            }
        } else {
            $pesan = "Username dan Password Salah";
            $tipePesan = "danger";
        }

        $stmt->close();
    } else {
        $pesan = "Username dan Password Salah";
        $tipePesan = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - My Journal</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --bs-primary: #0284c7;
            --bs-primary-rgb: 2, 132, 199;
        }

        body {
            background-color: #f0f9ff;
            color: #334155;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 15px;
            margin: 0;
        }

        .login-wrapper {
            width: 100%;
            max-width: 400px;
            position: relative;
            padding-top: 48px;
        }

        .avatar-circle {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            background-color: #e0f2fe;
            border: 4px solid #ffffff;
            box-shadow: 0 6px 16px rgba(2, 132, 199, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            z-index: 2;
            color: #0284c7;
            font-size: 3.2rem;
        }

        .login-card {
            background-color: #e0f2fe;
            border: 1px solid #bae6fd;
            border-radius: 18px;
            padding: 64px 28px 28px 28px;
            box-shadow: 0 12px 28px rgba(2, 132, 199, 0.14);
        }

        .login-title {
            color: #0f172a;
            font-weight: 700;
            font-size: 1.35rem;
            margin-bottom: 6px;
        }

        .login-subtitle {
            color: #475569;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        .form-control-pill {
            border-radius: 50px;
            padding: 12px 18px;
            height: auto;
            border: 1px solid #93c5fd;
            background-color: #ffffff;
            color: #0f172a;
            font-size: 0.95rem;
        }

        .form-control-pill:focus {
            border-color: #0284c7;
            box-shadow: 0 0 0 0.2rem rgba(2, 132, 199, 0.2);
            background-color: #ffffff;
        }

        .btn-login-pill {
            background-color: #0284c7;
            border: none;
            color: #ffffff;
            font-weight: 600;
            border-radius: 50px;
            padding: 11px 20px;
            transition: background-color 0.2s ease, transform 0.15s ease;
        }

        .btn-login-pill:hover {
            background-color: #0369a1;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .back-link {
            color: #0284c7;
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
        }

        .back-link:hover {
            color: #0369a1;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <div class="avatar-circle" aria-label="User Avatar">
            <i class="bi bi-person-fill"></i>
        </div>

        <div class="login-card">
            <div class="text-center">
                <h1 class="login-title">Masuk Akun</h1>
                <p class="login-subtitle">Silakan masukkan Username dan Password Anda</p>
            </div>

            <?php if ($pesan !== ""): ?>
                <div class="alert alert-<?php echo $tipePesan; ?> py-2 px-3 small rounded-pill text-center font-weight-bold" role="alert">
                    <?php echo htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php" novalidate>
                <div class="form-group mb-3">
                    <label for="username" class="small font-weight-bold text-dark ml-2">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control form-control-pill"
                        placeholder="Masukkan Username"
                        value="<?php echo htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group mb-4">
                    <label for="password" class="small font-weight-bold text-dark ml-2">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control form-control-pill"
                        placeholder="Masukkan Password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-login-pill btn-block shadow-sm">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="index.php" class="back-link">
                    <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

</body>
</html>