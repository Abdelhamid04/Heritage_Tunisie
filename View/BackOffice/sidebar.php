<?php
// Define active page for highlighting
$activePage = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">
    <h2>Heritage Tunisie</h2>
    <button id="darkModeToggle">Toggle Dark Mode</button>
    <a href="dashboard.php" class="<?= $activePage === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
    <a href="community.php" class="<?= $activePage === 'community.php' ? 'active' : '' ?>">Community Management</a>
    <a href="admin.php" class="<?= $activePage === 'sites.php' ? 'active' : '' ?>">Heritage Sites</a>
    <div class="dropdown">
        <a href="javascript:void(0);" class="dropdown-toggle">Cultural Events</a>
        <div class="dropdown-menu">
            <a href="addEvent.php" class="create-event">➕Create Event</a>
            <a href="EventList.php" class="event-list-btn">📄Event List</a>
            <a href="AddPartenaire.php" class="add-partner-btn">➕Add Partner</a>
            <a href="PartenaireList.php" class="partner-list-btn">📄Partner List</a>
            <a href="AudienceList.php" class="audience-list-btn">👥Event Audience List</a>
        </div>
    </div>
    <a href="back.php" class="<?= $activePage === 'articles.php' ? 'active' : '' ?>">Articles & Resources</a>
    <div class="dropdown">
        <a href="javascript:void(0);" class="dropdown-toggle">Purchases</a>
        <div class="dropdown-menu">
            <a href="produit.php" data-target="liste">📄Product List</a>
            <a href="commande.php" data-target="commande">📄Command List</a>
        </div>
    </div>
</div>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        display: flex;
        min-height: 100vh;
        background-color: #000;
        color: #fff;
    }

    .sidebar {
        width: 250px;
        background-color: #121212;
        display: flex;
        flex-direction: column;
        padding: 20px 0;
    }

    .sidebar h2 {
        text-align: center;
        margin-bottom: 20px;
        font-size: 18px;
        color: #fff;
    }

    .sidebar a {
        color: #fff;
        text-decoration: none;
        padding: 10px 20px;
        border-radius: 5px;
        margin: 5px 10px;
        display: block;
        transition: background-color 0.3s;
    }

    .sidebar a:hover {
        background-color: #333;
    }

    .sidebar a.active {
        background-color: #16a085;
        color: #fff;
    }

    .dropdown-menu {
        display: none;
        background-color: #1a1a1a;
        padding: 10px 0;
        margin-left: 20px;
    }

    .dropdown-menu a {
        margin-left: 20px;
        padding: 10px;
    }

    .dropdown.open .dropdown-menu {
        display: block;
    }
</style>

<script>
    document.querySelectorAll('.dropdown-toggle').forEach(button => {
        button.addEventListener('click', () => {
            const dropdown = button.parentElement;
            dropdown.classList.toggle('open');
        });
    });
</script>
