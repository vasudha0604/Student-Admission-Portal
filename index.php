
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Admission Portal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand fw-bold">STUDENT ADMISSION PORTAL</span>
        <a href="students.php" class="btn btn-light">View Students</a>
    </div>
</nav>

<div class="container my-5">
    <div class="form-container">

        <h2 class="text-center mb-2">Student Registration Form</h2>
        <p class="text-center text-muted mb-4">
            Fill in your details to apply for admission.
        </p>

        <form action="submit.php" method="POST" enctype="multipart/form-data">

            <h5 class="section-title">Personal Information</h5>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Full Name</label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Date of Birth</label>
                    <input type="date" name="dob" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="">Select Gender</option>
                        <option>Male</option>
                        <option>Female</option>
                        <option>Other</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" class="form-control" maxlength="10" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Address</label>
                    <textarea name="address" class="form-control" rows="2" required></textarea>
                </div>
            </div>

            <h5 class="section-title mt-3">Academic Information</h5>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Previous Qualification</label>
                    <select name="qualification" class="form-select" required>
                        <option value="">Select Qualification</option>
                        <option>10th</option>
                        <option>12th / PUC</option>
                        <option>Diploma</option>
                        <option>Other</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Percentage</label>
                    <input type="number" name="percentage" class="form-control"
                           min="0" max="100" step="0.01" required>
                </div>

                <div class="col-md-12 mb-3">
                    <label>Course Applying For</label>
                    <select name="course" class="form-select" required>
                        <option value="">Select Course</option>
                        <option>BCA</option>
                        <option>BBA</option>
                        <option>B.Com</option>
                        <option>B.Sc</option>
                        <option>B.Tech</option>
                    </select>
                </div>
            </div>

            <h5 class="section-title mt-3">Additional Information</h5>

            <label class="mb-2">Hobbies / Interests</label>

            <div class="row mb-3">
                <div class="col-md-3">
                    <input type="checkbox" name="hobbies[]" value="Reading"> Reading
                </div>
                <div class="col-md-3">
                    <input type="checkbox" name="hobbies[]" value="Sports"> Sports
                </div>
                <div class="col-md-3">
                    <input type="checkbox" name="hobbies[]" value="Music"> Music
                </div>
                <div class="col-md-3">
                    <input type="checkbox" name="hobbies[]" value="Dancing"> Dancing
                </div>
            </div>

            <div class="mb-4">
                <label>Upload Previous Academic Document (PDF)</label>
                <input type="file" name="document" class="form-control"
                       accept=".pdf,application/pdf" required>
            </div>

            <div class="form-check mb-4">
                <input type="checkbox" class="form-check-input"
                       name="declaration" value="yes" required>
                <label class="form-check-label">
                    I declare that the information provided is correct.
                </label>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Submit Application
            </button>

        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>

</body>
</html>
