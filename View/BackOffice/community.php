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

// Check if the logged-in user is an admin
$isAdmin = $user['role'] === 'admin';


// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['delete']) && $isAdmin) {
    // Delete a user (admin only)
    $userIdToDelete = $_POST['user_id'];
    $controller->deleteUser($userIdToDelete);
    $message = "User deleted successfully!";
  } elseif (isset($_POST['make_admin']) && $isAdmin) {
    // Promote the user to admin
    $userIdToUpdate = $_POST['user_id'];
    $userToUpdate = $controller->getUser($userIdToUpdate);
    $userToUpdate['role'] = 'admin'; // Change role to admin

    // Update the user in the database
    $updatedUser = new User(
      $userToUpdate['id'],
      $userToUpdate['username'],
      $userToUpdate['email'],
      $userToUpdate['password'], // Keep the existing password
      $userToUpdate['role'], // New role
      $userToUpdate['phone'],// New role
      $userToUpdate['verified'],// New role
      $userToUpdate['active']// New role
    );
    $controller->updateUser($updatedUser, $userToUpdate['id']);
    $message = "User promoted to admin!";
  } elseif (isset($_POST['activate']) && $isAdmin) {
    // Update the user in the database
    $userIdToUpdate = $_POST['user_id'];
    $userToUpdate = $controller->getUser($userIdToUpdate);
    $updatedUser = new User(
      $userToUpdate['id'],
      $userToUpdate['username'],
      $userToUpdate['email'],
      $userToUpdate['password'], // Keep the existing password
      $userToUpdate['role'], // New role
      $userToUpdate['phone'],// New role
      $userToUpdate['verified'],// New role
      true
    );
    // Promote the user to admin

    $controller->updateUser($updatedUser, id: $userToUpdate['id']);
    $message = "User activated";
  } elseif (isset($_POST['add_user']) && $isAdmin) {
    // Add a new user
    $newUsername = $_POST['new_username'];
    $newEmail = $_POST['new_email'];
    $newPassword = password_hash($_POST['new_password'], PASSWORD_BCRYPT);
    $newRole = $_POST['new_role'];

    $newUser = new User(null, $newUsername, $newEmail, $newPassword, $newRole, "", true, false);
    $controller->addUser($newUser);
    $message = "New user added successfully!";


  } elseif (isset($_POST['edit_user']) && $isAdmin) {
    // Fetch input
    $userIdToEdit = $_POST['user_id'];
    $newUsername = trim($_POST['edit_username']);
    $newEmail = trim($_POST['edit_email']);

    // Server-side validation
    $errors = [];

    // Validate username
    if (strlen($newUsername) < 3) {
      $errors[] = "Username must be at least 3 characters long.";
    }

    // Validate email
    if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
      $errors[] = "Please provide a valid email address.";
    }

    // If there are errors, return to the form with an error message
    if (!empty($errors)) {
      echo "<script>alert('" . implode("\\n", array_map('addslashes', $errors)) . "');</script>";
      echo "<script>window.location.href='index.php?section=community';</script>";
      exit();
    }

    // If no errors, proceed with updating the user
    $userToEdit = $controller->getUser($userIdToEdit);
    $updatedUser = new User(
      $userToEdit['id'],
      $newUsername,
      $newEmail,
      $userToEdit['password'], // Keep the existing password
      $userToEdit['role'],
      $userToEdit['phone'],// New role
      $userToEdit['verified'],// New role
      $userToEdit['active']// 
    );

    $controller->updateUser($updatedUser, $userIdToEdit);
    $_SESSION['success_message'] = "User updated successfully!";
    

  } elseif (isset($_POST['update_profile'])) {
    // Collect new data
    $newUsername = $_POST['username'];
    $newEmail = $_POST['email'];
    $newPassword = $_POST['password']; // This can be empty

    // Validate input
    if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
      $message = "Invalid email format.";
    } else {
      // Fetch current user
      $currentUser = $controller->getUser($id);

      // Update details
      $updatedUser = new User(
        $currentUser['id'],
        $newUsername,
        $newEmail,
        $newPassword ? password_hash($newPassword, PASSWORD_BCRYPT) : $currentUser['password'], // Hash new password if provided
        $currentUser['role'], // Keep role unchanged
        $currentUser['phone'],// New role
        $currentUser['verified'],// New role
        $currentUser['active']// 
      );

      // Save updated user
      $controller->updateUser($updatedUser, $id);
      $message = "Profile updated successfully!";
    }

    // Reload dashboard section

  }


  // Redirect to the active section after form submission
  
}

// Fetch all users if admin
$allUsers = $isAdmin ? $controller->getUsers() : [];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community - Heritage Tunisie</title>
    
    <link rel="stylesheet" href="index.css">


