<!DOCTYPE html>
<html>
<head>
    <title>Registration Form Validation</title>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
        }
        form {
            width: 400px;
        }
        input, select {
            width: 100%;
            padding: 6px;
            margin: 5px 0;
        }
        .error {
            color: red;
            font-size: 14px;
        }
        button {
            padding: 8px 15px;
        }
    </style>

    <script>
        $(document).ready(function () {

            $("#registerForm").submit(function (e) {
                e.preventDefault();
                $(".error").remove();

                let valid = true;

                let name = $("#name").val();
                let address = $("#address").val();
                let username = $("#username").val();
                let email = $("#email").val();
                let password = $("#password").val();
                let phone = $("#phone").val();
                let gender = $("input[name='gender']:checked").val();
                let course = $("#course").val();

                // Name validation
                if (name === "" || /\d/.test(name)) {
                    $("#name").after("<div class='error'>Name must not be empty and contain only letters.</div>");
                    valid = false;
                }

                // Username validation
                if (username === "" || !/^[a-zA-Z0-9_]+$/.test(username)) {
                    $("#username").after("<div class='error'>Username must not be empty and contain only letters, numbers or underscore.</div>");
                    valid = false;
                }

                // Phone validation
                if (!/^(98|97|96)[0-9]{8}$/.test(phone)) {
                    $("#phone").after("<div class='error'>Phone must start with 98, 97 or 96 and contain 10 digits.</div>");
                    valid = false;
                }

                // Gender validation
                if (!gender) {
                    $("#genderError").after("<div class='error'>Please select gender.</div>");
                    valid = false;
                }

                // Address validation
                if (address === "") {
                    $("#address").after("<div class='error'>Address must not be empty.</div>");
                    valid = false;
                }

                // Email validation
                if (email === "" || !email.includes("@")) {
                    $("#email").after("<div class='error'>Enter a valid email.</div>");
                    valid = false;
                }

                // Password validation
                let passwordPattern = /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W]).{8,}$/;
                if (!passwordPattern.test(password)) {
                    $("#password").after("<div class='error'>Password must be 8+ chars with upper, lower, digit & special char.</div>");
                    valid = false;
                }

                // Course validation
                if (course === "") {
                    $("#course").after("<div class='error'>Please select a course.</div>");
                    valid = false;
                }

                if (valid) {
                    alert("Registration Successful!");
                }
            });
        });
    </script>
</head>

<body>

<h2>Registration Form</h2>

<form id="registerForm">

    Name:
    <input type="text" id="name">

    Address:
    <input type="text" id="address">

    Username:
    <input type="text" id="username">

    Email:
    <input type="text" id="email">

    Password:
    <input type="password" id="password">

    Website:
    <input type="text" id="website">

    Phone:
    <input type="text" id="phone">

    Gender:
    <span id="genderError"></span><br>
    <input type="radio" name="gender" value="Male"> Male
    <input type="radio" name="gender" value="Female"> Female
    <br><br>

    Course:
    <select id="course">
        <option value="">-- Select Course --</option>
        <option value="BCA">BCA</option>
        <option value="BIT">BIT</option>
        <option value="CSIT">CSIT</option>
    </select>
    <br><br>

    <button type="submit">Register</button>

</form>

</body>
</html>
