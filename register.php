<?php
include("header.php");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - E-commerce</title>
    <style>
        .reg-body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            margin-top: 50px;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .register-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 400px;
        }
        .register-form {
            max-width: 100%;
            margin: 0 auto;
            margin-right: 20px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="tel"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            margin-top: 5px;
        }

        select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url('down-arrow.png');
            background-repeat: no-repeat;
            background-position: right center;
            padding-right: 30px;
            cursor: pointer;
            width: 105%;
        }

        textarea {
            resize: vertical;
        }

        button {
            background-color: #13416e;
            color: white;
            padding: 12px 20px;
            border: none;
            cursor: pointer;
            width: 50%;
            font-size: 16px;
            border-radius: 4px;
            margin-left: 105px;
        }

        button:hover {
            background-color: #16508a;
        }

        .login-link {
            color: rgb(125, 125, 255);
            text-decoration: none;
            font-weight: bold;
        }

        .login-link:hover {
            text-decoration: underline;
        }

    </style>
</head>

<body>
<div class="reg-body">
    <div class="register-container">
        <form class="register-form" action="register-data.php" method="post">
            <h2>Create an Account</h2>
            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
                <span class="error" id="email-error"></span>
            </div>
            <div class="form-group">
                <label for="contact">Contact Number:</label>
                <input type="tel" id="contact" name="contact" required oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)">
                <span class="error" id="contact-error"></span>
            </div>
            <div class="form-group">
                <label for="gender">Gender:</label>
                <select id="gender" name="gender" required>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="form-group">
                <label for="address">Address:</label>
                <textarea id="address" name="address" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <input type="checkbox" id="showPassword" onclick="togglePasswordVisibility()"> Show Password
            </div>
            <button type="submit">Register</button><br><br>
            <div align="center">Already Have an Account ? <a href="login.php" class="login-link">Login</a></div>
        </form>
    </div>
</div>
    <script>
        function validateForm() {
            var emailInput = document.getElementById("email");
            var contactInput = document.getElementById("contact");
            var emailError = document.getElementById("email-error");
            var contactError = document.getElementById("contact-error");
            var emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
            var contactPattern = /^\d{10}$/;

            if (!emailPattern.test(emailInput.value)) {
                emailError.textContent = "not found.";
                return false;
            } else {
                emailError.textContent = "";
            }

            if (!contactPattern.test(contactInput.value)) {
                contactError.textContent = "Please enter a 10-digit contact number.";
                return false;
            } else {
                contactError.textContent = "";
            }
            return true;
        }
        function togglePasswordVisibility() {
            var passwordInput = document.getElementById("password");
            var showPasswordCheckbox = document.getElementById("showPassword");

            if (showPasswordCheckbox.checked) {
                passwordInput.type = "text";
            } else {
                passwordInput.type = "password";
            }
        }
    </script>
</body>
</html>


<?php
    include("footer.php");
?>