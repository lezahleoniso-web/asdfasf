<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register — UniClub</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --navy:  #0B1F3A;
      --navy2: #122649;
      --gold:  #C9A84C;
      --gold2: #E6C76A;
      --cream: #F5F1E8;
      --white: #FFFFFF;
      --gray:  #8A9BB0;
      --red:   #E05555;
      --green: #3CC98A;
      --border: rgba(201,168,76,0.25);
    }

    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--navy);
      color: var(--white);
      min-height: 100vh;
      display: flex; flex-direction: column;
    }
    body::before {
      content: '';
      position: fixed; inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
      pointer-events: none; z-index: 0; opacity: 0.4;
    }

    /* NAV */
    nav {
      position: relative; z-index: 10;
      display: flex; align-items: center; justify-content: space-between;
      padding: 1.25rem 4rem;
      border-bottom: 1px solid var(--border);
      background: rgba(11,31,58,0.9);
      backdrop-filter: blur(14px);
    }
    .nav-logo { font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 800; color: var(--gold); text-decoration: none; }
    .nav-logo span { color: var(--white); }
    .nav-back { color: var(--gray); text-decoration: none; font-size: 0.875rem; transition: color 0.2s; }
    .nav-back:hover { color: var(--gold); }

    /* MAIN LAYOUT */
    .page-wrap {
      position: relative; z-index: 1;
      flex: 1;
      display: grid;
      grid-template-columns: 1fr 520px 1fr;
      align-items: start;
      padding: 3rem 2rem 4rem;
      gap: 2rem;
    }

    /* SIDE INFO */
    .side-info {
      grid-column: 1;
      padding: 2rem 2rem 2rem 0;
      position: sticky; top: 2rem;
    }
    .side-info h2 {
      font-family: 'Playfair Display', serif;
      font-size: 1.6rem; line-height: 1.3; margin-bottom: 1rem;
    }
    .side-info p { color: var(--gray); font-size: 0.9rem; line-height: 1.7; margin-bottom: 1.5rem; }
    .benefit {
      display: flex; align-items: flex-start; gap: 0.75rem;
      margin-bottom: 0.9rem;
    }
    .benefit-icon {
      width: 32px; height: 32px; flex-shrink: 0;
      background: rgba(201,168,76,0.12); border: 1px solid var(--border);
      border-radius: 6px;
      display: flex; align-items: center; justify-content: center;
      font-size: 0.9rem;
    }
    .benefit-text { font-size: 0.85rem; color: var(--gray); line-height: 1.5; }
    .benefit-text strong { color: var(--white); display: block; margin-bottom: 0.1rem; }

    /* CARD */
    .form-card {
      grid-column: 2;
      background: rgba(255,255,255,0.04);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 2.5rem 2.25rem;
      backdrop-filter: blur(8px);
      animation: fadeUp 0.5s ease both;
    }

    .card-header { margin-bottom: 2rem; text-align: center; }
    .card-header h1 {
      font-family: 'Playfair Display', serif;
      font-size: 1.8rem; font-weight: 700; margin-bottom: 0.35rem;
    }
    .card-header p { color: var(--gray); font-size: 0.88rem; }

    /* PHOTO UPLOAD */
    .photo-wrap {
      display: flex; flex-direction: column; align-items: center;
      margin-bottom: 1.75rem;
    }
    .photo-circle {
      width: 90px; height: 90px; border-radius: 50%;
      border: 2px dashed rgba(201,168,76,0.4);
      background: rgba(201,168,76,0.07);
      display: flex; flex-direction: column; align-items: center; justify-content: center;
      cursor: pointer; transition: all 0.2s; overflow: hidden;
      position: relative;
    }
    .photo-circle:hover { border-color: var(--gold); background: rgba(201,168,76,0.12); }
    .photo-circle img { width: 100%; height: 100%; object-fit: cover; display: none; }
    .photo-placeholder { text-align: center; }
    .photo-placeholder span { font-size: 1.5rem; display: block; }
    .photo-placeholder small { font-size: 0.65rem; color: var(--gray); margin-top: 0.25rem; display: block; }
    .photo-label { margin-top: 0.5rem; font-size: 0.78rem; color: var(--gold); cursor: pointer; }

    /* FORM */
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .form-group { margin-bottom: 1.25rem; position: relative; }
    .form-group label {
      display: block; font-size: 0.78rem; font-weight: 600;
      letter-spacing: 0.06em; text-transform: uppercase; color: var(--gray);
      margin-bottom: 0.45rem;
    }
    .form-group label .req { color: var(--gold); margin-left: 2px; }

    .form-group input,
    .form-group select {
      width: 100%;
      background: rgba(255,255,255,0.05);
      border: 1px solid rgba(255,255,255,0.12);
      border-radius: 6px;
      color: var(--white);
      font-family: 'DM Sans', sans-serif;
      font-size: 0.92rem;
      padding: 0.7rem 1rem;
      outline: none;
      transition: border-color 0.2s, background 0.2s;
      appearance: none;
    }
    .form-group input::placeholder { color: rgba(138,155,176,0.6); }
    .form-group input:focus,
    .form-group select:focus {
      border-color: var(--gold);
      background: rgba(201,168,76,0.05);
    }
    .form-group input.valid { border-color: var(--green); }
    .form-group input.invalid { border-color: var(--red); }

    .input-wrap { position: relative; }
    .input-icon {
      position: absolute; right: 0.9rem; top: 50%;
      transform: translateY(-50%);
      font-size: 0.75rem; pointer-events: none;
    }
    .toggle-pw {
      position: absolute; right: 0.9rem; top: 50%;
      transform: translateY(-50%);
      background: none; border: none; color: var(--gray);
      cursor: pointer; font-size: 0.85rem; padding: 0;
      transition: color 0.2s;
    }
    .toggle-pw:hover { color: var(--gold); }

    .field-error {
      color: var(--red); font-size: 0.75rem; margin-top: 0.3rem;
      display: none;
    }

    /* PASSWORD STRENGTH */
    .strength-bar {
      height: 4px; border-radius: 2px;
      background: rgba(255,255,255,0.08);
      margin-top: 0.5rem; overflow: hidden;
    }
    .strength-fill {
      height: 100%; width: 0;
      border-radius: 2px;
      transition: width 0.3s, background 0.3s;
    }
    .strength-label {
      font-size: 0.72rem; margin-top: 0.3rem; color: var(--gray);
    }

    /* SELECT */
    .select-wrap { position: relative; }
    .select-wrap::after {
      content: '▾'; position: absolute; right: 1rem; top: 50%;
      transform: translateY(-50%); color: var(--gray); pointer-events: none;
    }
    .form-group select option { background: #0B1F3A; }

    /* DIVIDER */
    .form-divider {
      border: none; border-top: 1px solid var(--border);
      margin: 1.5rem 0;
    }

    /* CHECKBOX */
    .check-group {
      display: flex; align-items: flex-start; gap: 0.75rem;
      margin-bottom: 1.5rem;
    }
    .check-group input[type="checkbox"] {
      width: 16px; height: 16px; flex-shrink: 0; margin-top: 2px;
      accent-color: var(--gold); cursor: pointer;
    }
    .check-group label {
      font-size: 0.83rem; color: var(--gray); cursor: pointer;
      text-transform: none; letter-spacing: 0; font-weight: 400;
    }
    .check-group label a { color: var(--gold); }

    /* SUBMIT */
    .btn-submit {
      width: 100%;
      background: var(--gold); color: var(--navy);
      padding: 0.9rem;
      border: none; border-radius: 6px;
      font-family: 'DM Sans', sans-serif;
      font-size: 1rem; font-weight: 700;
      letter-spacing: 0.04em;
      cursor: pointer;
      transition: all 0.2s;
      box-shadow: 0 4px 20px rgba(201,168,76,0.3);
    }
    .btn-submit:hover { background: var(--gold2); transform: translateY(-1px); box-shadow: 0 8px 28px rgba(201,168,76,0.4); }
    .btn-submit:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }

    .login-link { text-align: center; margin-top: 1.25rem; font-size: 0.85rem; color: var(--gray); }
    .login-link a { color: var(--gold); text-decoration: none; font-weight: 500; }

    /* FLASH MESSAGES */
    .flash {
      padding: 0.85rem 1.25rem; border-radius: 6px;
      margin-bottom: 1.25rem; font-size: 0.88rem; font-weight: 500;
      display: flex; align-items: center; gap: 0.5rem;
    }
    .flash.success { background: rgba(60,201,138,0.12); border: 1px solid rgba(60,201,138,0.3); color: var(--green); }
    .flash.error   { background: rgba(224,85,85,0.12);  border: 1px solid rgba(224,85,85,0.3);  color: var(--red); }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 900px) {
      .page-wrap { grid-template-columns: 1fr; padding: 2rem 1rem; }
      .side-info { display: none; }
      .form-card { grid-column: 1; }
    }
    @media (max-width: 480px) {
      .form-row { grid-template-columns: 1fr; }
      nav { padding: 1rem 1.5rem; }
    }
  </style>
