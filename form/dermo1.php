<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap JS (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <title>Staff Information Form</title>
</head>
<body class="container-fluid">
    <main class="container-fluid d-flex justify-content-center align-items-center mt-5" style="height: 100vh;"> 
        <form method="post" action="info.php" class="w-25 p-4 rounded-4 shadow bg-light">
            <div class="text-center mb-3">
                <h4>Staff Information</h4>
                <p class="text-secondary">Fill out information to generate the income</p>
            </div>

            <label class="text-secondary"> Staff Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control mb-2" placeholder="Full Name..." name="name" required>

            <label class="text-secondary"> Staff Email <span class="text-danger">*</span></label>
            <input type="email" class="form-control mb-2" placeholder="Email Address" name="email" required>

            <label class="text-secondary"> Staff Salary <span class="text-danger">*</span></label>
            <input type="number" class="form-control mb-2" placeholder="Salary..." name="salary" required>

            <label class="text-secondary">Position <span class="text-danger">*</span></label>
            <select class="form-select mb-3" name="position" required>
                <option value="">Select Position</option>
                <option value="it-support">IT Support</option>
                <option value="account">Accountant</option>
                <option value="other">Other</option>
            </select>

            <label class="text-secondary mb-2 d-block"> Gender <span class="text-danger">*</span></label>
            <div class="d-flex gap-3 mb-3">
                <div class="form-check">
                    <input type="radio" name="gender" value="Female" class="form-check-input" id="female" required>
                    <label for="female" class="form-check-label">Female</label>
                </div>
                <div class="form-check">
                    <input type="radio" name="gender" value="Male" class="form-check-input" id="male">
                    <label for="male" class="form-check-label">Male</label>
                </div>
                <div class="form-check">
                    <input type="radio" name="gender" value="Other" class="form-check-input" id="other">
                    <label for="other" class="form-check-label">Other</label>
                </div>
            </div>

            <button type="submit" name="btnSubmit" class="btn btn-primary w-100">Submit</button>
        </form>
    </main>
</body>
</html>
