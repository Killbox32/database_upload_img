<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Information & Scores</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <div class="container mt-5 w-50 border rounded-3 p-4 shadow-sm">
    <h2 class="text-center mb-4">Student Information & Score Correction</h2>

    <form action="student_info.php" method="post">
      <!-- Student ID -->
      <div class="mb-3">
        <label for="student_id" class="form-label">Student ID</label>
        <input type="text" id="student_id" name="student_id" class="form-control" required />
      </div>

      <!-- Student Name -->
      <div class="mb-3">
        <label for="name" class="form-label">Student Name</label>
        <input type="text" id="name" name="name" class="form-control" required />
      </div>

      <!-- Gender -->
      <div class="mb-3">
        <label class="form-label d-block">Gender</label>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="gender" id="male" value="Male" required />
          <label class="form-check-label" for="male">Male</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="gender" id="female" value="Female" required />
          <label class="form-check-label" for="female">Female</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="gender" id="other" value="Other" required />
          <label class="form-check-label" for="other">Other</label>
        </div>
      </div>

      <!-- Scores -->
      <div class="mb-3">
        <label class="form-label">Math Score</label>
        <input type="number" name="math" class="form-control" min="0" max="100" required />
      </div>

      <div class="mb-3">
        <label class="form-label">Science Score</label>
        <input type="number" name="science" class="form-control" min="0" max="100" required />
      </div>

      <div class="mb-3">
        <label class="form-label">English Score</label>
        <input type="number" name="english" class="form-control" min="0" max="100" required />
      </div>

      <!-- Submit -->
      <div class="d-grid">
        <button type="submit" class="btn btn-success">Submit</button>
      </div>
    </form>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
