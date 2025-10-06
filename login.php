<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f0f2f5;
        }
        .login-container {
            width: 400px;
            margin: 80px auto;
            background: white;
            padding: 30px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.2);
            border-radius: 8px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        input[type="submit"] {
            width: 100%;
            background-color: #28a745;
            color: white;
            border: none;
            padding: 12px;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #218838;
        }
        .message {
            text-align: center;
            color: red;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Đăng nhập</h2>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = htmlspecialchars($_POST['username']);
        $password = htmlspecialchars($_POST['password']);

        // Dữ liệu mẫu để kiểm tra đăng nhập (thực tế sẽ kiểm tra trong DB)
        $user_sample = "admin";
        $pass_sample = "123456";

        if ($username == $user_sample && $password == $pass_sample) {
            echo "<p class='message' style='color: green;'>Đăng nhập thành công! Chào <strong>$username</strong></p>";
            // Ở đây bạn có thể chuyển hướng hoặc set session
            // header("Location: dashboard.php"); exit;
        } else {
            echo "<p class='message'>Tên đăng nhập hoặc mật khẩu không đúng!</p>";
        }
    }
    ?>

    <form method="POST" action="login.php">
        <label for="username">Tên đăng nhập</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Mật khẩu</label>
        <input type="password" id="password" name="password" required>

        <input type="submit" value="Đăng nhập">
    </form>
</div>

</body>
</html>