</head>
<body>

<nav>
  <a href="index.php" class="nav-logo">Uni<span>Club</span></a>
  <a href="index.php" class="nav-back">← Back to Home</a>
</nav>

<div class="page-wrap">

  <!-- SIDE INFO -->
  <aside class="side-info">
    <h2>Join the UniClub Community</h2>
    <p>Create your account and gain access to all student organizations on campus.</p>
    <div class="benefit">
      <div class="benefit-icon">🎯</div>
      <div class="benefit-text"><strong>Find Your Fit</strong>Browse and join any of our 24+ active student clubs.</div>
    </div>
    <div class="benefit">
      <div class="benefit-icon">📅</div>
      <div class="benefit-text"><strong>Event Access</strong>Get invited to exclusive workshops, socials, and competitions.</div>
    </div>
    <div class="benefit">
      <div class="benefit-icon">🤝</div>
      <div class="benefit-text"><strong>Network & Grow</strong>Connect with peers who share your academic interests.</div>
    </div>
    <div class="benefit">
      <div class="benefit-icon">🏆</div>
      <div class="benefit-text"><strong>Recognition</strong>Earn certificates and leadership credentials for your portfolio.</div>
    </div>
  </aside>

  <!-- FORM CARD -->
  <div class="form-card">

    <div class="card-header">
      <h1>Create Account</h1>
      <p>Student Club Portal Registration</p>
    </div>

    <?php
    // Show PHP flash messages
    if (!empty($successMsg)) echo "<div class='flash success'>✓ $successMsg</div>";
    if (!empty($errorMsg))   echo "<div class='flash error'>✕ $errorMsg</div>";
    ?>

    <!-- PHOTO UPLOAD -->
    <div class="photo-wrap">
      <div class="photo-circle" id="photoCircle" onclick="document.getElementById('profilePhoto').click()">
        <img id="photoPreview" src="" alt="Preview"/>
        <div class="photo-placeholder" id="photoPlaceholder">
          <span>📷</span>
          <small>Upload Photo</small>
        </div>
      </div>
      <label class="photo-label" onclick="document.getElementById('profilePhoto').click()">Choose Profile Photo</label>
      <input type="file" id="profilePhoto" name="profile_photo" accept="image/*" style="display:none" onchange="previewPhoto(this)"/>
    </div>

    <form id="regForm" method="POST" action="process.php" enctype="multipart/form-data" novalidate>

      <div class="form-row">
        <div class="form-group">
          <label>First Name <span class="req">*</span></label>
          <div class="input-wrap">
            <input type="text" name="first_name" id="first_name" placeholder="e.g. Maria" autocomplete="given-name"/>
            <span class="input-icon" id="icon_first_name"></span>
          </div>
          <div class="field-error" id="err_first_name">Please enter your first name.</div>
        </div>
        <div class="form-group">
          <label>Last Name <span class="req">*</span></label>
          <div class="input-wrap">
            <input type="text" name="last_name" id="last_name" placeholder="e.g. Santos" autocomplete="family-name"/>
            <span class="input-icon" id="icon_last_name"></span>
          </div>
          <div class="field-error" id="err_last_name">Please enter your last name.</div>
        </div>
      </div>

      <div class="form-group">
        <label>Student ID Number <span class="req">*</span></label>
        <div class="input-wrap">
          <input type="text" name="student_id" id="student_id" placeholder="e.g. 2021-12345" maxlength="20"/>
          <span class="input-icon" id="icon_student_id"></span>
        </div>
        <div class="field-error" id="err_student_id">Please enter a valid student ID.</div>
      </div>

      <div class="form-group">
        <label>University Email <span class="req">*</span></label>
        <div class="input-wrap">
          <input type="email" name="email" id="email" placeholder="yourname@university.edu" autocomplete="email"/>
          <span class="input-icon" id="icon_email"></span>
        </div>
        <div class="field-error" id="err_email">Please enter a valid email address.</div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Course / Program <span class="req">*</span></label>
          <div class="select-wrap">
            <select name="course" id="course">
              <option value="">— Select Course —</option>
              <option>BS Computer Science</option>
              <option>BS Information Technology</option>
              <option>BS Business Administration</option>
              <option>BS Engineering</option>
              <option>BS Education</option>
              <option>BS Nursing</option>
              <option>BS Psychology</option>
              <option>AB Communication</option>
              <option>Other</option>
            </select>
          </div>
          <div class="field-error" id="err_course">Please select your course.</div>
        </div>
        <div class="form-group">
          <label>Year Level <span class="req">*</span></label>
          <div class="select-wrap">
            <select name="year_level" id="year_level">
              <option value="">— Year —</option>
              <option>1st Year</option>
              <option>2nd Year</option>
              <option>3rd Year</option>
              <option>4th Year</option>
              <option>5th Year</option>
              <option>Graduate</option>
            </select>
          </div>
          <div class="field-error" id="err_year_level">Please select your year.</div>
        </div>
      </div>

      <div class="form-group">
        <label>Preferred Club <span class="req">*</span></label>
        <div class="select-wrap">
          <select name="club" id="club">
            <option value="">— Choose a Club —</option>
            <option>Computer Science Society</option>
            <option>Fine Arts & Design Club</option>
            <option>Debate & Oratory Society</option>
            <option>Environmental Advocates</option>
            <option>Performing Arts Guild</option>
            <option>Campus Journalism Club</option>
          </select>
        </div>
        <div class="field-error" id="err_club">Please select a club to join.</div>
      </div>

      <hr class="form-divider"/>

      <div class="form-group">
        <label>Password <span class="req">*</span></label>
        <div class="input-wrap">
          <input type="password" name="password" id="password" placeholder="Create a strong password" autocomplete="new-password" oninput="checkStrength(this.value)"/>
          <button type="button" class="toggle-pw" onclick="togglePw('password', this)">👁</button>
        </div>
        <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
        <div class="strength-label" id="strengthLabel">Enter a password</div>
        <div class="field-error" id="err_password">Password must be at least 8 characters with a number.</div>
      </div>

      <div class="form-group">
        <label>Confirm Password <span class="req">*</span></label>
        <div class="input-wrap">
          <input type="password" name="confirm_password" id="confirm_password" placeholder="Re-enter your password" autocomplete="new-password"/>
          <button type="button" class="toggle-pw" onclick="togglePw('confirm_password', this)">👁</button>
        </div>
        <div class="field-error" id="err_confirm_password">Passwords do not match.</div>
      </div>

      <div class="check-group">
        <input type="checkbox" id="agree" name="agree"/>
        <label for="agree">I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a> of the Student Affairs Office.</label>
      </div>
      <div class="field-error" id="err_agree" style="margin-top:-1rem; margin-bottom:1rem;">You must agree to continue.</div>

      <!-- Hidden: attach photo to form -->
      <input type="hidden" name="photo_attached" id="photoAttached" value="0"/>

      <button type="submit" class="btn-submit" id="submitBtn">Create My Account →</button>
      <div class="login-link">Already registered? <a href="#">Sign In</a></div>
    </form>
  </div>

