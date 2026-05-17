from pathlib import Path
from docx import Document
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT, WD_CELL_VERTICAL_ALIGNMENT
from docx.shared import Inches, Pt, RGBColor
from docx.oxml import OxmlElement
from docx.oxml.ns import qn

ROOT = Path(__file__).resolve().parents[1]
OUT = ROOT / "Serena_Therapy_Management_Project_Report.docx"
SHOT = ROOT / "report_assets" / "screenshots"

BLUE = "1D4ED8"
TEAL = "0F766E"
NAVY = "102A43"
MUTED = "62748E"
LIGHT = "EEF2FF"
MINT = "DDFCF6"
BLACK = "000000"
FONT = "Times New Roman"


def shade(cell, fill):
    tc_pr = cell._tc.get_or_add_tcPr()
    shd = OxmlElement("w:shd")
    shd.set(qn("w:fill"), fill)
    tc_pr.append(shd)


def borders(cell, color="D9E3EF", size="6"):
    tc_pr = cell._tc.get_or_add_tcPr()
    tc_borders = tc_pr.first_child_found_in("w:tcBorders")
    if tc_borders is None:
        tc_borders = OxmlElement("w:tcBorders")
        tc_pr.append(tc_borders)
    for edge in ("top", "left", "bottom", "right"):
        tag = "w:" + edge
        element = tc_borders.find(qn(tag))
        if element is None:
            element = OxmlElement(tag)
            tc_borders.append(element)
        element.set(qn("w:val"), "single")
        element.set(qn("w:sz"), size)
        element.set(qn("w:space"), "0")
        element.set(qn("w:color"), color)


def set_cell_text(cell, text, bold=False, color=None, size=9):
    cell.text = ""
    p = cell.paragraphs[0]
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER if len(str(text)) < 16 else WD_ALIGN_PARAGRAPH.LEFT
    run = p.add_run(str(text))
    run.bold = bold
    run.font.name = FONT
    run._element.rPr.rFonts.set(qn("w:eastAsia"), FONT)
    run.font.size = Pt(size)
    run.font.color.rgb = RGBColor.from_string(BLACK)
    cell.vertical_alignment = WD_CELL_VERTICAL_ALIGNMENT.CENTER
    borders(cell)


def add_table(doc, headers, rows, widths=None):
    table = doc.add_table(rows=1, cols=len(headers))
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    table.style = "Table Grid"
    for i, h in enumerate(headers):
        cell = table.rows[0].cells[i]
        set_cell_text(cell, h, bold=True, color=BLACK, size=11)
        shade(cell, "F2F2F2")
        if widths:
            cell.width = widths[i]
    for row in rows:
        cells = table.add_row().cells
        for i, value in enumerate(row):
            set_cell_text(cells[i], value, size=10.5)
            if widths:
                cells[i].width = widths[i]
    doc.add_paragraph()
    return table


def add_heading(doc, text, level=1):
    p = doc.add_heading(text, level=level)
    for run in p.runs:
        run.font.name = FONT
        run._element.rPr.rFonts.set(qn("w:eastAsia"), FONT)
        run.font.size = Pt(16 if level == 1 else 14)
        run.font.color.rgb = RGBColor.from_string(BLACK)
        run.font.bold = True
    return p


def para(doc, text="", bold_lead=None):
    p = doc.add_paragraph()
    p.paragraph_format.space_after = Pt(6)
    p.paragraph_format.line_spacing = 1.08
    if bold_lead:
        r = p.add_run(bold_lead)
        r.bold = True
        r.font.color.rgb = RGBColor.from_string(BLACK)
        p.add_run(text)
    else:
        p.add_run(text)
    for run in p.runs:
        run.font.name = FONT
        run._element.rPr.rFonts.set(qn("w:eastAsia"), FONT)
        run.font.size = Pt(12)
        run.font.color.rgb = RGBColor.from_string(BLACK)
    return p


def bullets(doc, items):
    for item in items:
        p = doc.add_paragraph(style="List Bullet")
        p.paragraph_format.space_after = Pt(2)
        r = p.add_run(item)
        r.font.name = FONT
        r._element.rPr.rFonts.set(qn("w:eastAsia"), FONT)
        r.font.size = Pt(12)
        r.font.color.rgb = RGBColor.from_string(BLACK)


