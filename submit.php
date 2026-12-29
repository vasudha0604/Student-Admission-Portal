
<?php
include "db.php";

function showError($message) {
    echo "<h2>Application Error</h2>";
    echo "<p>" . htmlspecialchars($message) . "</p>";
    echo '<a href="index.php">Go Back</a>';
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$full_name = trim($_POST["full_name"] ?? "");
$dob = $_POST["dob"] ?? "";
$gender = $_POST["gender"] ?? "";
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$address = trim($_POST["address"] ?? "");
$qualification = $_POST["qualification"] ?? "";
$percentage = $_POST["percentage"] ?? "";
$course = $_POST["course"] ?? "";
$hobbies = $_POST["hobbies"] ?? [];

if (
    $full_name === "" || $dob === "" || $gender === "" ||
    $email === "" || $phone === "" || $address === "" ||
    $qualification === "" || $percentage === "" || $course === ""
) {
    showError("Please fill in all required fields.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    showError("Please enter a valid email address.");
}

if (!preg_match("/^[0-9]{10}$/", $phone)) {
    showError("Phone number must contain exactly 10 digits.");
}

if (!is_numeric($percentage) || $percentage < 0 || $percentage > 100) {
    showError("Percentage must be between 0 and 100.");
}

if (!in_array($gender, ["Male", "Female", "Other"], true)) {
    showError("Invalid gender selection.");
}

if (!in_array($qualification, ["10th", "12th / PUC", "Diploma", "Other"], true)) {
    showError("Invalid qualification selection.");
}

if (!in_array($course, ["BCA", "BBA", "B.Com", "B.Sc", "B.Tech"], true)) {
    showError("Invalid course selection.");
}

if (($_POST["declaration"] ?? "") !== "yes") {
    showError("Please accept the declaration.");
}

if (!is_array($hobbies)) {
    showError("Invalid hobbies selection.");
}

$allowedHobbies = ["Reading", "Sports", "Music", "Dancing"];

foreach ($hobbies as $hobby) {
    if (!in_array($hobby, $allowedHobbies, true)) {
        showError("Invalid hobby selection.");
    }
}

$hobbies_json = json_encode($hobbies);

if (!isset($_FILES["document"]) || $_FILES["document"]["error"] !== UPLOAD_ERR_OK) {
    showError("Please upload a valid PDF document.");
}

if ($_FILES["document"]["size"] > 2 * 1024 * 1024) {
    showError("PDF file must be smaller than 2 MB.");
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$fileType = $finfo->file($_FILES["document"]["tmp_name"]);

if ($fileType !== "application/pdf") {
    showError("Only PDF files are allowed.");
}

$uploadDir = __DIR__ . "/uploads/";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$documentName = uniqid("document_", true) . ".pdf";
$uploadPath = $uploadDir . $documentName;

if (!move_uploaded_file($_FILES["document"]["tmp_name"], $uploadPath)) {
    showError("Document upload failed.");
}

$application_no = "ADM" . date("Y") . rand(10000, 99999);

$stmt = $conn->prepare(
    "INSERT INTO students
    (application_no, full_name, dob, gender, email, phone, address,
     course, qualification, percentage, hobbies, document_name)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);

if (!$stmt) {
    unlink($uploadPath);
    showError("Database query preparation failed.");
}

$percentage = (float)$percentage;

$stmt->bind_param(
    "sssssssssdss",
    $application_no,
    $full_name,
    $dob,
    $gender,
    $email,
    $phone,
    $address,
    $course,
    $qualification,
    $percentage,
    $hobbies_json,
    $documentName
);

if (!$stmt->execute()) {
    unlink($uploadPath);
    showError("Could not save application. Please try again.");
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Successful</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container my-5">
    <div class="success-box">
        <h1>Application Submitted Successfully!</h1>
        <p>Your admission application has been saved.</p>

        <h4>Application Number: <?php echo htmlspecialchars($application_no); ?></h4>

        <hr>

        <h5>Submitted Details</h5>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($full_name); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></p>
        <p><strong>Course:</strong> <?php echo htmlspecialchars($course); ?></p>
        <p><strong>Qualification:</strong> <?php echo htmlspecialchars($qualification); ?></p>
        <p><strong>Percentage:</strong> <?php echo htmlspecialchars((string)$percentage); ?>%</p>
        <p><strong>Hobbies:</strong> <?php echo htmlspecialchars(implode(", ", $hobbies)); ?></p>

        <a href="index.php" class="btn btn-primary mt-3">New Application</a>
        <a href="students.php" class="btn btn-success mt-3">View All Students</a>
    </div>
</div>

</body>
</html>