</div><!-- end page-wrap -->

<script>
// ── PHOTO PREVIEW ──
function previewPhoto(input) {
  const file = input.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = e => {
    const img = document.getElementById('photoPreview');
    img.src = e.target.result;
    img.style.display = 'block';
    document.getElementById('photoPlaceholder').style.display = 'none';
    document.getElementById('photoAttached').value = '1';
  };
  reader.readAsDataURL(file);
}

// ── TOGGLE PASSWORD VISIBILITY ──
function togglePw(id, btn) {
  const el = document.getElementById(id);
  if (el.type === 'password') { el.type = 'text';     btn.textContent = '🙈'; }
  else                        { el.type = 'password'; btn.textContent = '👁';  }
}

// ── PASSWORD STRENGTH ──
function checkStrength(val) {
  const fill  = document.getElementById('strengthFill');
  const label = document.getElementById('strengthLabel');
  let score = 0;
  if (val.length >= 8)             score++;
  if (/[A-Z]/.test(val))           score++;
  if (/[0-9]/.test(val))           score++;
  if (/[^A-Za-z0-9]/.test(val))    score++;

  const map = [
    { w: '0%',   c: 'transparent',  t: 'Enter a password'  },
    { w: '25%',  c: '#E05555',      t: 'Weak'              },
    { w: '50%',  c: '#E09055',      t: 'Fair'              },
    { w: '75%',  c: '#C9A84C',      t: 'Good'              },
    { w: '100%', c: '#3CC98A',      t: 'Strong ✓'          },
  ];
  const s = val.length === 0 ? 0 : Math.max(1, score);
  fill.style.width      = map[s].w;
  fill.style.background = map[s].c;
  label.textContent     = map[s].t;
  label.style.color     = map[s].c;
}

