<?php include 'header.html'; ?>

<style>
  .hero-grid {
    width: 100%;
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 44px;
    align-items: center;
  }

  .hero-text {
    animation: fadeUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
  }

  .hero-badge {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 999px;
    background: rgba(37, 99, 235, 0.25);
    border: 1px solid rgba(96, 165, 250, 0.45);
    color: #93c5fd;
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    margin-bottom: 16px;
  }

  .hero-text h1 {
    font-size: 2.75rem;
    font-weight: 800;
    line-height: 1.15;
    margin-bottom: 16px;
  }

  .hero-text p {
    font-size: 1.05rem;
    color: #cbd5e1;
    line-height: 1.65;
    margin-bottom: 24px;
  }

  .anim-card {
    animation-delay: 0.12s;
  }

  @media (max-width: 880px) {
    .hero-grid { grid-template-columns: 1fr; }
    .hero-text h1 { font-size: 2.1rem; }
  }
</style>

<div class="hero-grid">
  <section class="hero-text">
    <span class="hero-badge">2026 INTAKE OPEN</span>
    <h1>Shape Your Future at KIPS College</h1>
    <p>
      Join our vibrant community of learners in ICT, Secretarial Studies, and Applied Sciences.
      Complete the animated registration card to enroll in minutes.
    </p>
  </section>

  <section class="anim-card">
    <h2>Student Registration</h2>
    <p class="subtitle">Fill in your details below to register.</p>

    <form action="save.php" method="post">
      <div class="float-group">
        <input type="text" id="adm_no" name="adm_no" placeholder=" " required /><br>
        <label for="adm_no">Admission Number</label>
      </div>

      <div class="float-group">
        <input type="text" id="full_name" name="full_name" placeholder=" " required /><br>
        <label for="full_name">Full Name</label>
      </div>

      <div class="float-group">
        <select id="course" name="course">
          <option value="Diploma in ICT">Diploma in ICT</option>
          <option value="Certificate in ICT">Certificate in ICT</option>
          <option value="Secretarial Studies">Secretarial Studies</option>
          <option value="Physics">Physics</option>
        </select>
        <label for="course">Select Course</label>
      </div>

      <div class="float-group">
        <input type="text" id="phone" name="phone" placeholder=" " /><br>
        <label for="phone">Phone Number</label>
      </div>

      <div class="float-group">
        <input type="email" id="email" name="email" placeholder=" " required />
        <label for="email">E-mail Address</label>
      </div>

      <button type="submit" class="anim-btn">Register Now</button>
    </form>

    <p class="card-footer">
      Already registered? <a href="login.php">Log in here</a>
    </p>
  </section>
</div>

<?php include 'footer.html'; ?>

