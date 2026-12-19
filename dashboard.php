
<?php
require_once "includes/auth.php";

requireLogin();

$username = $_SESSION["username"];
$role = $_SESSION["role_id"];
?>

<html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Δημοτική Βιβλιοθήκη </title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <h1>Δημοτική Βιβλιοθήκη </h1>

        <nav>
            <a href="index.php">Αρχική</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Αποσύνδεση</a>
        </nav>
    </header>

    <main class="dashboard">

        <h2>
            Καλώς ήρθες, <?php echo htmlspecialchars($username); ?>!
        </h2>

        <?php if ($role == 1) { ?>

            <p>Ρόλος: Μέλος</p>

            <div class="dashboard-menu">

                <a href="member/books.php">
                    Αναζήτηση βιβλίων
                </a>

                <a href="member/reservations.php">
                    Οι κρατήσεις μου
                </a>

                <a href="member/loans.php">
                    Οι δανεισμοί μου
                </a>

            </div>

        <?php } elseif ($role == 2) { ?>

            <p>Ρόλος: Βιβλιοθηκονόμος</p>

            <div class="dashboard-menu">

                <a href="librarian/books.php">
                    Διαχείριση βιβλίων
                </a>

                <a href="librarian/reservations.php">
                    Διαχείριση κρατήσεων
                </a>

                <a href="librarian/loans.php">
                    Διαχείριση δανεισμών
                </a>

                <a href="librarian/users.php">
                    Διαχείριση χρηστών
                </a>

            </div>

        <?php } ?>

    </main>

    <footer>
        <p>© 2026 Δημοτική Βιβλιοθήκη </p>
    </footer>

</body>
</html>
