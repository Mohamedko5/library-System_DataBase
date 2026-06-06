<?php
include 'db.php';

$message = "";

if (isset($_POST['add_book'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $isbn = mysqli_real_escape_string($conn, $_POST['isbn']);
    $category_id = $_POST['category_id'];
    $publisher_id = $_POST['publisher_id'];
    $year = $_POST['publication_year'];
    $total = $_POST['total_copies'];

    $sql = "INSERT INTO books 
            (title, isbn, category_id, publisher_id, publication_year, total_copies, available_copies)
            VALUES 
            ('$title', '$isbn', '$category_id', '$publisher_id', '$year', '$total', '$total')";

    if (mysqli_query($conn, $sql)) {
        $message = "Book added successfully.";
    } else {
        $message = "Error: ISBN may already exist.";
    }
}

$books = mysqli_query($conn, "
    SELECT books.*, categories.category_name, publishers.publisher_name
    FROM books
    LEFT JOIN categories ON books.category_id = categories.category_id
    LEFT JOIN publishers ON books.publisher_id = publishers.publisher_id
    ORDER BY books.book_id DESC
");

$categories = mysqli_query($conn, "SELECT * FROM categories");
$publishers = mysqli_query($conn, "SELECT * FROM publishers");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Books</title>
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
    <a href="index.php" class="btn-back">← Back to Dashboard</a>
    <h2 class="page-title">Manage Books</h2>

    <?php if ($message != "") { ?>
        <div class="alert alert-info"><?= $message; ?></div>
    <?php } ?>

    <form method="POST" class="form-card">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Book Title</label>
                <input type="text" name="title" class="form-control" placeholder="Enter book title" required>
            </div>

            <div class="col-md-3 mb-3">
                <label>ISBN</label>
                <input type="text" name="isbn" class="form-control" placeholder="Enter ISBN" required>
            </div>

            <div class="col-md-2 mb-3">
                <label>Year</label>
                <input type="number" name="publication_year" class="form-control" placeholder="2024" required>
            </div>

            <div class="col-md-3 mb-3">
                <label>Total Copies</label>
                <input type="number" name="total_copies" class="form-control" placeholder="5" min="1" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Category</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Select Category</option>
                    <?php while($cat = mysqli_fetch_assoc($categories)) { ?>
                        <option value="<?= $cat['category_id']; ?>">
                            <?= $cat['category_name']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Publisher</label>
                <select name="publisher_id" class="form-control" required>
                    <option value="">Select Publisher</option>
                    <?php while($pub = mysqli_fetch_assoc($publishers)) { ?>
                        <option value="<?= $pub['publisher_id']; ?>">
                            <?= $pub['publisher_name']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <button type="submit" name="add_book" class="btn-custom-primary">Add Book</button>
    </form>

    <div class="table-card">
        <h4>Book Records</h4>
        <table class="table table-bordered table-striped mt-3">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>ISBN</th>
                <th>Category</th>
                <th>Publisher</th>
                <th>Year</th>
                <th>Total</th>
                <th>Available</th>
            </tr>

            <?php while($book = mysqli_fetch_assoc($books)) { ?>
                <tr>
                    <td><?= $book['book_id']; ?></td>
                    <td><?= $book['title']; ?></td>
                    <td><?= $book['isbn']; ?></td>
                    <td><?= $book['category_name']; ?></td>
                    <td><?= $book['publisher_name']; ?></td>
                    <td><?= $book['publication_year']; ?></td>
                    <td><?= $book['total_copies']; ?></td>
                    <td><?= $book['available_copies']; ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>

</body>
</html>