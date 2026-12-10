<?php
require_once 'db.php';
$result = mysqli_query($conn, "SELECT id, full_name, email FROM students ORDER BY id DESC");
include 'header.html';
?>

<div style="width: 100%; max-width: 860px; background: #fff; border: 1px solid var(--border); border-top: 5px solid var(--kips-green); border-radius: 16px; padding: 32px; box-shadow: 0 18px 40px rgba(17, 24, 39, 0.08);">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
    <div>
      <h1 style="font-size: 1.5rem; margin-bottom: 4px;">Registered Students</h1>
      <p style="color: var(--muted); font-size: 0.9rem;">KIPS Technical College Student Directory</p>
    </div>
    <a href="register.php" class="submit-btn" style="width: auto; margin-top: 0;">+ Add Student</a>
  </div>

  <div style="overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.95rem;">
      <thead>
        <tr style="background: #f2f8f5; border-bottom: 2px solid var(--kips-green);">
          <th style="padding: 12px;">ID</th>
          <th style="padding: 12px;">Full Name</th>
          <th style="padding: 12px;">Email Address</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr style="border-bottom: 1px solid var(--border);">
            <td style="padding: 12px; font-weight: 600; color: var(--kips-magenta);">#<?= (int)$row['id'] ?></td>
            <td style="padding: 12px;"><?= htmlspecialchars($row['full_name']) ?></td>
            <td style="padding: 12px; color: var(--muted);"><?= htmlspecialchars($row['email']) ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'footer.html'; ?>
