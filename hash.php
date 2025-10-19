<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Hashing</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background-color: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            text-align: center;
        }
        h2 {
            color: #333;
        }
        form {
            margin-top: 1.5rem;
        }
        input[type="text"] {
            width: 100%;
            padding: 0.75rem;
            margin-bottom: 1rem;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            padding: 0.75rem 1.5rem;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
        }
        .result {
            margin-top: 2rem;
            text-align: left;
            word-wrap: break-word; /* Memastikan teks panjang tidak keluar dari container */
        }
        .result h3 {
            color: #555;
        }
        .result code {
            display: block;
            background-color: #e9e9e9;
            padding: 1rem;
            border-radius: 4px;
            font-family: 'Courier New', Courier, monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Password Hashing Tool</h2>
        <p>Masukkan password untuk mendapatkan hash yang aman.</p>
        <form method="POST">
            <input type="text" name="password" placeholder="Masukkan password di sini..." required>
            <button type="submit">Generate Hash</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['password'])) {
            $password = $_POST['password'];
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        ?>
        <div class="result">
            <h3>Password:</h3>
            <p><?= htmlspecialchars($password); ?></p>
            <h3>Password Hash:</h3>
            <code><?= htmlspecialchars($hashed_password); ?></code>
        </div>
        <?php
        }
        ?>
    </div>
</body>
</html>