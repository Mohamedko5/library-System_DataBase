<?php
include 'db.php';

$message = "";

if (isset($_POST['return_book'])) {
    $loan_id = $_POST['loan_id'];
    $return_date = date('Y-m-d');

    $loan_query = mysqli_query($conn, "
        SELECT loans.due_date, loan_detail.book_id
        FROM loans
        JOIN loan_detail ON loans.loan_id = loan_detail.loan_id
        WHERE loans.loan_id = $loan_id
    ");

    $loan = mysqli_fetch_assoc($loan_query);

    if ($loan) {
        $book_id = $loan['book_id'];
        $due_date = $loan['due_date'];

        mysqli_query($conn, "
            UPDATE loans
            SET return_date = '$return_date', status = 'Returned'
            WHERE loan_id = $loan_id
        ");

        mysqli_query($conn, "
            UPDATE books
            SET available_copies = available_copies + 1
            WHERE book_id = $book_id
        ");

        if ($return_date > $due_date) {
            $days_late = (strtotime($return_date) - strtotime($due_date)) / (60 * 60 * 24);
            $fine_amount = $days_late * 1.00;

            mysqli_query($conn, "
                INSERT INTO fines (loan_id, amount, status)
                VALUES ($loan_id, $fine_amount, 'Unpaid')
            ");

            $message = "Book returned late. Fine amount: RM " . number_format($fine_amount, 2);
        } else {
            $message = "Book returned successfully. No fine.";
        }
    } else {
        $message = "Invalid loan record.";
    }
}

$active_loans = mysqli_query($conn, "
    SELECT loans.loan_id, members.full_name, books.title, loans.due_date
    FROM loans
    JOIN members ON loans.member_id = members.member_id
    JOIN loan_detail ON loans.loan_id = loan_detail.loan_id
    JOIN books ON loan_detail.book_id = books.book_id
    WHERE loans.status = 'Borrowed'
    ORDER BY loans.loan_id DESC
");

$fines = mysqli_query($conn, "
    SELECT fines.fine_id, members.full_name, books.title, fines.amount, fines.status
    FROM fines
    JOIN loans ON fines.loan_id = loans.loan_id
    JOIN members ON loans.member_id = members.member_id
    JOIN loan_detail ON loans.loan_id = loan_detail.loan_id
    JOIN books ON loan_detail.book_id = books.book_id
    ORDER BY fines.fine_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Return Book</title>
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
    <h2 class="page-title">Return Book</h2>

    <?php if ($message != "") { ?>
        <div class="alert alert-info"><?= $message; ?></div>
    <?php } ?>

    <form method="POST" class="form-card">
        <div class="mb-3">
            <label>Select Borrowing Record</label>
            <select name="loan_id" class="form-control" required>
                <option value="">Select Borrowing Record</option>
                <?php while($loan = mysqli_fetch_assoc($active_loans)) { ?>
                    <option value="<?= $loan['loan_id']; ?>">
                        Loan ID: <?= $loan['loan_id']; ?> -
                        <?= $loan['full_name']; ?> -
                        <?= $loan['title']; ?> -
                        Due: <?= $loan['due_date']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <button type="submit" name="return_book" class="btn-custom-primary">Return Book</button>
    </form>

    <div class="table-card">
        <h4>Fine Records</h4>
        <table class="table table-bordered table-striped mt-3">
            <tr>
                <th>Fine ID</th>
                <th>Member</th>
                <th>Book</th>
                <th>Amount</th>
                <th>Status</th>
            </tr>

            <?php while($fine = mysqli_fetch_assoc($fines)) { ?>
                <tr>
                    <td><?= $fine['fine_id']; ?></td>
                    <td><?= $fine['full_name']; ?></td>
                    <td><?= $fine['title']; ?></td>
                    <td>RM <?= number_format($fine['amount'], 2); ?></td>
                    <td>
                        <?php if ($fine['status'] == 'Paid') { ?>
                            <span class="status-badge status-returned">Paid</span>
                        <?php } else { ?>
                            <span class="status-badge status-overdue">Unpaid</span>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>

</body>
</html>