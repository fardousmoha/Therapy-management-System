<?php
require_once __DIR__ . '/config/app.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Serena Therapy Management</title>
    <script>tailwind = { config: { corePlugins: { preflight: false } } };</script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="landing-page antialiased selection:bg-teal-100 selection:text-slate-900">
    <nav class="landing-nav">
        <a class="landing-brand" href="<?= APP_URL ?>/index.php">
            <span><i class="fa-solid fa-spa"></i></span>
            <b>Serena</b><small>Therapy Management</small>
        </a>
        <div class="landing-links">
            <a href="#doctors">Doctors</a>
            <a href="#patients">Patients</a>
            <a href="#testimonials">Testimonials</a>
            <a class="btn btn-outline-primary" href="<?= APP_URL ?>/auth/login.php">Login</a>
        </div>
    </nav>

    <header class="landing-hero">
        <img src="<?= APP_URL ?>/assets/images/therapy-hero.png" alt="Therapy clinic team with patient dashboard">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <span class="hero-kicker"><i class="fa-solid fa-shield-heart"></i> Serena Therapy Management</span>
            <h1>Modern therapy care, organized beautifully.</h1>
            <p>Manage patients, doctors, therapists, appointments, sessions, billing, records, and reports from one secure medical dashboard.</p>
            <div class="hero-actions">
                <a class="btn btn-primary btn-lg" href="<?= APP_URL ?>/auth/login.php">Open Dashboard</a>
                <a class="btn btn-light btn-lg" href="<?= APP_URL ?>/auth/register.php">Create Account</a>
            </div>
        </div>
        <div class="hero-stats">
            <div><strong>24/7</strong><span>Clinic access</span></div>
            <div><strong>5</strong><span>Role portals</span></div>
            <div><strong>100%</strong><span>Secure records</span></div>
        </div>
    </header>

    <section class="landing-section" id="doctors">
        <div class="section-heading">
            <span>Clinical teams</span>
            <h2>Doctors and therapists get calm, focused workspaces.</h2>
            <p>Every role sees the tools they need without clutter: schedules, notes, prescriptions, session progress, and alerts.</p>
        </div>
        <div class="feature-grid">
            <article class="feature-card doctor-card">
                <i class="fa-solid fa-user-doctor"></i>
                <h3>Doctor dashboard</h3>
                <p>Review appointments, patient history, medical notes, and prescription follow-ups in a professional clinical view.</p>
            </article>
            <article class="feature-card therapist-card">
                <i class="fa-solid fa-brain"></i>
                <h3>Therapy sessions</h3>
                <p>Track mood, goals, session notes, progress levels, and upcoming therapy plans with clean timelines.</p>
            </article>
            <article class="feature-card billing-card">
                <i class="fa-solid fa-file-invoice-dollar"></i>
                <h3>Billing control</h3>
                <p>Create invoices, monitor payment status, export reports, and keep the reception desk moving smoothly.</p>
            </article>
        </div>
    </section>

    <section class="patient-band" id="patients">
        <div>
            <span>Patient-first records</span>
            <h2>Profiles that tell the full care story.</h2>
            <p>Patient demographics, emergency contacts, therapy notes, medical history, uploaded reports, appointment history, QR IDs, and progress analytics stay connected.</p>
        </div>
        <div class="patient-card-stack">
            <div class="patient-mini-card"><i class="fa-solid fa-id-card"></i><strong>Smart patient ID</strong><small>Fast lookup and QR-ready records</small></div>
            <div class="patient-mini-card"><i class="fa-solid fa-chart-line"></i><strong>Progress timeline</strong><small>Mood, goals, and session trends</small></div>
            <div class="patient-mini-card"><i class="fa-solid fa-folder-open"></i><strong>Secure documents</strong><small>PDFs, images, and therapy files</small></div>
        </div>
    </section>

    <section class="landing-section" id="testimonials">
        <div class="section-heading">
            <span>Testimonials</span>
            <h2>Built for busy medical teams and reassuring patient care.</h2>
        </div>
        <div class="testimonial-grid">
            <article class="testimonial-card">
                <div class="quote-mark">“</div>
                <p>The dashboard gives our therapists a clear view of goals, notes, and next sessions without slowing down patient care.</p>
                <strong>Grace M.</strong><small>Senior Therapist</small>
            </article>
            <article class="testimonial-card">
                <div class="quote-mark">“</div>
                <p>Reception can book, reschedule, bill, and check reminders from one screen. The clinic feels much more organized.</p>
                <strong>Daniel K.</strong><small>Clinic Administrator</small>
            </article>
            <article class="testimonial-card">
                <div class="quote-mark">“</div>
                <p>Patients love that records, appointments, and care plans are consistent. It makes follow-up sessions easier.</p>
                <strong>Dr. Amina Y.</strong><small>Psychiatrist</small>
            </article>
        </div>
    </section>

    <footer class="landing-footer">
        <strong>Serena Therapy Management</strong>
        <span>Professional therapy management for clinics, hospitals, and mental health centers.</span>
        <a class="btn btn-primary" href="<?= APP_URL ?>/auth/login.php">Get Started</a>
    </footer>
</body>
</html>
