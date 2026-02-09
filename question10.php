<?php
// Handle AJAX request
if (isset($_POST['ajax'])) {

    $userid = $_POST['userid'] ?? '';
    $password = $_POST['password'] ?? '';

    // Hardcoded credentials
    $valid_userid = "admin";
    $valid_password = "456768";

    if ($userid === $valid_userid && $password === $valid_password) {
        echo "success";
    } else {
        echo "error";
    }
    exit; // stop further execution for AJAX request
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>AJAX Login (Single File)</title>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .success {
            color: green;
        }
        .error {
            color: red;
        }
    </style>

    <script>
        $(document).ready(function () {

            $("#loginForm").submit(function (e) {
                e.preventDefault(); // prevent page reload

                let userid = $("#userid").val();
                let password = $("#password").val();

                $.ajax({
                    url: "", // same file
                    type: "POST",
                    data: {
                        ajax: true,
                        userid: userid,
                        password: password
                    },
                    success: function (response) {
                        if (response === "success") {
                            $("#loginForm").hide();
                            $("#message").html(
                                "<h3 class='success'>Welcome, " + userid + "!</h3>"
                            );
                        } else {
                            $("#message").html(
                                "<p class='error'>Invalid login. Please try again.</p>"
                            );
                        }
                    }
                });
            });

        });
    </script>
</head>

<body>

<h2>Login Form</h2>

<div id="message"></div>

<form id="loginForm">
    User ID:
    <input type="text" id="userid" required><br><br>

    Password:
    <input type="password" id="password" required><br><br>

    <button type="submit">Login</button>
</form>

</body>
</html>
