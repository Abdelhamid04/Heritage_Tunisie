<?php
session_start();
include(__DIR__ . '/../../Controller/UserController.php');

// Check if the user is logged in
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}

$controller = new UserController();
$id = $_SESSION['id'];
$user = $controller->getUser($id);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Heritage Tunisie</title>
    <link rel="stylesheet" href="index.css">
    
</head>

<body>
<?php include 'sidebar.php';?>

    <!-- Main Content -->
    <div class="main-content">
        <h2>Dashboard Overview</h2>
        <p>Welcome to the Heritage Tunisie admin dashboard. Select a section to begin managing data.</p>
        <!-- User Profile Section -->
        <div class="profile-container">
            <h1>User Profile</h1>
            <form method="POST" action="update_profile.php">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter a new password (optional)">
                <button type="submit" name="update_profile">Save</button>
            </form>
        </div>
    </div>

    <script>
        const darkModeToggle = document.getElementById('darkModeToggle');
        const body = document.body;

        // Check localStorage for mode
        const currentMode = localStorage.getItem('theme');
        if (currentMode === 'light') {
            body.classList.add('light-mode');
        }

        darkModeToggle.addEventListener('click', () => {
            body.classList.toggle('light-mode');

            // Save mode in localStorage
            if (body.classList.contains('light-mode')) {
                localStorage.setItem('theme', 'light');
            } else {
                localStorage.setItem('theme', 'dark');
            }
        });
    </script>
</body>

</html>
