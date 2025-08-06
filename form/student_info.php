<?php
// student_info.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Student Report</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>

<div class="container pt-5">
  <h2 class="text-center mb-4">Student Result</h2>
  <table class="table table-bordered text-center">
    <thead class="table-dark">
      <tr>
        <th>STUDENT ID</th>
        <th>NAME</th>
        <th>GENDER</th>
        <th>MATH</th>
        <th>SCIENCE</th>
        <th>ENGLISH</th>
        <th>TOTAL</th>
        <th>AVERAGE</th>
        <th>GRADE</th>
        <th>RESULT</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if ($_SERVER['REQUEST_METHOD'] === 'POST') {
          $student_id = $_POST['student_id'];
          $name       = $_POST['name'];
          $gender     = $_POST['gender'];
          $math       = (float)$_POST['math'];
          $science    = (float)$_POST['science'];
          $english    = (float)$_POST['english'];

          $total   = $math + $science + $english;
          $average = $total / 3;

          // Grade calculation
          if ($average >= 90) {
              $grade = "A";
          } elseif ($average >= 80) {
              $grade = "B";
          } elseif ($average >= 70) {
              $grade = "C";
          } elseif ($average >= 60) {
              $grade = "D";
          } else {
              $grade = "F";
          }

          $result = ($average >= 50) ? "Pass" : "Fail";
      ?>
      <tr>
        <td><?= htmlspecialchars($student_id) ?></td>
        <td><?= htmlspecialchars($name) ?></td>
        <td><?= htmlspecialchars($gender) ?></td>
        <td><?= $math ?></td>
        <td><?= $science ?></td>
        <td><?= $english ?></td>
        <td><?= $total ?></td>
        <td><?= number_format($average, 2) ?></td>
        <td><?= $grade ?></td>
        <td class="<?= $result === 'Pass' ? 'text-success' : 'text-danger' ?>"><?= $result ?></td>
      </tr>
      <?php } else { ?>
      <tr><td colspan="10">No data submitted.</td></tr>
      <?php } ?>
    </tbody>
  </table>
</div>

</body>
</html>
