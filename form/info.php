<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <title>Income Table</title>
</head>
<body>
  <div class="container pt-5">
    <table class="table table-bordered text-center align-middle">
      <thead class="table-dark">
        <tr>
          <th>Name</th>
          <th>Gender</th>
          <th>Email</th>
          <th>Position</th>
          <th>Salary</th>
          <th>Bonus by Gender (%)</th>
          <th>Bonus by Position (%)</th>
          <th>Bonus by Salary (%)</th>
          <th>Total Income</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if (isset($_POST['btnSubmit'])) {
            $name     = $_POST['name'];
            $email    = $_POST['email'];
            $salary   = $_POST['salary'];
            $position = $_POST['position'];
            $gender   = $_POST['gender'];

            // Bonus by salary
            $b_salary = ($salary <= 300) ? 15 : 5;

            // Bonus by position
            if ($position == 'it-support') {
                $b_position = 20;
                $msg = 'IT SUPPORT';
            } elseif ($position == 'account') {
                $b_position = 10;
                $msg = 'ACCOUNTANT';
            } elseif ($position == 'office') {
                $b_position = 5;
                $msg = 'OFFICE';
            } else {
                $b_position = 0;
                $msg = 'OTHER';
            }

            // Bonus by gender
            if ($gender == 'Female') {
                $b_gender = 10;
            } elseif ($gender == 'Male') {
                $b_gender = 5;
            } else {
                $b_gender = 0;
            }

            // Total income calculation
            $income = $salary +
                      ($b_salary * $salary / 100) +
                      ($b_position * $salary / 100) +
                      ($b_gender * $salary / 100);
        ?>
        <tr>
          <td><?= htmlspecialchars($name) ?></td>
          <td><?= htmlspecialchars($gender) ?></td>
          <td><?= htmlspecialchars($email) ?></td>
          <td><?= htmlspecialchars($msg) ?></td>
          <td><?= number_format($salary, 2) ?></td>
          <td><?= $b_gender ?>%</td>
          <td><?= $b_position ?>%</td>
          <td><?= $b_salary ?>%</td>
          <td class="fw-bold text-success">$<?= number_format($income, 2) ?></td>
        </tr>
        <?php  }?>
      </tbody>
    </table>
  </div>
</body>
</html>