def caption(doc, text):
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r = p.add_run(text)
    r.italic = True
    r.font.name = FONT
    r._element.rPr.rFonts.set(qn("w:eastAsia"), FONT)
    r.font.size = Pt(12)
    r.font.color.rgb = RGBColor.from_string(BLACK)


def add_screenshot(doc, filename, title):
    path = SHOT / filename
    if path.exists():
        p = doc.add_paragraph()
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p.add_run().add_picture(str(path), width=Inches(4.6))
        caption(doc, title)


def setup_doc():
    doc = Document()
    section = doc.sections[0]
    section.top_margin = Inches(0.55)
    section.bottom_margin = Inches(0.55)
    section.left_margin = Inches(0.65)
    section.right_margin = Inches(0.65)
    styles = doc.styles
    styles["Normal"].font.name = FONT
    styles["Normal"]._element.rPr.rFonts.set(qn("w:eastAsia"), FONT)
    styles["Normal"].font.size = Pt(12)
    styles["Normal"].font.color.rgb = RGBColor.from_string(BLACK)
    for name in ("Heading 1", "Heading 2", "Heading 3"):
        styles[name].font.name = FONT
        styles[name]._element.rPr.rFonts.set(qn("w:eastAsia"), FONT)
        styles[name].font.size = Pt(16 if name == "Heading 1" else 14)
        styles[name].font.color.rgb = RGBColor.from_string(BLACK)
        styles[name].font.bold = True
    return doc


doc = setup_doc()

# Cover Page
p = doc.add_paragraph()
p.alignment = WD_ALIGN_PARAGRAPH.CENTER
r = p.add_run("EAST AFRICA UNIVERSITY\nGALKACYO CAMPUS")
r.bold = True
r.font.name = FONT
r._element.rPr.rFonts.set(qn("w:eastAsia"), FONT)
r.font.size = Pt(16)
r.font.color.rgb = RGBColor.from_string(BLACK)
doc.add_paragraph()
p = doc.add_paragraph()
p.alignment = WD_ALIGN_PARAGRAPH.CENTER
r = p.add_run("THERAPY MANAGEMENT SYSTEM")
r.bold = True
r.font.name = FONT
r._element.rPr.rFonts.set(qn("w:eastAsia"), FONT)
r.font.size = Pt(16)
r.font.color.rgb = RGBColor.from_string(BLACK)
p = doc.add_paragraph()
p.alignment = WD_ALIGN_PARAGRAPH.CENTER
r = p.add_run("A Computer Science Project Report")
r.font.name = FONT
r._element.rPr.rFonts.set(qn("w:eastAsia"), FONT)
r.font.size = Pt(14)
r.font.color.rgb = RGBColor.from_string(BLACK)
doc.add_paragraph()
meta = [
    ("Student Name", "Fardous Hussein"),
    ("Supervisor", "Ahmed Abdicasis"),
    ("Department", "Computer Science"),
    ("Project Type", "Web-Based Therapy Management System"),
    ("Technologies", "PHP, MySQL, HTML, CSS, JavaScript, Bootstrap, Tailwind CDN, Chart.js"),
    ("Academic Year", "2026"),
]
add_table(doc, ["Item", "Details"], meta, [Inches(1.8), Inches(4.5)])
p = doc.add_paragraph()
p.alignment = WD_ALIGN_PARAGRAPH.CENTER
p.add_run("\nSubmitted in partial fulfillment of the requirements for a Computer Science project.").italic = True
doc.add_page_break()

# Preliminary Pages
add_heading(doc, "Declaration", 1)
para(doc, "I, Fardous Hussein, declare that this project report titled Therapy Management System is my original work and has not been submitted to any other institution for academic award. All materials and sources used have been acknowledged appropriately.")
para(doc, "\nSignature: _______________________        Date: _______________________")
add_heading(doc, "Approval Page", 1)
para(doc, "This project report has been submitted for examination with my approval as the university supervisor.")
para(doc, "\nSupervisor: Ahmed Abdicasis        Signature: _______________________        Date: _______________________")
add_heading(doc, "Dedication", 1)
para(doc, "This project is dedicated to my family, lecturers, classmates, and all healthcare workers who support mental health and therapy services in the community.")
add_heading(doc, "Acknowledgment", 1)
para(doc, "I thank Allah for strength and guidance throughout this project. I sincerely appreciate my supervisor, Ahmed Abdicasis, for academic guidance, and East Africa University, Galkacyo Campus, for providing a learning environment that made this work possible.")
doc.add_page_break()

