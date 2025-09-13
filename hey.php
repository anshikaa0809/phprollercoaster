<html>
<head>
<title>roller coster permission</title>
</head>
<body bgcolor=powderblue align=center><h1>LET ME TELL IF YOU'RE ALLOWED</h1>
<form method="POST" action="">
<label>age:</label><br>
<input type="number" name="age" required><br>
<button type="submit">Submit</button>
</form>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $age = (int)$_POST['age'];

        echo "<table border='2' align='center' cellspacing='10' bordercolor='blue'>";

        if ($age < 13 || $age > 35) {
            echo "<tr><td><h3 style='font-family:cursive; color:red; text-align:center;'> You're not allowed</h3></td></tr>";
        } else {
            echo "<tr><td><h3 style='font-family:cursive; color:green; text-align:center;'>You're allowed. ENJOY!</h3></td></tr>";
        }

        echo "</table>";
}
?>
</body>
</html>
