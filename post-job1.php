<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Post a Job — JobSpark</title>
    <link
      href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap"
      rel="stylesheet"
    />
    <style>
      *,
      *::before,
      *::after {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
      }
      :root {
        --bg: #0b0f1a;
        --surface: #131929;
        --card: #1a2235;
        --card-hover: #1f2a42;
        --accent: #f4a623;
        --accent2: #e05c2a;
        --text: #e8eaf0;
        --muted: #8a93a8;
        --border: #2a3450;
        --green: #2dd4a0;
        --radius: 14px;
      }
      body {
        font-family: "DM Sans", sans-serif;
        background: var(--bg);
        color: var(--text);
        min-height: 100vh;
        overflow-x: hidden;
      }
      body::before {
        content: "";
        position: fixed;
        inset: 0;
        background:
          radial-gradient(
            ellipse 70% 50% at 80% 10%,
            rgba(224, 92, 42, 0.08) 0%,
            transparent 60%
          ),
          radial-gradient(
            ellipse 60% 40% at 20% 90%,
            rgba(244, 166, 35, 0.07) 0%,
            transparent 60%
          );
        pointer-events: none;
        z-index: 0;
      }
      header {
        position: sticky;
        top: 0;
        z-index: 100;
        background: rgba(11, 15, 26, 0.85);
        backdrop-filter: blur(20px);
        border-bottom: 1px solid var(--border);
      }
      nav {
        max-width: 1300px;
        margin: 0 auto;
        padding: 0 2rem;
        height: 68px;
        display: flex;
        align-items: center;
        justify-content: space-between;
      }
      .nav-logo {
        font-family: "Playfair Display", serif;
        font-size: 1.5rem;
        font-weight: 900;
        color: var(--accent);
        text-decoration: none;
      }
      .nav-logo span {
        color: var(--text);
      }
      .nav-links {
        display: flex;
        align-items: center;
        gap: 0.3rem;
      }
      .nav-links a {
        color: var(--muted);
        text-decoration: none;
        font-size: 0.88rem;
        font-weight: 500;
        padding: 0.45rem 0.85rem;
        border-radius: 8px;
        transition:
          color 0.2s,
          background 0.2s;
      }
      .nav-links a:hover {
        color: var(--text);
        background: var(--surface);
      }
      .nav-links .btn-nav {
        background: var(--accent);
        color: #0b0f1a;
        font-weight: 600;
        padding: 0.45rem 1.1rem;
      }
      /* PAGE */
      .page {
        position: relative;
        z-index: 1;
        max-width: 860px;
        margin: 0 auto;
        padding: 3.5rem 2rem 5rem;
      }
      .page-header {
        text-align: center;
        margin-bottom: 3rem;
        animation: fadeUp 0.5s ease both;
      }
      .page-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(244, 166, 35, 0.1);
        border: 1px solid rgba(244, 166, 35, 0.3);
        border-radius: 40px;
        padding: 0.35rem 1rem;
        font-size: 0.78rem;
        color: var(--accent);
        font-weight: 600;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        margin-bottom: 1rem;
      }
      .page-header h1 {
        font-family: "Playfair Display", serif;
        font-size: 2.5rem;
        font-weight: 900;
        margin-bottom: 0.6rem;
      }
      .page-header h1 em {
        font-style: italic;
        color: var(--accent);
      }
      .page-header p {
        color: var(--muted);
        font-size: 0.95rem;
      }
      @keyframes fadeUp {
        from {
          opacity: 0;
          transform: translateY(20px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }
      /* form card */
      .form-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 2.5rem;
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.4);
        animation: fadeUp 0.6s 0.1s ease both;
      }
      .form-section {
        margin-bottom: 2rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid var(--border);
      }
      .form-section:last-of-type {
        border-bottom: none;
        margin-bottom: 0;
      }
      .section-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--accent);
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 1.3rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
      }
      .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.2rem;
      }
      .form-group {
        margin-bottom: 1.2rem;
      }
      .form-group label {
        display: block;
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--muted);
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 0.5rem;
      }
      .form-group input,
      .form-group select,
      .form-group textarea {
        width: 100%;
        padding: 0.85rem 1rem;
        background: var(--surface);
        border: 1.5px solid var(--border);
        border-radius: 10px;
        color: var(--text);
        font-family: "DM Sans", sans-serif;
        font-size: 0.95rem;
        outline: none;
        transition:
          border-color 0.2s,
          box-shadow 0.2s;
      }
      .form-group input:focus,
      .form-group select:focus,
      .form-group textarea:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(244, 166, 35, 0.12);
      }
      .form-group input::placeholder,
      .form-group textarea::placeholder {
        color: var(--muted);
      }
      .form-group textarea {
        resize: vertical;
        min-height: 120px;
      }
      .form-group select option {
        background: var(--surface);
      }
      /* preview live */
      .preview-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1.2rem;
        margin-top: 1.5rem;
      }
      .preview-label {
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 0.8rem;
      }
      .preview-title {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 0.2rem;
      }
      .preview-company {
        font-size: 0.85rem;
        color: var(--muted);
      }
      .preview-salary {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--accent);
        margin-top: 0.6rem;
      }
      /* submit */
      .form-submit {
        display: flex;
        gap: 1rem;
        align-items: center;
        padding-top: 1.5rem;
      }
      .btn-submit {
        flex: 1;
        padding: 1rem;
        background: linear-gradient(135deg, var(--accent), var(--accent2));
        border: none;
        border-radius: 10px;
        color: #fff;
        font-family: "DM Sans", sans-serif;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition:
          transform 0.15s,
          box-shadow 0.2s;
      }
      .btn-submit:hover {
        transform: scale(1.02);
        box-shadow: 0 8px 24px rgba(244, 166, 35, 0.3);
      }
      .btn-cancel {
        padding: 1rem 1.5rem;
        background: transparent;
        border: 1.5px solid var(--border);
        color: var(--muted);
        border-radius: 10px;
        font-family: "DM Sans", sans-serif;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
      }
      .btn-cancel:hover {
        border-color: var(--accent);
        color: var(--accent);
      }
      .success-toast {
        display: none;
        background: rgba(45, 212, 160, 0.1);
        border: 1px solid rgba(45, 212, 160, 0.3);
        color: var(--green);
        padding: 1rem 1.3rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
        font-size: 0.9rem;
      }
      .success-toast.show {
        display: block;
      }
      @media (max-width: 600px) {
        .form-row {
          grid-template-columns: 1fr;
        }
        .form-submit {
          flex-direction: column;
        }
        .btn-submit,
        .btn-cancel {
          width: 100%;
        }
      }

      @media (max-width: 900px) {
.nav-toggle { display: flex; }
.nav-toggle span {
  display: block;
  width: 100%;
  height: 3px;
  background: var(--text);
  border-radius: 10px;
  transition: all 0.3s cubic-bezier(0.645, 0.045, 0.355, 1);
  position: relative;
  transform-origin: center;
}
/* Animation to "X" */
.nav-toggle.open span:nth-child(1) {
  transform: translateY(9px) rotate(45deg);
}

.nav-toggle.open span:nth-child(2) {
  opacity: 0;
  transform: translateX(-20px); /* Slides the middle bar out */
}

.nav-toggle.open span:nth-child(3) {
  transform: translateY(-9px) rotate(-45deg);
}





nav { flex-wrap: wrap; justify-content: center; gap: 1rem; padding: 0 1rem; height: auto; }
        .nav-links {
    position: fixed;
    top: 0;
    right: -100%;
    width: 280px;
    height: 100vh;
    background: var(--surface);
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 2rem;
    padding: 2rem;
    transition: right 0.4s cubic-bezier(0.77, 0.2, 0.05, 1);
    box-shadow: -10px 0 30px rgba(0,0,0,0.8);
    border-left: 1px solid var(--border);
    visibility: hidden; /* Prevent tabbing through hidden links */
  }

  .nav-links.open {
    right: 0;
    visibility: visible;
  }
        .nav-links a { width: 100%; text-align: center; margin-left: 0; }
        .page { padding: 2rem 1rem; }
        .form-card { padding: 1.5rem; }
        .form-row { grid-template-columns: 1fr; }
      }
      @media (max-width: 600px) {
        .page-header { padding: 1.5rem 0 1rem; }
      }