add_heading(doc, "Abstract", 1)
para(doc, "The Therapy Management System is a web-based application developed to improve the management of therapy clinics, mental health centers, and hospital therapy departments. The system supports patient records, therapist and doctor management, appointment scheduling, therapy sessions, billing, reports, notifications, and secure user authentication. The project was implemented using PHP, MySQL, HTML, CSS, JavaScript, Bootstrap, Tailwind CDN, Font Awesome, and Chart.js. The system applies role-based access, prepared statements, password hashing, CSRF protection, and responsive user interface design. Testing showed that the system can reduce manual record handling, improve data retrieval, support faster appointment tracking, and present clinic performance through dashboard analytics.")

add_heading(doc, "Table of Contents", 1)
toc = [
    "Declaration", "Approval Page", "Dedication", "Acknowledgment", "Abstract",
    "List of Tables", "List of Figures", "List of Abbreviations",
    "Chapter One: Introduction", "Chapter Two: Literature Review",
    "Chapter Three: System Analysis and Design / Methodology",
    "Chapter Four: System Implementation and Results",
    "Chapter Five: Conclusion and Recommendations"
]
for item in toc:
    para(doc, item)
add_heading(doc, "List of Tables", 1)
for item in [
    "Table 2.1: Existing Systems Comparison",
    "Table 3.1: Functional Requirements",
    "Table 3.2: Non-Functional Requirements",
    "Table 3.3: Database Tables",
    "Table 4.1: Test Cases and Results",
]:
    para(doc, item)
add_heading(doc, "List of Figures", 1)
for item in [
    "Figure 3.1: System Architecture",
    "Figure 3.2: Use Case Overview",
    "Figure 3.3: Entity Relationship Overview",
    "Figures 4.1-4.6: System Screenshots",
]:
    para(doc, item)
add_heading(doc, "List of Abbreviations", 1)
add_table(doc, ["Abbreviation", "Meaning"], [
    ("CRUD", "Create, Read, Update, Delete"),
    ("DBMS", "Database Management System"),
    ("ERD", "Entity Relationship Diagram"),
    ("UI/UX", "User Interface / User Experience"),
    ("PDO", "PHP Data Objects"),
    ("CSRF", "Cross-Site Request Forgery"),
])
doc.add_page_break()

# Chapter 1
add_heading(doc, "CHAPTER ONE - INTRODUCTION", 1)
add_heading(doc, "1.1 Background of the Study", 2)
para(doc, "Therapy clinics and mental health centers manage sensitive patient data, appointments, therapist schedules, session notes, billing, and reports. In many small and medium healthcare facilities, these activities are handled manually or through scattered digital files, which can cause delays, duplication, and difficulty in retrieving patient history. A web-based Therapy Management System offers a centralized platform for improving clinical administration and patient care.")
add_heading(doc, "1.2 Problem Statement", 2)
para(doc, "Manual therapy clinic management creates challenges such as misplaced patient files, slow appointment scheduling, weak billing tracking, limited reporting, and lack of secure role-based access. These problems reduce efficiency and may affect service quality.")
add_heading(doc, "1.3 Objectives of the Project", 2)
para(doc, "General Objective: To design and implement a secure web-based Therapy Management System for managing therapy clinic operations.")
bullets(doc, [
    "To create patient, doctor, therapist, appointment, session, and billing modules.",
    "To implement secure login, user roles, and activity tracking.",
    "To provide dashboard analytics, reports, and responsive user interfaces.",
    "To store clinic data in a structured MySQL database.",
])
add_heading(doc, "1.4 Research Questions", 2)
bullets(doc, [
    "How can therapy clinic records be managed more efficiently?",
    "What modules are required for a complete therapy management platform?",
    "How can system security and role permissions protect sensitive clinic data?",
])
add_heading(doc, "1.5 Scope of the Project", 2)
para(doc, "The project covers patient records, doctor records, therapist records, appointments, therapy sessions, invoices, payments, reports, notifications, medical file uploads, and user management. It is designed for deployment on XAMPP using PHP and MySQL.")
add_heading(doc, "1.6 Significance of the Project", 2)
para(doc, "The system benefits clinics by reducing paperwork, improving record retrieval, supporting appointment planning, tracking therapy progress, and generating useful reports for administration.")
add_heading(doc, "1.7 Limitations of the Project", 2)
para(doc, "The current version runs on a local web server and does not include real SMS gateways, online payment integration, or mobile application deployment.")
add_heading(doc, "1.8 Definition of Key Terms", 2)
add_table(doc, ["Term", "Definition"], [
    ("Therapy Session", "A scheduled patient-therapist treatment meeting."),
    ("Dashboard", "A visual summary of important clinic statistics."),
    ("Role-Based Access", "Permission control based on user responsibilities."),
    ("Invoice", "A billing document showing patient charges and tax."),
])
add_heading(doc, "1.9 Organization of the Report", 2)
para(doc, "Chapter One introduces the project. Chapter Two reviews existing systems and related technologies. Chapter Three explains methodology, requirements, and design. Chapter Four presents implementation and results. Chapter Five concludes the report and recommends future improvements.")
doc.add_page_break()