// ── REAL-TIME FIELD ICONS ──
function setIcon(id, valid) {
  const icon = document.getElementById('icon_' + id);
  const inp  = document.getElementById(id);
  if (!icon || !inp) return;
  if (valid) { icon.textContent = '✓'; icon.style.color = '#3CC98A'; inp.className = 'valid'; }
  else       { icon.textContent = '';  icon.style.color = '';        inp.className = '';      }
}

document.getElementById('first_name').addEventListener('input', function() {
  setIcon('first_name', this.value.trim().length >= 2);
});
document.getElementById('last_name').addEventListener('input', function() {
  setIcon('last_name', this.value.trim().length >= 2);
});
document.getElementById('student_id').addEventListener('input', function() {
  setIcon('student_id', /^[\w\-]{4,20}$/.test(this.value.trim()));
});
document.getElementById('email').addEventListener('input', function() {
  const valid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.value.trim());
  setIcon('email', valid);
  if (this.value && !valid) {
    document.getElementById('err_email').style.display = 'block';
  } else {
    document.getElementById('err_email').style.display = 'none';
  }
});

// ── FORM VALIDATION ──
function showErr(id, show) {
  document.getElementById('err_' + id).style.display = show ? 'block' : 'none';
}
function val(id) { return document.getElementById(id).value.trim(); }

