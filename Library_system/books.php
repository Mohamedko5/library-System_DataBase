<!DOCTYPE html>
<html>
<head>
    <title>Library Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<nav class="main-navbar">
    <div class="navbar-container">
        <a href="index.php" class="logo">Library Management System</a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="books.php">Books</a>
            <a href="members.php">Members</a>
            <a href="borrow.php">Borrow</a>
            <a href="return_book.php">Return</a>
        </div>
    </div>
</nav>

<div class="page-container">

    <section class="hero">
        <h1>Library Management System</h1>
        <p>
            A simple database system for managing books, members, borrowing,
            returning, fines, and library records.
        </p>
    </section>

    <div class="dashboard-grid">

        <a href="books.php" class="dashboard-card">
            <div class="card-icon icon-blue">📚</div>
            <h3>Manage Books</h3>
            <p>Add, view, and manage library book records.</p>
        </a>

        <a href="members.php" class="dashboard-card">
            <div class="card-icon icon-green">👥</div>
            <h3>Manage Members</h3>
            <p>Register and view library members.</p>
        </a>

        <a href="borrow.php" class="dashboard-card">
            <div class="card-icon icon-yellow">📖</div>
            <h3>Borrow Book</h3>
            <p>Record book borrowing transactions.</p>
        </a>

        <a href="return_book.php" class="dashboard-card">
            <div class="card-icon icon-red">↩️</div>
            <h3>Return Book</h3>
            <p>Return books and calculate overdue fines.</p>
        </a>

    </div>

    <div class="footer">
        <p>BIT 20803 Database Project | Library Management System</p>
    </div>

</div>

</body>
</html>