# Chapter 2
add_heading(doc, "CHAPTER TWO - LITERATURE REVIEW", 1)
add_heading(doc, "2.1 Introduction", 2)
para(doc, "This chapter reviews existing clinic management systems, related applications, technologies, theoretical concepts, and research gaps relevant to therapy management.")
add_heading(doc, "2.2 Overview of the Existing System", 2)
para(doc, "Traditional therapy centers often use paper files, notebooks, spreadsheets, and phone-based appointment reminders. These tools are simple but do not provide integrated reporting, secure access, or reliable data sharing among authorized staff.")
add_heading(doc, "2.3 Review of Related Studies", 2)
para(doc, "Related healthcare management projects show that electronic record systems improve storage, retrieval, reporting, and decision-making. Mental health systems specifically require confidentiality, clear progress tracking, and structured treatment notes.")
add_heading(doc, "2.4 Technologies Used in Similar Systems", 2)
para(doc, "Similar systems commonly use web technologies such as PHP, Laravel, JavaScript frameworks, MySQL, PostgreSQL, Bootstrap, and charting libraries. Authentication, encrypted passwords, access control, and audit logs are standard security features.")
add_heading(doc, "2.5 Theoretical Framework", 2)
para(doc, "The project is guided by information systems theory, where input data such as patient details and appointments are processed into useful outputs such as reports, dashboards, invoices, and therapy progress summaries.")
add_heading(doc, "2.6 Conceptual Framework", 2)
add_table(doc, ["Input", "Process", "Output"], [
    ("Patient, therapist, doctor, invoice, appointment data", "Validation, storage, scheduling, reporting, access control", "Profiles, dashboards, reports, invoices, session history"),
])
add_heading(doc, "2.7 Research Gap", 2)
para(doc, "Many small clinics lack an affordable, local, web-based therapy management system that combines patients, therapists, doctors, sessions, billing, reports, and secure access in one platform.")
add_heading(doc, "Existing Systems Comparison", 2)
add_table(doc, ["System Type", "Strengths", "Weaknesses"], [
    ("Paper Records", "Low cost and easy to start", "Hard to search, insecure, slow reporting"),
    ("Spreadsheets", "Simple digital storage", "Weak access control and limited automation"),
    ("General Hospital ERP", "Broad hospital functions", "May be expensive and less therapy-focused"),
    ("Proposed System", "Therapy-centered, secure, responsive, modular", "Requires server setup and database maintenance"),
])
add_heading(doc, "2.8 Summary of Literature Review", 2)
para(doc, "The literature supports the need for an integrated system that improves record accuracy, appointment control, billing transparency, and management reporting in therapy centers.")
doc.add_page_break()

