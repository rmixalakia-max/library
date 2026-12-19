
<?php

function showPage($title) {
?>

<html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <header>
        <h1>Δημοτική Βιβλιοθήκη </h1>

        <nav>
            <a href="../index.php">Αρχική</a>
            <a href="../dashboard.php">Dashboard</a>
            <a href="../logout.php">Αποσύνδεση</a>
        </nav>
    </header>

    <main class="dashboard">

        <h2><?php echo htmlspecialchars($title); ?></h2>

        <p>Η λειτουργία θα υλοποιηθεί στο Μέρος Β.</p>

        <a href="../dashboard.php">
            Επιστροφή στο Dashboard
        </a>

    </main>

    <footer>
        <p>© 2026 Δημοτική Βιβλιοθήκη Ρόδου</p>
    </footer>

</body>
</html>

<?php
}
