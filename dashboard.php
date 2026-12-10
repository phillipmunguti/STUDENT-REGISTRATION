<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

$studentName = $_SESSION['full_name'] ?? $_SESSION['student_name'] ?? 'Student';
$admNo       = $_SESSION['adm_no'] ?? 'N/A';
$course      = $_SESSION['course'] ?? 'N/A';

include 'header.html';
?>

<style>
  .dash-grid {
    width: 100%;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 36px;
    align-items: center;
  }

  .status-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 5px 12px;
    border-radius: 999px;
    background: rgba(16, 185, 129, 0.16);
    border: 1px solid rgba(16, 185, 129, 0.45);
    color: #6ee7b7;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    margin-bottom: 14px;
  }

  .info-list {
    display: grid;
    gap: 12px;
    margin: 20px 0 24px;
  }

  .info-box {
    background: rgba(30, 41, 59, 0.75);
    border: 1px solid rgba(148, 163, 184, 0.22);
    border-radius: 12px;
    padding: 12px 16px;
  }

  .info-box span {
    display: block;
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--muted);
    margin-bottom: 3px;
  }

  .info-box strong {
    font-size: 1rem;
    color: #ffffff;
  }

  .dash-actions {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .dash-actions a {
    display: block;
    text-align: center;
    text-decoration: none;
  }

  .logout-btn {
    background: linear-gradient(135deg, #dc2626, #ef4444) !important;
    box-shadow: 0 10px 25px rgba(239, 68, 68, 0.3) !important;
  }

  .campus-card {
    position: relative;
    border-radius: 22px;
    overflow: hidden;
    min-height: 400px;
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.6);
    animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.15s both;
  }

  .campus-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }

  .campus-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(7, 11, 20, 0.9) 0%, rgba(7, 11, 20, 0.2) 60%, transparent 100%);
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 32px;
  }

  .campus-overlay h3 {
    font-size: 1.4rem;
    font-weight: 800;
    margin-bottom: 6px;
  }

  .campus-overlay p {
    font-size: 0.92rem;
    color: #cbd5e1;
    line-height: 1.5;
  }

  @media (max-width: 860px) {
    .dash-grid { grid-template-columns: 1fr; }
    .campus-card { min-height: 260px; }
  }
</style>

<div class="dash-grid">
  <div class="glow-border">
    <section class="anim-card">
      <div class="card-glare"></div>

      <span class="status-pill">&#9679; ACTIVE STUDENT</span>
      <h2>Welcome, <?= htmlspecialchars($studentName) ?>!</h2>
      <p class="subtitle">You are logged into the KIPS Technical College student portal.</p>

      <div class="info-list">
        <div class="info-box">
          <span>Admission Number</span>
          <strong><?= htmlspecialchars($admNo) ?></strong>
        </div>
        <div class="info-box">
          <span>Enrolled Course</span>
          <strong><?= htmlspecialchars($course) ?></strong>
        </div>
      </div>

      <div class="dash-actions">
        <a href="list.php" class="anim-btn">View Registered Students</a>
        <a href="logout.php" class="anim-btn logout-btn">Log Out</a>
      </div>
    </section>
  </div>

  <aside class="campus-card">
    <img src="img/campus.jpg" alt="KIPS Technical College" />
    <div class="campus-overlay">
      <span class="status-pill" style="width: fit-content;">DASHBOARD</span>
      <h3>Stay Connected</h3>
      <p>Keep your academic records up to date and track your progress at KIPS Technical College.</p>
    </div>
  </aside>
</div>

<?php include 'footer.html'; ?>