# Chapter 3
add_heading(doc, "CHAPTER THREE - SYSTEM ANALYSIS AND DESIGN / METHODOLOGY", 1)
add_heading(doc, "3.1 Introduction", 2)
para(doc, "This chapter describes the methodology, requirements, feasibility, system design, architecture, tools, database design, and testing approach.")
add_heading(doc, "3.2 Research Methodology", 2)
para(doc, "The project used an iterative prototyping methodology. Requirements were identified, a database schema was prepared, core modules were implemented, and the user interface was improved through repeated testing.")
add_heading(doc, "3.3 Requirement Analysis", 2)
add_table(doc, ["Functional Requirement", "Description"], [
    ("Authentication", "Users log in securely and access modules by role."),
    ("Patient Management", "Create, view, update, delete, search, and filter patients."),
    ("Appointments", "Book and track appointments by date, time, patient, and status."),
    ("Therapy Sessions", "Record therapy type, notes, goals, progress, and next session."),
    ("Billing", "Generate invoices and monitor payment status."),
    ("Reports", "Show charts, statistics, and exports."),
])
add_table(doc, ["Non-Functional Requirement", "Description"], [
    ("Security", "Prepared statements, hashing, CSRF protection, and role checks."),
    ("Usability", "Modern responsive dashboard with clear navigation."),
    ("Performance", "Fast local MySQL queries and searchable tables."),
    ("Maintainability", "Organized folders, reusable templates, and shared configuration."),
])
add_heading(doc, "3.4 Feasibility Study", 2)
para(doc, "Technical Feasibility: The system uses common web technologies supported by XAMPP. Economic Feasibility: Open-source tools reduce cost. Operational Feasibility: Clinic staff can use familiar web forms, tables, and dashboards.")
add_heading(doc, "3.5 System Design", 2)
para(doc, "Use Case Overview: Admin manages users, patients, doctors, therapists, appointments, sessions, billing, files, reports, and settings. Doctors and therapists manage clinical records. Receptionists manage bookings and billing.")
add_table(doc, ["Diagram", "Textual Representation"], [
    ("Use Case", "Admin -> manage users/modules; Therapist -> sessions/notes; Doctor -> consultations; Receptionist -> appointments/billing; Patient -> profile access."),
    ("Activity", "Login -> dashboard -> select module -> validate form -> save/update record -> log activity -> display result."),
    ("Sequence", "User submits form -> PHP controller validates CSRF -> PDO executes query -> database returns result -> UI updates."),
    ("Class", "User, Role, Patient, Doctor, Therapist, Appointment, TherapySession, Invoice, Notification, MedicalRecord."),
    ("ERD", "Roles connect to Users; Patients connect to Appointments, Therapy Sessions, Invoices, and Medical Records; Therapists connect to Patients and Sessions."),
])
add_heading(doc, "Database Design", 2)
add_table(doc, ["Table", "Purpose"], [
    ("users / roles", "Authentication and authorization"),
    ("patients", "Patient biodata, medical history, therapy focus, goals, and status"),
    ("doctors / therapists", "Clinical staff information and availability"),
    ("appointments", "Booking date, time, patient, and status"),
    ("therapy_sessions", "Therapy progress, notes, goals, and next session"),
    ("invoices / payments", "Billing and payment tracking"),
    ("notifications / activity_logs", "Alerts and audit trail"),
    ("medical_records", "Uploaded patient documents"),
])
add_heading(doc, "3.6 Development Tools and Technologies", 2)
para(doc, "The system was developed using PHP, MySQL, HTML5, CSS3, JavaScript, Bootstrap 5, Tailwind CDN, Font Awesome, Chart.js, DataTables, and XAMPP.")
add_heading(doc, "3.7 System Architecture", 2)
add_table(doc, ["Layer", "Components"], [
    ("Presentation Layer", "Landing page, dashboard, forms, tables, modals, charts"),
    ("Application Layer", "PHP modules, API endpoints, authentication, validation"),
    ("Data Layer", "MySQL database accessed through PDO"),
])
add_heading(doc, "3.8 Testing Methods", 2)
para(doc, "Testing included login testing, CRUD testing, form validation, database relationship testing, report display testing, and responsive interface checking.")
add_heading(doc, "3.9 Summary", 2)
para(doc, "The system design provides a modular and secure foundation suitable for therapy clinic administration.")
doc.add_page_break()

