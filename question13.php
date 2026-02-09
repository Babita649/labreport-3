<?php
// Handle AJAX request
if (isset($_GET['ajax'])) {

    // Simulated database usernames
    $users = ["babita", "iris", "admin", "bcauser", "student333"];

    $username = $_GET['username'] ?? '';

    if (in_array($username, $users)) {
        echo "<span style='color:green;'>Username available</span>";
    } else {
        echo "<span style='color:red;'>Username not found</span>";
    }
    exit; // stop further page output for AJAX
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Password Reset - AJAX</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }
        #result {
            margin-top: 5px;
            font-weight: bold;
        }
    </style>

    <script>
        function checkUsername() {
            var username = document.getElementById("username").value;

            if (username === "") {
                document.getElementById("result").innerHTML = "";
                return;
            }

            var xhr = new XMLHttpRequest();
            xhr.open("GET", "?ajax=true&username=" + encodeURIComponent(username), true);

            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    document.getElementById("result").innerHTML = xhr.responseText;
                }
            };

            xhr.send();
        }
    </script>
</head>

<body>

<h2>Password Reset</h2>

Enter Username:
<input type="text" id="username" onkeyup="checkUsername()">

<div id="result"></div>

</body>
</html>
