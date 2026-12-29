
<?php
include "db.php";

$result = $conn->query("SELECT * FROM students ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Students</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand fw-bold">REGISTERED STUDENTS</span>
        <a href="index.php" class="btn btn-light">New Admission</a>
    </div>
</nav>

<div class="container my-5">

    <h2 class="text-center mb-4">Student Records</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">

            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Application No.</th>
                    <th>Name</th>
                    <th>Date of Birth</th>
                    <th>Gender</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Course</th>
                    <th>Qualification</th>
                    <th>Percentage</th>
                    <th>Hobbies</th>
                    <th>Document</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($result && $result->num_rows > 0): ?>

                <?php while ($row = $result->fetch_assoc()): ?>

                    <tr>
                        <td><?php echo htmlspecialchars($row["id"]); ?></td>
                        <td><?php echo htmlspecialchars($row["application_no"]); ?></td>
                        <td><?php echo htmlspecialchars($row["full_name"]); ?></td>
                        <td><?php echo htmlspecialchars($row["dob"]); ?></td>
                        <td><?php echo htmlspecialchars($row["gender"]); ?></td>
                        <td><?php echo htmlspecialchars($row["email"]); ?></td>
                        <td><?php echo htmlspecialchars($row["phone"]); ?></td>
                        <td><?php echo htmlspecialchars($row["course"]); ?></td>
                        <td><?php echo htmlspecialchars($row["qualification"]); ?></td>
                        <td><?php echo htmlspecialchars($row["percentage"]); ?>%</td>

                        <td>
                            <?php
                            $hobbies = json_decode($row["hobbies"], true);
                            echo htmlspecialchars(implode(", ", $hobbies ?? []));
                            ?>
                        </td>

                        <td>
                            <a href="<?php echo 'uploads/' . rawurlencode($row['document_name']); ?>"
                               target="_blank" rel="noopener">
                                View PDF
                            </a>
                        </td>
                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="12" class="text-center">
                        No student records found.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

</body>
</html>

<?php
$conn->close();
?>
