
<?php
require_once "includes/db.php";

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "";
    $code = trim($_POST["code"] ?? "");

 
    if (strlen($username) < 3 || strlen($username) > 50) {
        $message = "Το όνομα χρήστη πρέπει να έχει από 3 έως 50 χαρακτήρες.";
    }

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $message = "Μη έγκυρο email.";
    }

    elseif (strlen($password) < 8 || strlen($password) > 72) {
        $message = "Ο κωδικός πρέπει να έχει από 8 έως 72 bytes.";
    }

    elseif ($role != "1" && $role != "2") {
        $message = "Μη έγκυρος ρόλος.";
    }

    elseif (
        ($role == "1" && $code != "MEMB2026") ||
        ($role == "2" && $code != "LIBR2026")
    ) {
        $message = "Λανθασμένος ειδικός κωδικός εγγραφής.";
    }

    else {

        
        $stmt = $conn->prepare(
            "SELECT user_id FROM users WHERE username = ? OR email = ?"
        );

        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

        $exists = $stmt->num_rows > 0;
        $stmt->close();

        if ($exists) {
            $message = "Το όνομα χρήστη ή το email χρησιμοποιείται ήδη.";
        }

        else {

            
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

           
            $stmt = $conn->prepare(
                "INSERT INTO users (username, email, password, role_id)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssi",
                $username,
                $email,
                $hashedPassword,
                $role
            );

            try {
                if ($stmt->execute()) {
                    $message = "Η εγγραφή ολοκληρώθηκε επιτυχώς!";
                    $success = true;
                } else {
                    $message = "Παρουσιάστηκε σφάλμα κατά την εγγραφή.";
                }
            } catch (mysqli_sql_exception $e) {
                $message = "Δεν ήταν δυνατή η εγγραφή του χρήστη.";
            }

            $stmt->close();
        }
    }
}
?>
<html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Εγγραφή - Δημοτική Βιβλιοθήκη </title>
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

            <h2>Εγγραφή χρήστη</h2>
			<?php if ($message != "") { ?>

    <p class="<?php echo $success ? 'success' : 'error'; ?>">
        <?php echo htmlspecialchars($message); ?>
    </p>

<?php } ?>

            <form method="POST" action="register.php"
      onsubmit="return validateRegister()">

                <label for="username">Όνομα χρήστη</label>
                <input type="text" id="username"
                       name="username" required>

                <label for="email">Email</label>
                <input type="email" id="email"
                       name="email" required>

                <label for="password">Κωδικός πρόσβασης</label>
                <input type="password" id="password"
                       name="password" required>

                <label for="role">Επιλογή ρόλου</label>
                <select id="role" name="role" required>
                    <option value="">Επιλέξτε ρόλο</option>
                    <option value="1">Μέλος</option>
                    <option value="2">Βιβλιοθηκονόμος</option>
                </select>

                <label for="code">Ειδικός κωδικός εγγραφής</label>
                <input type="text" id="code"
                       name="code" required>

                <button type="submit">Εγγραφή</button>

            </form>

            <p>
                Έχετε ήδη λογαριασμό;
                <a href="login.php">Συνδεθείτε εδώ</a>
            </p>

        </section>

    </main>

    <footer>
        <p>© 2026 Δημοτική Βιβλιοθήκη </p>
    </footer>
<script src="js/validation.js"></script>
</body>
</html>