document.getElementById('regForm').addEventListener('submit', function(e) {
  e.preventDefault();
  let valid = true;

  // First name
  if (val('first_name').length < 2) { showErr('first_name', true); valid = false; }
  else showErr('first_name', false);

  // Last name
  if (val('last_name').length < 2)  { showErr('last_name', true); valid = false; }
  else showErr('last_name', false);

  // Student ID
  if (!/^[\w\-]{4,20}$/.test(val('student_id'))) { showErr('student_id', true); valid = false; }
  else showErr('student_id', false);

  // Email
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val('email'))) { showErr('email', true); valid = false; }
  else showErr('email', false);

  // Course
  if (!val('course')) { showErr('course', true); valid = false; }
  else showErr('course', false);

  // Year
  if (!val('year_level')) { showErr('year_level', true); valid = false; }
  else showErr('year_level', false);

  // Club
  if (!val('club')) { showErr('club', true); valid = false; }
  else showErr('club', false);

  // Password
  const pw = val('password');
  if (pw.length < 8 || !/[0-9]/.test(pw)) { showErr('password', true); valid = false; }
  else showErr('password', false);

  // Confirm password
  if (val('confirm_password') !== pw) { showErr('confirm_password', true); valid = false; }
  else showErr('confirm_password', false);

  // Agree
  if (!document.getElementById('agree').checked) { showErr('agree', true); valid = false; }
  else showErr('agree', false);

  if (valid) {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.textContent = 'Registering…';
    this.submit();
  }
});
</script>
</body>
</html>
