<?php
include 'db.php';

$message = "";

if (isset($_POST['borrow_book'])) {
    $member_id = $_POST['member_id'];
    $book_id = $_POST['book_id'];
    $loan_date = date('Y-m-d');
    $due_date = date('Y-m-d', strtotime('+14 days'));

    $book_check = mysqli_query($conn, "SELECT available_copies FROM books WHERE book_id = $book_id");
    $book = mysqli_fetch_assoc($book_check);

    if ($book && $book['available_copies'] > 0) {
        mysqli_query($conn, "
            INSERT INTO loans (member_id, librarian_id, loan_date, due_date, status)
            VALUES ($member_id, 1, '$loan_date', '$due_date', 'Borrowed')
        ");

        $loan_id = mysqli_insert_id($conn);

        mysqli_query($conn, "
            INSERT INTO loan_detail (loan_id, book_id)
            VALUES ($loan_id, $book_id)
        ");

        mysqli_query($conn, "
            UPDATE books 
            SET available_copies = available_copies - 1 
            WHERE book_id = $book_id
        ");

        $message = "Book borrowed successfully.";
    } else {
        $message = "This book is not available.";
    }
}

$members = mysqli_query($conn, "SELECT * FROM members ORDER BY full_name ASC");
$books = mysqli_query($conn, "SELECT * FROM books ORDER BY title ASC");

$loans = mysqli_query($conn, "
    SELECT loans.loan_id, members.full_name, books.title, loans.loan_date, loans.due_date, loans.status
    FROM loans
    JOIN members ON loans.member_id = members.member_id
    JOIN loan_detail ON loans.loan_id = loan_detail.loan_id
    JOIN books ON loan_detail.book_id = books.book_id
    ORDER BY loans.loan_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Borrow Book</title>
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
    <h2 class="page-title">Borrow Book</h2>

    <?php if ($message != "") { ?>
        <div class="alert alert-info"><?= $message; ?></div>
    <?php } ?>

    <form method="POST" class="form-card">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Select Member</label>
                <select name="member_id" class="form-control" required>
                    <option value="">Select Member</option>
                    <?php while($member = mysqli_fetch_assoc($members)) { ?>
                        <option value="<?= $member['member_id']; ?>">
                            <?= $member['full_name']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Select Book</label>
                <select name="book_id" class="form-control" required>
                    <option value="">Select Book</option>
                    <?php while($book = mysqli_fetch_assoc($books)) { ?>
                        <option value="<?= $book['book_id']; ?>">
                            <?= $book['title']; ?> - Available: <?= $book['available_copies']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <button type="submit" name="borrow_book" class="btn-custom-primary">Borrow Book</button>
    </form>

    <div class="table-card">
        <h4>Borrowing Records</h4>
        <table class="table table-bordered table-striped mt-3">
            <tr>
                <th>Loan ID</th>
                <th>Member</th>
                <th>Book</th>
                <th>Loan Date</th>
                <th>Due Date</th>
                <th>Status</th>
            </tr>

            <?php while($loan = mysqli_fetch_assoc($loans)) { ?>
                <tr>
                    <td><?= $loan['loan_id']; ?></td>
                    <td><?= $loan['full_name']; ?></td>
                    <td><?= $loan['title']; ?></td>
                    <td><?= $loan['loan_date']; ?></td>
                    <td><?= $loan['due_date']; ?></td>
                    <td>
                        <?php if ($loan['status'] == 'Borrowed') { ?>
                            <span class="status-badge status-borrowed">Borrowed</span>
                        <?php } elseif ($loan['status'] == 'Returned') { ?>
                            <span class="status-badge status-returned">Returned</span>
                        <?php } else { ?>
                            <span class="status-badge status-overdue">Overdue</span>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>

</body>
</html>