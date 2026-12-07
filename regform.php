<?php
if (isset($_POST['register'])) {
    extract($_POST);
    $msg = (!$name || !$email || !$pass || !$cpass || !$phone) ? 'All fields are required' :
           (!filter_var($email, FILTER_VALIDATE_EMAIL) ? 'Enter valid email' :
           (strlen($pass) <= 6 ? 'Password must have more than 6 characters' :
           ($pass != $cpass ? 'Passwords do not match' :
           (!preg_match("/^\d{10}$/", $phone) ? 'Enter valid phone number' : 'Registration Successful!'))));
    echo "<script>alert('$msg');</script>";
}
?>
<html>
<head><title>Registration Form</title>
<style>
body { background: purple; text-align: center; font-family: Arial; }
form { background: white; width: 300px; margin: 50px auto; padding: 20px; border-radius: 10px; }
h2 { color: purple; }
input { padding: 8px; margin: 8px; border: 1px solid gray; border-radius: 5px; }
.warning { color: red; font-size: 12px; }
input[type="submit"] { background: purple; color: white; cursor: pointer; }
</style>
</head>
<body>
<form method="POST" onsubmit="return validate()">
<h2>Registration Form</h2>
<input type="text" id="name" name="name" placeholder="Name" onblur="check('name')"><br>
<span class="warning" id="nameWarning"></span><br>
<input type="text" id="email" name="email" placeholder="Email" onblur="check('email')"><br>
<span class="warning" id="emailWarning"></span><br>
<input type="password" id="pass" name="pass" placeholder="Password" onblur="check('pass')"><br>
<span class="warning" id="passWarning"></span><br>
<input type="password" id="cpass" name="cpass" placeholder="Confirm Password" onblur="check('cpass')"><br>
<span class="warning" id="cpassWarning"></span><br>
<input type="text" id="phone" name="phone" placeholder="Phone Number" onblur="check('phone')"><br>
<span class="warning" id="phoneWarning"></span><br>
<input type="submit" name="register" value="Register">
</form>

<script>
const rules = {
    name: v => v.trim() == "" ? "Name is required" : "",
    email: v => !/^[\w.%+-]+@[\w.-]+\.[a-zA-Z]{2,}$/.test(v) ? "Enter valid email address" : "",
    pass: v => v.length <= 6 ? "Password must have more than 6 characters" : "",
    cpass: v => v == "" ? "Confirm password is required" : v != pass.value ? "Passwords do not match" : "",
    phone: v => !/^\d{10}$/.test(v) ? "Enter valid 10 digit phone number" : ""
};
const check = id => document.getElementById(id + "Warning").innerHTML = rules[id](document.getElementById(id).value);
const validate = () => Object.keys(rules).every(id => (check(id), !document.getElementById(id + "Warning").innerHTML));
</script>
</body>
</html>
