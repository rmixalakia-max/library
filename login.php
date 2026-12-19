
<?php
session_start();
require_once "includes/db.php";

$message = "";

// Check login form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password == "") {

        $message = "Παρακαλώ συμπληρώστε σωστά τα στοιχεία σας.";

    } else {

        // Find user by email
        $stmt = $conn->prepare(
            "SELECT user_id, username, password, role_id
             FROM users WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // Verify password
        if ($user && password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            // Save user details in session
            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role_id"] = $user["role_id"];

            $stmt->close();

            header("Location: dashboard.php");
            exit();

        } else {

            $message = "Λανθασμένο email ή κωδικός πρόσβασης.";
        }

        $stmt->close();
    }
}
?>

<html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Σύνδεση - Δημοτική Βιβλιοθήκη </title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <h1>Δημοτική Βιβλιοθήκη </h1>

        <nav>
            <a href="index.php">Αρχική</a>
            <a href="login.php">Σύνδεση</a>
            <a href="register.php">Εγγραφή</a>
        </nav>
    </header>

    <main>

        <section class="form-container">

            <h2>Σύνδεση χρήστη</h2>

            <?php if ($message != "") { ?>

                <p class="error">
                    <?php echo htmlspecialchars($message); ?>
                </p>

            <?php } ?>

            <form method="POST" action="login.php">

                <label for="email">Email</label>
                <input type="email" id="email"
                       name="email" required>

                <label for="password">Κωδικός πρόσβασης</label>
                <input type="password" id="password"
                       name="password" required>

                <button type="submit">Σύνδεση</button>

            </form>

            <p>
                Δεν έχετε λογαριασμό;
                <a href="register.php">Εγγραφείτε εδώ</a>
            </p>

        </section>

    </main>

    <footer>
        <p>© 2026 Δημοτική Βιβλιοθήκη </p>
    </footer>

</body>
</html>