</head>

<body>
    <!-- Sidebar -->
    <?php include 'sidebar.php';?>
    <!-- Main Content -->
    <div class="main-content">
        <h2>Community Management</h2>
        <!-- User Profile Section -->
        <!-- Search Input -->
        <input id="searchInput" type="text" placeholder="Search by username or email..." onkeyup="searchTable()">

        <!-- Table -->
        <table id="userTable">
          <thead>
            <tr>
              <th onclick="sortTable(0)">Username</th>
              <th onclick="sortTable(1)">Email</th>
              <th onclick="sortTable(2)">Role</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($allUsers as $user): ?>
              <?php if ($user['id'] == $id)
                continue; ?>
              <tr>
                <form method="POST" action="community.php">
                  <td>
                    <input type="text" name="edit_username" value="<?= htmlspecialchars($user['username']) ?>" required>
                  </td>
                  <td>
                    <input type="email" name="edit_email" value="<?= htmlspecialchars($user['email']) ?>" required>
                  </td>
                  <td><?= htmlspecialchars($user['role']) ?></td>
                  <td>
                    <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                    <button type="submit" name="edit_user">Save</button>
                    <?php if ($user['role'] !== 'admin'): ?>
                      <button type="submit" name="make_admin">Make Admin</button>
                    <?php endif; ?>
                    <button type="submit" name="delete">Delete</button>
                    <?php if (!$user['active']): ?>
                      <button type="submit" name="activate">Activate</button>
                    <?php endif; ?>
                  </td>
                </form>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <!-- Add New User Form -->
        <form method="POST" action="community.php" class="add-user">
    <h3>Add New User</h3>
    
    <input type="text" name="new_username" placeholder="Username" required>
    <br>
    
    <input type="email" name="new_email" placeholder="Email" required>
    <br>
    
    <input type="password" name="new_password" placeholder="Password" required>
    <br>
    
    <select name="new_role" required>
        <option value="user">User</option>
        <option value="admin">Admin</option>
    </select>
    <br>
    
    <button type="submit" name="add_user">Add User</button>
</form>
    </div>
    
    <script>
    // Sidebar navigation
    const navLinks = document.querySelectorAll('.sidebar a');
    const sections = document.querySelectorAll('.section');

    navLinks.forEach(link => {
      link.addEventListener('click', function () {
        // Remove active class from all links and hide all sections
        navLinks.forEach(nav => nav.classList.remove('active'));
        sections.forEach(section => section.classList.remove('active'));

        // Add active class to the clicked link and show the corresponding section
        this.classList.add('active');
        const target = this.getAttribute('href').split('=')[1];
        document.getElementById(target).classList.add('active');
      });
    });
  </script>
  <script src="validation.js"></script>
  <script>
    // Function to filter rows based on search input
    function searchTable() {
      const input = document.getElementById('searchInput');
      const filter = input.value.toLowerCase();
      const table = document.getElementById('userTable');
      const rows = table.getElementsByTagName('tr');

      for (let i = 1; i < rows.length; i++) {
        const usernameCell = rows[i].getElementsByTagName('td')[0];
        const emailCell = rows[i].getElementsByTagName('td')[1];

        if (usernameCell && emailCell) {
          const username = usernameCell.getElementsByTagName('input')[0].value.toLowerCase();
          const email = emailCell.getElementsByTagName('input')[0].value.toLowerCase();

          if (username.includes(filter) || email.includes(filter)) {
            rows[i].style.display = '';
          } else {
            rows[i].style.display = 'none';
          }
        }
      }
    }

    // Function to sort the table
    let sortDirection = true; // true for ascending, false for descending
    function sortTable(columnIndex) {
      const table = document.getElementById('userTable');
      const rows = Array.from(table.getElementsByTagName('tr')).slice(1); // Exclude the header row

      rows.sort((rowA, rowB) => {
        const cellA = rowA.getElementsByTagName('td')[columnIndex].getElementsByTagName('input')[0]?.value || rowA.getElementsByTagName('td')[columnIndex].innerText;
        const cellB = rowB.getElementsByTagName('td')[columnIndex].getElementsByTagName('input')[0]?.value || rowB.getElementsByTagName('td')[columnIndex].innerText;

        if (cellA < cellB) return sortDirection ? -1 : 1;
        if (cellA > cellB) return sortDirection ? 1 : -1;
        return 0;
      });

      // Toggle sort direction
      sortDirection = !sortDirection;

      // Append sorted rows back to the table
      const tbody = table.getElementsByTagName('tbody')[0];
      rows.forEach(row => tbody.appendChild(row));
    }
  </script>
  <script>
    // Toggle Dark Mode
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