/* HAMBURGER BUTTON */
.nav-toggle {
  display: none;
  width: 42px;
  height: 42px;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 10px;
  cursor: pointer;
  align-items: center;
  justify-content: center;
}

.nav-toggle span {
  display: block;
  width: 18px;
  height: 2px;
  background: var(--text);
  position: relative;
  border-radius: 2px;
}

.nav-toggle span::before,
.nav-toggle span::after {
  content: "";
  position: absolute;
  width: 18px;
  height: 2px;
  background: var(--text);
  left: 0;
  border-radius: 2px;
  transition: 0.3s;
}

.nav-toggle span::before {
  top: -6px;
}

.nav-toggle span::after {
  top: 6px;
}

/* OPEN → X ANIMATION */
.nav-toggle.open span {
  background: transparent;
}

.nav-toggle.open span::before {
  transform: rotate(45deg);
  top: 0;
}

.nav-toggle.open span::after {
  transform: rotate(-45deg);
  top: 0;
}

/* MOBILE MENU */
@media (max-width: 900px) {
  .nav-toggle {
    display: flex;
  }

  .nav-links {
    position: fixed;
    top: 0;
    right: -100%;
    width: 280px;
    height: 100vh;
    background: var(--surface);
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 2rem;
    transition: right 0.4s ease;
    border-left: 1px solid var(--border);
  }

  .nav-links.open {
    right: 0;
  }

  .nav-links a {
    width: 100%;
    text-align: center;
  }
}
.nav-close {
  display: none;
  position: absolute;
  top: 1.2rem;
  right: 1.2rem;
  background: var(--border);
  border: none;
  color: var(--text);
  font-size: 1.1rem;
  width: 36px;
  height: 36px;
  border-radius: 8px;
  cursor: pointer;
  align-items: center;
  justify-content: center;
  transition: background 0.2s;
}
.nav-close:hover { background: var(--accent); color: #0b0f1a; }
@media (max-width: 900px) {
  .nav-close { display: flex; }
}



    </style>
  </head>
  <body>
    <header>
      <nav>
        <a href="index.php" class="nav-logo">Job<span>Spark</span></a>
       <!-- HAMBURGER BUTTON -->
<button class="nav-toggle" type="button" aria-label="Toggle navigation">
  <span></span>
</button>


<!--nav-->
<div class="nav-links">
  <button class="nav-close" type="button" aria-label="Close navigation">✕</button>
  <a href="index.php">Home</a>
  <a href="jobs.php">Jobs</a>
  <a href="dashboard.php">Dashboard</a>
  <a href="login1.php">Login</a>
  <a href="register1.php" class="btn-nav">Register</a>
</div>
      </nav>
    </header>

    <div class="page">
      <div class="page-header">
        <div class="page-badge">📢 For Employers</div>
        <h1>Post a <em>Job Opening</em></h1>
        <p>
          Reach thousands of talented professionals across India. Fill out the
          form below to publish your listing.
        </p>
      </div>

      <div class="form-card">
        <div id="successToast" class="success-toast">
          ✅ Job posted successfully! It is now live on JobSpark.
        </div>

        <form
          id="postJobForm"
          action="post_job.php"
          method="POST"
          onsubmit="handleSubmit(event)"
        >
          <!-- basic info -->
          <div class="form-section">
            <div class="section-label">📋 Basic Information</div>
            <div class="form-row">
              <div class="form-group">
                <label>Job Title *</label>
                <input
                  type="text"
                  name="title"
                  id="titleInput"
                  placeholder="e.g. Senior Frontend Developer"
                  required
                  oninput="updatePreview()"
                />
              </div>
              <div class="form-group">
                <label>Company Name *</label>
                <input
                  type="text"
                  name="company"
                  id="companyInput"
                  placeholder="e.g. TechWorks Solutions"
                  required
                  oninput="updatePreview()"
                />
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label>Location *</label>
                <input
                  type="text"
                  name="location"
                  placeholder="e.g. Bangalore, India"
                  value="India"
                  required
                />
              </div>
              <div class="form-group">
                <label>Job Type</label>
                <select name="job_type">
                  <option>Full-time</option>
                  <option>Part-time</option>
                  <option>Contract</option>
                  <option>Remote</option>
                  <option>Internship</option>
                </select>
              </div>
            </div>
          </div>

          <!-- salary -->
          <div class="form-section">
            <div class="section-label">💰 Compensation</div>
            <div class="form-row">
              <div class="form-group">
                <label>Salary (Annual) *</label>
                <input
                  type="text"
                  name="salary"
                  id="salaryInput"
                  placeholder="e.g. ₹12,00,000"
                  required
                  oninput="updatePreview()"
                />
              </div>
              <div class="form-group">
                <label>Experience Required</label>
                <select name="experience">
                  <option>0–1 years (Fresher)</option>
                  <option>1–3 years</option>
                  <option>3–5 years</option>
                  <option>5–8 years</option>
                  <option>8+ years</option>
                </select>
              </div>
            </div>
            <!-- preview live -->
            <div class="preview-card">
              <p class="preview-label">Live Preview</p>
              <p class="preview-title" id="previewTitle">💼 Job Title</p>
              <p class="preview-company" id="previewCompany">
                Company Name · India
              </p>
              <p class="preview-salary" id="previewSalary">₹ —</p>
            </div>
          </div>

          <!-- description -->
          <div class="form-section">
            <div class="section-label">📝 Job Details</div>
            <div class="form-group">
              <label>Job Description *</label>
              <textarea
                name="description"
                placeholder="Describe the role, responsibilities, and what you're looking for..."
                required
              ></textarea>
            </div>
            <div class="form-group">
              <label>Requirements</label>
              <textarea
                name="requirements"
                placeholder="List key skills, qualifications, and experience needed..."
              ></textarea>
            </div>
          </div>
           <!-- contact details -->
          <div class="form-section">
            <div class="section-label">📞 Contact Details</div>

            <div class="form-row">
              <!-- email -->
              <div class="form-group">
                <label>Contact Email *</label>
                <input
                  type="email"
                  name="contact_email"
                  placeholder="e.g. hr@company.com"
                  required
                />
              </div>

              <!-- phone -->
              <div class="form-group">
                <label>Phone Number</label>
                <input
                  type="tel"
                  name="phone"
                  placeholder="e.g. +91 9876543210"
                  pattern="[0-9]{10}"
                  title="Enter 10 digit phone number"
                />
              </div>
            </div>

            <!-- Address -->
            <div class="form-group">
              <label>Office Address</label>
              <textarea
                name="address"
                placeholder="Enter company office address..."
              ></textarea>
            </div>
          </div>

          <div class="form-submit">
            <a href="index.php" class="btn-cancel">Cancel</a>
            <button
              type="submit"
              class="btn-submit"
                >
              🚀 Publish Job Listing
            </button>
          </div>

         
        </form>
      </div>
    </div>

    <script>
      const EMOJIS = {
        Software: "💻",
        Frontend: "🎨",
        Backend: "⚙️",
        "Full Stack": "🚀",
        Data: "📊",
        QA: "🔬",
        DevOps: "☁️",
        Product: "📋",
        UI: "✏️",
        Mobile: "📱",
        Cloud: "☁️",
        Digital: "📣",
        Business: "📈",
        Technical: "📝",
        Designer: "✏️",
        Manager: "📋",
        Engineer: "⚙️",
      };
      function getEmoji(t) {
        for (const [k, v] of Object.entries(EMOJIS))
          if (t.includes(k)) return v;
        return "💼";
      }

      function updatePreview() {
        const title =
          document.getElementById("titleInput").value || "Job Title";
        const company =
          document.getElementById("companyInput").value || "Company Name";
        const salary = document.getElementById("salaryInput").value || "₹ —";
        document.getElementById("previewTitle").textContent =
          `${getEmoji(title)} ${title}`;
        document.getElementById("previewCompany").textContent =
          `${company} · India`;
        document.getElementById("previewSalary").textContent = salary;
      }

      function handleSubmit(e) {
        // Let form submit normally to backend; show toast on return
        const toast = document.getElementById("successToast");
        setTimeout(() => {
          toast.classList.add("show");
          window.scrollTo(0, 0);
        }, 100);
      }
    </script>
<script>
function initMobileNav() {
  const toggle = document.querySelector(".nav-toggle");
  const links = document.querySelector(".nav-links");
  const closeBtn = document.querySelector(".nav-close");

  if (!toggle || !links) return;

  toggle.addEventListener("click", () => {
    toggle.classList.toggle("open");
    links.classList.toggle("open");
  });

  // Close with X button
  if (closeBtn) {
    closeBtn.addEventListener("click", () => {
      toggle.classList.remove("open");
      links.classList.remove("open");
    });
  }

  // Close when clicking a nav link
  document.querySelectorAll(".nav-links a").forEach(a => {
    a.addEventListener("click", () => {
      toggle.classList.remove("open");
      links.classList.remove("open");
    });
  });
}

document.addEventListener("DOMContentLoaded", initMobileNav);
</script>
</html>
