
function validateRegister() {

    var username = document.getElementById("username").value.trim();
    var email = document.getElementById("email").value.trim();
    var password = document.getElementById("password").value;
    var role = document.getElementById("role").value;
    var code = document.getElementById("code").value.trim();

    if (username.length < 3) {
        alert("Το όνομα χρήστη πρέπει να έχει τουλάχιστον 3 χαρακτήρες.");
        return false;
    }

    if (!document.getElementById("email").validity.valid || email === "") {
        alert("Παρακαλώ εισάγετε ένα έγκυρο email.");
        return false;
    }

    if (password.length < 8) {
        alert("Ο κωδικός πρόσβασης πρέπει να έχει τουλάχιστον 8 χαρακτήρες.");
        return false;
    }

    if (role === "") {
        alert("Παρακαλώ επιλέξτε ρόλο.");
        return false;
    }

    if (code === "") {
        alert("Παρακαλώ εισάγετε τον ειδικό κωδικό εγγραφής.");
        return false;
    }

    return true;
}
