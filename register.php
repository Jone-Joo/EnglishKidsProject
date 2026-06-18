<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | LingoStar 🌟</title>
    <style>
        body { margin: 0; background: url('https://img.freepik.com/free-vector/colorful-hand-drawn-childish-background_23-2148476725.jpg') no-repeat center center fixed; background-size: cover; font-family: sans-serif; }
        .reg-card { background: rgba(255,255,255,0.9); border: 5px solid #ff7043; border-radius: 40px; padding: 30px; max-width: 450px; margin: 100px auto; text-align: center; }
        input { width: 90%; padding: 12px; margin: 10px 0; border-radius: 20px; border: 2px solid #ddd; }
        .btn { background: #ff7043; color: white; padding: 12px 30px; border: none; border-radius: 30px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="reg-card">
        <h2 style="color:#ff7043;">Join Our Stars! 🚀</h2>
        <form action="process_register.php" method="POST">
            <input type="text" placeholder="Full Name" required>
            <input type="email" placeholder="Email Address" required>
            <input type="password" placeholder="Create Password" required>
            <button type="submit" class="btn">Start Learning Now</button>
        </form>
        <p><a href="index.php">Back to Home</a></p>
    </div>
</body>
</html>