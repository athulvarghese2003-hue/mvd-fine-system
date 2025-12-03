<?php
//session_start();
require('../config/autoload.php');
$dao = new DataAccess();

$msg = "";
$msgClass = "";

// Login processing
if (isset($_POST['login'])) {
    $ausername = $_POST['ausername'] ?? '';
    $apassword = $_POST['apassword'] ?? '';

    // Match username and password
    $user = $dao->getData("*", "admin", "ausername='$ausername' AND apassword='$apassword'");

    if (!empty($user)) {
        $_SESSION['parent'] = $user[0]['ausername'];
        header("Location: header.php");
        exit;
    } else {
        $msg = "Invalid Username or Password";
        $msgClass = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Motor Vehicle Department - Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #cf9a6e, #7b4397);
            display: flex;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(10px);
        }

        .login-container {
            background: rgba(255, 255, 255, 0.08);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            width: 320px;
            text-align: center;
            color: white;
        }

        .login-container .icon {
            font-size: 50px;
            margin-bottom: 10px;
            color: #ffd1d1;
        }

        .login-container h2 {
            margin: 10px 0;
            font-size: 20px;
        }

        .login-container p {
            font-size: 13px;
            color: #eaeaea;
            margin-bottom: 20px;
        }

        .login-container input[type='text'],
        .login-container input[type='password'] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            font-size: 14px;
            outline: none;
        }

        .login-container input::placeholder {
            color: #e0e0e0;
        }

        .login-container button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            border: none;
            border-radius: 6px;
            background-color: #d48c8c;
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .login-container button:hover {
            background-color: #c27676;
        }

        .login-container .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            color: #f1f1f1;
            margin-top: 10px;
        }

        .login-container .options a {
            color: #ffd2d2;
            text-decoration: none;
        }

        .login-container .options a:hover {
            text-decoration: underline;
        }

        .login-container .error {
            color: #ffcccc;
            margin-top: 10px;
            font-size: 13px;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="icon">
            <i class="fas fa-car-crash"></i>
        </div>
        <h2>ADMIN - LOGIN</h2>
        
        <form method="POST">
            <input type="text" name="ausername" placeholder="Username" autocomplete="off" required />
            <input type="password" name="apassword" placeholder="Password" autocomplete="off" required />

            <button type="submit" name="login">Login</button>

            <?php if ($msg): ?>
                <div class="<?= $msgClass ?>"><?= $msg ?></div>
            <?php endif; ?>
        </form>
    </div>
</body>

</html>
