<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>FAQ — JobSpark</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
    <style>
      *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
      :root {
        --bg: #0b0f1a; --surface: #131929; --card: #1a2235; --card-hover: #1f2a42;
        --accent: #f4a623; --accent2: #e05c2a; --text: #e8eaf0; --muted: #8a93a8;
        --border: #2a3450; --green: #2dd4a0; --radius: 14px;
      }
      body { font-family: "DM Sans", sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; overflow-x: hidden; }
      body::before {
        content: ""; position: fixed; inset: 0;
        background: radial-gradient(ellipse 70% 50% at 80% 10%, rgba(224,92,42,0.08) 0%, transparent 60%),
                    radial-gradient(ellipse 60% 40% at 20% 90%, rgba(244,166,35,0.07) 0%, transparent 60%);
        pointer-events: none; z-index: 0;
      }
      header { position: sticky; top: 0; z-index: 100; background: rgba(11,15,26,0.85); backdrop-filter: blur(20px); border-bottom: 1px solid var(--border); }
      nav { max-width: 1300px; margin: 0 auto; padding: 0 2rem; height: 68px; display: flex; align-items: center; justify-content: space-between; }
      .nav-logo { font-family: "Playfair Display", serif; font-size: 1.5rem; font-weight: 900; color: var(--accent); text-decoration: none; }
      .nav-logo span { color: var(--text); }
      .nav-links { display: flex; align-items: center; gap: 0.3rem; }
      .nav-links a { color: var(--muted); text-decoration: none; font-size: 0.88rem; font-weight: 500; padding: 0.45rem 0.85rem; border-radius: 8px; transition: color 0.2s, background 0.2s; }
      .nav-links a:hover { color: var(--text); background: var(--surface); }
      .nav-links .btn-nav { background: var(--accent); color: #0b0f1a; font-weight: 600; padding: 0.45rem 1.1rem; }

      /* HAMBURGER */
      .nav-toggle { display: none; width: 42px; height: 42px; background: var(--surface); border: 1px solid var(--border); border-radius: 10px; cursor: pointer; align-items: center; justify-content: center; }
      .nav-toggle span { display: block; width: 18px; height: 2px; background: var(--text); position: relative; border-radius: 2px; }
      .nav-toggle span::before, .nav-toggle span::after { content: ""; position: absolute; width: 18px; height: 2px; background: var(--text); left: 0; border-radius: 2px; transition: 0.3s; }
      .nav-toggle span::before { top: -6px; }
      .nav-toggle span::after { top: 6px; }
      .nav-toggle.open span { background: transparent; }
      .nav-toggle.open span::before { transform: rotate(45deg); top: 0; }
      .nav-toggle.open span::after { transform: rotate(-45deg); top: 0; }

      .nav-close { display: none; position: absolute; top: 1.2rem; right: 1.2rem; background: var(--border); border: none; color: var(--text); font-size: 1.1rem; width: 36px; height: 36px; border-radius: 8px; cursor: pointer; align-items: center; justify-content: center; transition: background 0.2s; }
      .nav-close:hover { background: var(--accent); color: #0b0f1a; }

      @media (max-width: 900px) {
        .nav-toggle { display: flex; }
        .nav-close { display: flex; }
        .nav-links { position: fixed; top: 0; right: -100%; width: 280px; height: 100vh; background: var(--surface); flex-direction: column; justify-content: center; align-items: center; gap: 2rem; padding: 2rem; transition: right 0.4s cubic-bezier(0.77,0.2,0.05,1); box-shadow: -10px 0 30px rgba(0,0,0,0.8); border-left: 1px solid var(--border); visibility: hidden; }
        .nav-links.open { right: 0; visibility: visible; }
        .nav-links a { width: 100%; text-align: center; }
      }

      /* PAGE */
      .page { position: relative; z-index: 1; max-width: 860px; margin: 0 auto; padding: 3.5rem 2rem 5rem; }
      .page-header { text-align: center; margin-bottom: 3rem; animation: fadeUp 0.5s ease both; }
      .page-badge { display: inline-flex; align-items: center; gap: 0.5rem; background: rgba(244,166,35,0.1); border: 1px solid rgba(244,166,35,0.3); border-radius: 40px; padding: 0.35rem 1rem; font-size: 0.78rem; color: var(--accent); font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase; margin-bottom: 1rem; }
      .page-header h1 { font-family: "Playfair Display", serif; font-size: 2.5rem; font-weight: 900; margin-bottom: 0.6rem; }
      .page-header h1 em { font-style: italic; color: var(--accent); }
      .page-header p { color: var(--muted); font-size: 0.95rem; }

      @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

      /* SEARCH */
      .faq-search-wrap { margin-bottom: 2.5rem; animation: fadeUp 0.5s 0.05s ease both; }
      .faq-search { width: 100%; padding: 0.9rem 1.1rem 0.9rem 3rem; background: var(--card); border: 1.5px solid var(--border); border-radius: 12px; color: var(--text); font-family: "DM Sans", sans-serif; font-size: 0.97rem; outline: none; transition: border-color 0.2s, box-shadow 0.2s; }
      .faq-search:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(244,166,35,0.12); }
      .faq-search::placeholder { color: var(--muted); }
      .search-wrap-inner { position: relative; }
      .search-icon { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 1rem; pointer-events: none; }

      /* CATEGORIES */
      .category-tabs { display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 2rem; animation: fadeUp 0.5s 0.1s ease both; }
      .tab-btn { padding: 0.4rem 1rem; border-radius: 999px; border: 1px solid var(--border); background: transparent; color: var(--muted); font-family: "DM Sans", sans-serif; font-size: 0.82rem; font-weight: 600; cursor: pointer; transition: all 0.2s; }
      .tab-btn:hover { border-color: var(--accent); color: var(--accent); }
      .tab-btn.active { background: var(--accent); color: #0b0f1a; border-color: var(--accent); }

      /* FAQ GROUPS */
      .faq-group { margin-bottom: 2rem; animation: fadeUp 0.6s 0.15s ease both; }
      .faq-group-title { font-size: 0.75rem; font-weight: 700; color: var(--accent); text-transform: uppercase; letter-spacing: 0.09em; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem; }
      .faq-group-title::after { content: ""; flex: 1; height: 1px; background: var(--border); }

      /* FAQ ITEMS */
      .faq-item { background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); margin-bottom: 0.75rem; overflow: hidden; transition: border-color 0.2s; }
      .faq-item:hover { border-color: rgba(244,166,35,0.3); }
      .faq-item.open { border-color: rgba(244,166,35,0.4); }
      .faq-question { width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 1.1rem 1.3rem; background: transparent; border: none; color: var(--text); font-family: "DM Sans", sans-serif; font-size: 0.97rem; font-weight: 600; cursor: pointer; text-align: left; }
      .faq-question:hover { background: rgba(244,166,35,0.04); }
      .faq-chevron { width: 20px; height: 20px; flex-shrink: 0; border-radius: 50%; background: var(--surface); border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; transition: transform 0.3s, background 0.2s; }
      .faq-chevron svg { width: 10px; height: 10px; fill: none; stroke: var(--muted); stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; transition: stroke 0.2s; }
      .faq-item.open .faq-chevron { transform: rotate(180deg); background: rgba(244,166,35,0.12); border-color: rgba(244,166,35,0.3); }
      .faq-item.open .faq-chevron svg { stroke: var(--accent); }
      .faq-answer { max-height: 0; overflow: hidden; transition: max-height 0.35s ease, padding 0.25s ease; padding: 0 1.3rem; }
      .faq-item.open .faq-answer { max-height: 500px; padding: 0 1.3rem 1.2rem; }
      .faq-answer p { color: var(--muted); font-size: 0.9rem; line-height: 1.7; }
      .faq-answer a { color: var(--accent); text-decoration: none; }
      .faq-answer a:hover { text-decoration: underline; }

      /* NO RESULTS */
      .no-results { text-align: center; padding: 3rem 1rem; color: var(--muted); display: none; }
      .no-results.show { display: block; }
      .no-results p { font-size: 0.95rem; margin-top: 0.5rem; }

      /* CONTACT CTA */
      .contact-cta { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 2.5rem; text-align: center; margin-top: 3rem; animation: fadeUp 0.6s 0.2s ease both; }
      .contact-cta h2 { font-family: "Playfair Display", serif; font-size: 1.6rem; margin-bottom: 0.6rem; }
      .contact-cta p { color: var(--muted); font-size: 0.92rem; margin-bottom: 1.5rem; }
      .cta-buttons { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
      .btn-primary { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.75rem 1.5rem; background: linear-gradient(135deg, var(--accent), var(--accent2)); border: none; border-radius: 10px; color: #fff; font-family: "DM Sans", sans-serif; font-size: 0.93rem; font-weight: 600; cursor: pointer; text-decoration: none; transition: transform 0.15s, box-shadow 0.2s; }
      .btn-primary:hover { transform: scale(1.02); box-shadow: 0 8px 24px rgba(244,166,35,0.3); }
      .btn-outline { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.75rem 1.5rem; background: transparent; border: 1.5px solid var(--border); border-radius: 10px; color: var(--muted); font-family: "DM Sans", sans-serif; font-size: 0.93rem; font-weight: 600; cursor: pointer; text-decoration: none; transition: all 0.2s; }
      .btn-outline:hover { border-color: var(--accent); color: var(--accent); }

      /* FOOTER */
      .footer { background: #0b0f1a; color: #8a93a8; padding: 40px 20px 20px; border-top: 1px solid #2a3450; }
      .footer-container { max-width: 1300px; margin: auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; }
      .footer-col h3 { color: #fff; margin-bottom: 12px; font-size: 16px; }
      .footer-col ul { list-style: none; padding: 0; }
      .footer-col ul li { margin-bottom: 8px; }
      .footer-col ul li a { color: #8a93a8; text-decoration: none; font-size: 14px; }
      .footer-col ul li a:hover { color: #f4a623; }
      .footer-bottom { max-width: 1300px; margin: 2rem auto 0; padding-top: 1.2rem; border-top: 1px solid var(--border); text-align: center; font-size: 0.82rem; color: var(--muted); }

      @media (max-width: 600px) {
        .page { padding: 2rem 1rem 4rem; }
        .page-header h1 { font-size: 1.8rem; }
        .contact-cta { padding: 1.5rem; }
      }
    </style>
  </head>
  <body>
    <header>
      <nav>
        <a href="index.php" class="nav-logo">Job<span>Spark</span></a>
        <button class="nav-toggle" type="button" aria-label="Toggle navigation"><span></span></button>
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
        <div class="page-badge">❓ Help Center</div>
        <h1>Frequently Asked <em>Questions</em></h1>
        <p>Everything you need to know about JobSpark. Can't find your answer? Reach out to our team.</p>
      </div>

      <!-- Search -->
      <div class="faq-search-wrap">
        <div class="search-wrap-inner">
          <span class="search-icon">🔍</span>
          <input class="faq-search" type="text" id="faqSearch" placeholder="Search questions..." oninput="filterFAQ()" />
        </div>
      </div>

      <!-- Category Tabs -->
      <div class="category-tabs">
        <button class="tab-btn active" onclick="filterCategory('all', this)">All</button>
        <button class="tab-btn" onclick="filterCategory('general', this)">General</button>
        <button class="tab-btn" onclick="filterCategory('jobseekers', this)">Job Seekers</button>
        <button class="tab-btn" onclick="filterCategory('employers', this)">Employers</button>
        <button class="tab-btn" onclick="filterCategory('account', this)">Account</button>
      </div>

      <div id="faqContainer">

        <!-- General -->
        <div class="faq-group" data-category="general">
          <div class="faq-group-title">📋 General</div>

          <div class="faq-item" data-category="general">
            <button class="faq-question" onclick="toggleFAQ(this)">
              What is JobSpark?
              <span class="faq-chevron"><svg viewBox="0 0 12 12"><polyline points="2,4 6,8 10,4"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>JobSpark is a modern job portal connecting talented professionals with top companies across India. We make the hiring process fast, transparent, and efficient — for both job seekers and employers.</p>
            </div>
          </div>

          <div class="faq-item" data-category="general">
            <button class="faq-question" onclick="toggleFAQ(this)">
              Is JobSpark free to use?
              <span class="faq-chevron"><svg viewBox="0 0 12 12"><polyline points="2,4 6,8 10,4"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>Yes! Browsing jobs and applying as a candidate is completely free. Employers can post a limited number of job listings for free, with premium plans available for larger hiring needs.</p>
            </div>
          </div>

          <div class="faq-item" data-category="general">
            <button class="faq-question" onclick="toggleFAQ(this)">
              Which cities and regions does JobSpark cover?
              <span class="faq-chevron"><svg viewBox="0 0 12 12"><polyline points="2,4 6,8 10,4"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>JobSpark currently covers all major cities and regions across India, including Bangalore, Mumbai, Delhi NCR, Hyderabad, Chennai, Pune, and more. We also list remote and hybrid opportunities.</p>
            </div>
          </div>
        </div>

        <!-- Job Seekers -->
        <div class="faq-group" data-category="jobseekers">
          <div class="faq-group-title">👤 Job Seekers</div>

          <div class="faq-item" data-category="jobseekers">
            <button class="faq-question" onclick="toggleFAQ(this)">
              How do I apply for a job on JobSpark?
              <span class="faq-chevron"><svg viewBox="0 0 12 12"><polyline points="2,4 6,8 10,4"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>Simply create a free account, browse the jobs listing, and click "Apply Now" on any job that interests you. Fill in your details, attach your resume, and submit — it takes less than two minutes!</p>
            </div>
          </div>

          <div class="faq-item" data-category="jobseekers">
            <button class="faq-question" onclick="toggleFAQ(this)">
              How can I track my application status?
              <span class="faq-chevron"><svg viewBox="0 0 12 12"><polyline points="2,4 6,8 10,4"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>Head to <a href="my-applications.php">My Applications</a> in your dashboard. You'll see real-time statuses: Pending, Shortlisted, Interview Scheduled, Hired, or Rejected. You'll also receive email notifications when your status changes.</p>
            </div>
          </div>

          <div class="faq-item" data-category="jobseekers">
            <button class="faq-question" onclick="toggleFAQ(this)">
              Can I apply to multiple jobs at once?
              <span class="faq-chevron"><svg viewBox="0 0 12 12"><polyline points="2,4 6,8 10,4"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>Absolutely. There's no limit to how many jobs you can apply to. We recommend tailoring your application message for each role to increase your chances of getting shortlisted.</p>
            </div>
          </div>

          <div class="faq-item" data-category="jobseekers">
            <button class="faq-question" onclick="toggleFAQ(this)">
              Will employers be able to see my personal contact details?
              <span class="faq-chevron"><svg viewBox="0 0 12 12"><polyline points="2,4 6,8 10,4"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>Only employers whose job you have applied to can see your profile details such as email and phone. Your information is never shared publicly or sold to third parties.</p>
            </div>
          </div>

          <div class="faq-item" data-category="jobseekers">
            <button class="faq-question" onclick="toggleFAQ(this)">
              How do I withdraw an application?
              <span class="faq-chevron"><svg viewBox="0 0 12 12"><polyline points="2,4 6,8 10,4"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>Go to <a href="my-applications.php">My Applications</a>, find the job you want to withdraw from, and click the Remove button. Note that once an interview is scheduled, please inform the employer directly.</p>
            </div>
          </div>
        </div>

        <!-- Employers -->
        <div class="faq-group" data-category="employers">
          <div class="faq-group-title">🏢 Employers</div>

          <div class="faq-item" data-category="employers">
            <button class="faq-question" onclick="toggleFAQ(this)">
              How do I post a job listing?
              <span class="faq-chevron"><svg viewBox="0 0 12 12"><polyline points="2,4 6,8 10,4"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>Visit the <a href="post-job1.php">Post a Job</a> page, fill in the job title, company, location, salary, and description, then click Publish. Your listing goes live instantly and is visible to thousands of candidates.</p>
            </div>
          </div>

          <div class="faq-item" data-category="employers">
            <button class="faq-question" onclick="toggleFAQ(this)">
              How do I manage and review applications?
              <span class="faq-chevron"><svg viewBox="0 0 12 12"><polyline points="2,4 6,8 10,4"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>All applications are managed from the Admin Panel. You can update statuses (Pending, Shortlisted, Interview Scheduled, Hired, Rejected), schedule interviews directly, and remove candidates as needed.</p>
            </div>
          </div>

          <div class="faq-item" data-category="employers">
            <button class="faq-question" onclick="toggleFAQ(this)">
              Can I edit or close a job listing after posting?
              <span class="faq-chevron"><svg viewBox="0 0 12 12"><polyline points="2,4 6,8 10,4"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>Yes. From the Admin Panel, click Edit on any job to update the title, salary, description, or status. You can also change the status to Closed at any time to stop receiving new applications.</p>
            </div>
          </div>

          <div class="faq-item" data-category="employers">
            <button class="faq-question" onclick="toggleFAQ(this)">
              How do I schedule an interview with a candidate?
              <span class="faq-chevron"><svg viewBox="0 0 12 12"><polyline points="2,4 6,8 10,4"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>In the Admin Panel under Candidate Applications, change the application status to Interview Scheduled and pick a date and time using the date picker. The candidate will be notified automatically.</p>
            </div>
          </div>
        </div>

        <!-- Account -->
        <div class="faq-group" data-category="account">
          <div class="faq-group-title">🔐 Account & Security</div>

          <div class="faq-item" data-category="account">
            <button class="faq-question" onclick="toggleFAQ(this)">
              How do I create an account?
              <span class="faq-chevron"><svg viewBox="0 0 12 12"><polyline points="2,4 6,8 10,4"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>Click <a href="register1.php">Register</a> in the top navigation, fill in your name, email, and password, and you're in. Registration is free and takes under a minute.</p>
            </div>
          </div>

          <div class="faq-item" data-category="account">
            <button class="faq-question" onclick="toggleFAQ(this)">
              I forgot my password. What should I do?
              <span class="faq-chevron"><svg viewBox="0 0 12 12"><polyline points="2,4 6,8 10,4"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>On the <a href="login1.php">Login</a> page, click "Forgot Password?" and enter your registered email. You'll receive a reset link within a few minutes. Check your spam folder if you don't see it.</p>
            </div>
          </div>

          <div class="faq-item" data-category="account">
            <button class="faq-question" onclick="toggleFAQ(this)">
              How do I update my profile information?
              <span class="faq-chevron"><svg viewBox="0 0 12 12"><polyline points="2,4 6,8 10,4"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>Go to your <a href="dashboard.php">Dashboard</a> and click Edit Profile. You can update your name, email, phone, education, and other details at any time.</p>
            </div>
          </div>

          <div class="faq-item" data-category="account">
            <button class="faq-question" onclick="toggleFAQ(this)">
              How do I delete my account?
              <span class="faq-chevron"><svg viewBox="0 0 12 12"><polyline points="2,4 6,8 10,4"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>To permanently delete your account and all associated data, please contact us at 
                <!-- <a href="mailto:support@jobspark.in"> -->
                    support@jobspark.in</a> with the subject line "Account Deletion Request". We'll process it within 48 hours.</p>
            </div>
          </div>

          <div class="faq-item" data-category="account">
            <button class="faq-question" onclick="toggleFAQ(this)">
              Is my data safe on JobSpark?
              <span class="faq-chevron"><svg viewBox="0 0 12 12"><polyline points="2,4 6,8 10,4"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>Yes. All passwords are securely hashed and your personal data is never sold to third parties. We use session-based authentication and follow standard security best practices to keep your account safe.</p>
            </div>
          </div>
        </div>

        <!-- No results -->
        <div class="no-results" id="noResults">
          <p style="font-size:2rem;">🔍</p>
          <p>No questions match your search. Try a different keyword or <a href="mailto:support@jobspark.in" style="color:var(--accent);">contact us</a>.</p>
        </div>

      </div>

      <!-- Contact CTA -->
      <div class="contact-cta">
        <h2>Still have <em style="font-style:italic; color:var(--accent);">questions?</em></h2>
        <p>Our support team is happy to help. Reach out and we'll get back to you within 24 hours.</p>
        <div class="cta-buttons">
          <!-- <a href="mailto:support@jobspark.in" class="btn-primary">✉️ Email Support</a> -->
          <a href="jobs.php" class="btn-outline">Browse Jobs</a>
        </div>
      </div>
    </div>

    <footer class="footer">
      <div class="footer-container">
        <div class="footer-col">
          <h3>JobSpark</h3>
          <p style="font-size:14px;">Connecting talent with opportunity across India.</p>
        </div>
        <div class="footer-col">
          <h3>Job Seekers</h3>
          <ul>
            <li><a href="jobs.php">Browse Jobs</a></li>
            <li><a href="my-applications.php">My Applications</a></li>
            <li><a href="dashboard.php">Dashboard</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h3>Employers</h3>
          <ul>
            <li><a href="post-job.php">Post a Job</a></li>
            <li><a href="admin.php">Admin Panel</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h3>Support</h3>
          <ul>
            <li><a href="faq.php">FAQ</a></li>
            <li><a href="contact1.php">Contact Us</a></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        &copy; 2025 JobSpark. All rights reserved.
      </div>
    </footer>

    <script>
      function toggleFAQ(btn) {
        const item = btn.closest('.faq-item');
        const isOpen = item.classList.contains('open');
        document.querySelectorAll('.faq-item.open').forEach(el => el.classList.remove('open'));
        if (!isOpen) item.classList.add('open');
      }

      let activeCategory = 'all';

      function filterCategory(cat, btn) {
        activeCategory = cat;
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        filterFAQ();
      }

      function filterFAQ() {
        const query = document.getElementById('faqSearch').value.toLowerCase().trim();
        let anyVisible = false;

        document.querySelectorAll('.faq-group').forEach(group => {
          const groupCat = group.dataset.category;
          const showGroup = activeCategory === 'all' || activeCategory === groupCat;
          let groupHasVisible = false;

          group.querySelectorAll('.faq-item').forEach(item => {
            const question = item.querySelector('.faq-question').textContent.toLowerCase();
            const answer = item.querySelector('.faq-answer').textContent.toLowerCase();
            const matchesSearch = !query || question.includes(query) || answer.includes(query);
            const matchesCat = activeCategory === 'all' || item.dataset.category === activeCategory;

            if (matchesSearch && matchesCat) {
              item.style.display = '';
              groupHasVisible = true;
              anyVisible = true;
            } else {
              item.style.display = 'none';
              item.classList.remove('open');
            }
          });

          group.style.display = (showGroup && groupHasVisible) ? '' : 'none';
        });

        document.getElementById('noResults').classList.toggle('show', !anyVisible);
      }

      function initMobileNav() {
        const toggle = document.querySelector('.nav-toggle');
        const links = document.querySelector('.nav-links');
        const closeBtn = document.querySelector('.nav-close');
        if (!toggle || !links) return;
        toggle.addEventListener('click', () => {
          toggle.classList.toggle('open');
          links.classList.toggle('open');
        });
        if (closeBtn) {
          closeBtn.addEventListener('click', () => {
            toggle.classList.remove('open');
            links.classList.remove('open');
          });
        }
        document.querySelectorAll('.nav-links a').forEach(a => {
          a.addEventListener('click', () => {
            toggle.classList.remove('open');
            links.classList.remove('open');
          });
        });
      }

      document.addEventListener('DOMContentLoaded', initMobileNav);
    </script>
  </body>
</html>