# Chapter 4
add_heading(doc, "CHAPTER FOUR - SYSTEM IMPLEMENTATION AND RESULTS", 1)
add_heading(doc, "4.1 Introduction", 2)
para(doc, "This chapter presents implementation details, user interface design, database implementation, testing results, screenshots, and discussion.")
add_heading(doc, "4.2 System Implementation", 2)
para(doc, "The system was implemented as a PHP web application running on XAMPP. Shared templates provide the sidebar, top navigation, footer scripts, and responsive design. CRUD operations are handled through secure PHP endpoints and PDO database access.")
add_heading(doc, "4.3 User Interface Design", 2)
para(doc, "The interface uses a hospital-style dashboard with cards, sidebar navigation, sticky top bar, dark mode, searchable tables, modal forms, charts, and responsive layouts.")
add_screenshot(doc, "01_landing.png", "Figure 4.1: Serena Therapy Management landing page")
add_screenshot(doc, "02_login.png", "Figure 4.2: Secure login page")
add_screenshot(doc, "03_dashboard.png", "Figure 4.3: Admin dashboard")
add_heading(doc, "4.4 Database Implementation", 2)
para(doc, "The database contains structured tables for users, roles, patients, doctors, therapists, appointments, sessions, invoices, payments, notifications, files, schedules, messages, and audit logs. Foreign keys enforce relationships where appropriate.")
add_screenshot(doc, "04_patients.png", "Figure 4.4: Patient management module")
add_screenshot(doc, "05_appointments.png", "Figure 4.5: Appointment management module")
add_screenshot(doc, "06_sessions.png", "Figure 4.6: Therapy sessions module")
add_screenshot(doc, "07_billing.png", "Figure 4.7: Billing module")
add_screenshot(doc, "08_reports.png", "Figure 4.8: Reports and analytics module")
add_heading(doc, "4.5 Testing and Results", 2)
add_table(doc, ["Test Case", "Expected Result", "Actual Result", "Status"], [
    ("Login with valid user", "Dashboard opens", "Dashboard opened", "Pass"),
    ("Add patient", "Patient is saved", "Record saved and displayed", "Pass"),
    ("Search patient", "Matching rows shown", "Search filtered records", "Pass"),
    ("Add invoice", "Invoice appears in billing", "Invoice displayed", "Pass"),
    ("Open reports", "Charts and exports visible", "Reports loaded", "Pass"),
])
add_heading(doc, "4.6 System Screenshots", 2)
para(doc, "The screenshots above demonstrate the major implemented pages: landing page, login, dashboard, patients, appointments, sessions, billing, and reports.")
add_heading(doc, "4.7 Discussion of Results", 2)
para(doc, "The implemented system achieved the main objectives. It centralized therapy clinic data, improved appointment tracking, enabled therapy progress recording, supported billing, and provided dashboard analytics. Security features also protect access to sensitive clinic data.")
add_heading(doc, "4.8 Summary", 2)
para(doc, "Chapter Four confirmed that the system was successfully implemented and tested with sample clinic data.")
doc.add_page_break()

# Chapter 5
add_heading(doc, "CHAPTER FIVE - CONCLUSION AND RECOMMENDATIONS", 1)
add_heading(doc, "5.1 Introduction", 2)
para(doc, "This chapter summarizes the project, presents the conclusion, and recommends future improvements.")
add_heading(doc, "5.2 Summary of the Project", 2)
para(doc, "The Therapy Management System was developed to manage patients, doctors, therapists, appointments, sessions, billing, reports, files, notifications, and users in a secure web-based environment.")
add_heading(doc, "5.3 Conclusion", 2)
para(doc, "The project demonstrates that a therapy clinic can improve service organization by replacing fragmented manual processes with a centralized digital platform. The system is responsive, secure, and suitable for local deployment on XAMPP.")
add_heading(doc, "5.4 Recommendations", 2)
bullets(doc, [
    "Clinics should train users before full deployment.",
    "Regular database backups should be performed.",
    "Access permissions should be reviewed regularly.",
    "The system should be hosted on a secure server for production use.",
])
add_heading(doc, "5.5 Future Enhancements", 2)
bullets(doc, [
    "SMS and email gateway integration for reminders.",
    "Online payment integration.",
    "Patient mobile portal.",
    "Advanced analytics and AI-assisted therapy insights.",
    "Cloud backup and multi-branch clinic support.",
])

doc.save(OUT)
print(OUT)
