
<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.html");
    exit;
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$dob = $_POST["dob"] ?? "";
$gender = $_POST["gender"] ?? "";
$course = $_POST["course"] ?? "";
$address = trim($_POST["address"] ?? "");

if (
    $name === "" || $email === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match("/^[0-9]{10}$/", $phone) ||
    !DateTime::createFromFormat("Y-m-d", $dob) ||
    $gender === "" || $course === "" || $address === ""
) {
    die("Invalid information. Please go back and check your form.");
}

$stmt = $conn->prepare(
    "INSERT INTO students
    (name, email, phone, dob, gender, course, address)
    VALUES (?, ?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "sssssss",
    $name, $email, $phone, $dob,
    $gender, $course, $address
);

if ($stmt->execute()) {
    $success = true;
} else {
    die("Registration failed: " . htmlspecialchars($stmt->error));
}

function safe($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Registration Successful!</h2>
    <h3>Student Details</h3>

    <table border="1" cellpadding="10" width="100%">
        <tr>
            <th>Name</th>
            <td><?php echo safe($name); ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?php echo safe($email); ?></td>
        </tr>
        <tr>
            <th>Phone</th>
            <td><?php echo safe($phone); ?></td>
        </tr>
        <tr>
            <th>Date of Birth</th>
            <td><?php echo safe($dob); ?></td>
        </tr>
        <tr>
            <th>Gender</th>
            <td><?php echo safe($gender); ?></td>
        </tr>
        <tr>
            <th>Course</th>
            <td><?php echo safe($course); ?></td>
        </tr>
        <tr>
            <th>Address</th>
            <td><?php echo nl2br(safe($address)); ?></td>
        </tr>
    </table>

    <p>Student details saved successfully in MySQL!</p>

    <button onclick="window.location.href='index.html'">
        Back to Registration
    </button>

</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
