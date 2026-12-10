<?php
session_start();
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email  = trim($_POST['email'] ?? '');
    $adm_no = trim($_POST['adm_no'] ?? '');

    if ($email === '' || $adm_no === '') {
        $error = 'Please enter both your email address and admission number.';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, full_name, email, adm_no, course FROM students WHERE email = ? AND adm_no = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "ss", $email, $adm_no);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($student = mysqli_fetch_assoc($result)) {
            $_SESSION['student_id'] = $student['id'];
            $_SESSION['full_name']  = $student['full_name'];
            $_SESSION['adm_no']     = $student['adm_no'];
            $_SESSION['course']     = $student['course'];

            header("Location: dashboard.php");
            exit;
        } else {
            $error = 'Invalid email address or admission number.';
        }

        mysqli_stmt_close($stmt);
    }
}

include 'header.html';
?>

<div class="glow-border">
  <section class="anim-card">
    <div class="card-glare"></div>
    <div class="progress-track"><div class="progress-fill"></div></div>

    <h2>Student Login</h2>
    <p class="subtitle">Sign in with your email and admission number.</p>

    <?php if ($error !== ''): ?>
      <div style="background: rgba(239, 68, 68, 0.16); color: #fca5a5; border: 1px solid rgba(239, 68, 68, 0.45); padding: 11px 14px; border-radius: 10px; font-size: 0.875rem; margin-bottom: 18px;">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form action="login.php" method="post">
      <div class="float-group">
        <input
          type="email"
          id="email"
          name="email"
          placeholder=" "
          value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
          required
        />
        <label for="email">E-mail Address</label>
      </div>

      <div class="float-group">
        <input type="text" id="adm_no" name="adm_no" placeholder=" " required />
        <label for="adm_no">Admission Number</label>
      </div>

      <button type="submit" class="anim-btn">Log In &rarr;</button>
    </form>

    <p class="card-footer">
      New student? <a href="index.php">Register here</a>
    </p>
  </section>
</div>

<?php include 'footer.html'; ?>
