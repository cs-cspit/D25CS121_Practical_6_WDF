<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = htmlspecialchars(trim($_POST['password']));

    if (!empty($name) && filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($password)) {

        $data = "Name: $name | Email: $email | Password: $password\n";
        file_put_contents("registrations.txt", $data, FILE_APPEND);

        echo "<h2>✅ Registration Successful!</h2>";
        echo "<p>Thank you, <b>$name</b>. Your details have been recorded.</p>";
        echo "<a href='register.html'>Go Back</a>";

    } else {
        echo "<h2>❌ Registration Failed!</h2>";
        echo "<p>Invalid input provided. Please try again.</p>";
        echo "<a href='register.html'>Go Back</a>";
    }

} else {
    // If accessed directly without form submit
    echo "<h2>⚠️ Access Denied!</h2>";
}
?>
