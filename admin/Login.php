<?php
session_start();

$error = ''; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include '../config/db.php'; 

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT password FROM admin WHERE username = ?"; 
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            // Matching plain text password as requested
            if ($password === $row['password']) {
                $_SESSION['admin'] = $username;
                header("Location: index.php");
                exit(); 
            } else {
                $error = "Invalid identity or access key.";
            }
        } else {
            $error = "Invalid identity or access key.";
        }
        $stmt->close();
    } else {
        $error = "System error. Please try again later.";
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal | Hotel Madhuvan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --hotel-red: #ED3237;
            --hotel-dark-red: #D32B31;
            --hotel-dark: #1A1A1A;
            --hotel-gray: #333333;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-style: normal !important; /* Strict Typography Rule */
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--hotel-dark);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            /* Premium dark gradient background */
            background: radial-gradient(circle at top right, #2a2a2a, var(--hotel-dark));
        }

        .main-container {
            width: 100%;
            max-width: 440px;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .header img {
            width: 100px;
            margin-bottom: 20px;
            background: white;
            padding: 10px;
            border-radius: 8px;
            filter: drop-shadow(0 10px 15px rgba(0,0,0,0.3));
        }

        .header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: 2px;
            line-height: 1;
            text-transform: uppercase;
        }
        
        .header h1 span {
            color: var(--hotel-red);
        }

        .header p {
            font-size: 11px;
            color: #a3a3a3;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: 700;
            margin-top: 12px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            padding: 45px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .login-card h2 {
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 35px;
            text-align: center;
        }

        .input-group {
            margin-bottom: 25px;
        }

        .input-group label {
            display: block;
            font-size: 11px;
            font-weight: 800;
            color: #94a3b8;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper span.icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
            font-size: 16px;
            transition: color 0.3s;
        }

        .input-wrapper input {
            width: 100%;
            padding: 16px 20px 16px 52px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
            background: rgba(0, 0, 0, 0.2);
            color: #fff;
            transition: all 0.3s ease;
        }

        .input-wrapper input:focus {
            outline: none;
            border-color: var(--hotel-red);
            background: rgba(0, 0, 0, 0.4);
            box-shadow: 0 0 15px rgba(237, 50, 55, 0.15);
        }
        
        .input-wrapper input:focus + span.icon {
            color: var(--hotel-red);
        }

        .login-btn {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 8px;
            background: var(--hotel-red);
            color: white;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            transition: 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 8px 20px rgba(237, 50, 55, 0.25);
            margin-top: 10px;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            background: var(--hotel-dark-red);
            box-shadow: 0 12px 25px rgba(237, 50, 55, 0.35);
        }

        .error-toast {
            background: rgba(237, 50, 55, 0.1);
            color: #ff6b6b;
            padding: 15px;
            border-radius: 8px;
            font-size: 13px;
            text-align: center;
            margin-top: 25px;
            font-weight: 600;
            border: 1px solid rgba(237, 50, 55, 0.3);
        }

        .footer-link {
            text-align: center;
            margin-top: 35px;
        }

        .footer-link a {
            color: #64748b;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: 0.3s;
        }

        .footer-link a:hover {
            color: #fff;
        }

    </style>
</head>
<body>

    <div class="main-container">
        <header class="header">
            <img src="../Assets/logo.png" alt="Hotel Logo">
            <h1>HOTEL <span>MADHUVAN</span></h1>
            <p>Admin Control Panel</p>
        </header>

        <div class="login-card">
            <h2>Secure Authentication</h2>
            <form method="post" action="">
                <div class="input-group">
                    <label>Admin Identity</label>
                    <div class="input-wrapper">
                        <input type="text" name="username" placeholder="Enter Username" required autocomplete="off">
                        <span class="icon fa-solid fa-shield-halved"></span>
                    </div>
                </div>

                <div class="input-group">
                    <label>Access Key</label>
                    <div class="input-wrapper">
                        <input type="password" name="password" placeholder="••••••••" required>
                        <span class="icon fa-solid fa-key"></span>
                    </div>
                </div>

                <button type="submit" class="login-btn">Secure Login</button>

                <?php if (!empty($error)): ?>
                    <div class="error-toast">
                        <span class="fa-solid fa-circle-exclamation mr-2"></span> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
            </form>
        </div>

        <div class="footer-link">
            <a href="../index.php"><span class="fa-solid fa-arrow-left mr-2"></span> Return to Website</a>
        </div>
    </div>

</body>
</html>