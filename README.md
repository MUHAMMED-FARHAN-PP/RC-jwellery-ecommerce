# EduSpark K-10 E-Learning Platform (PHP Laravel)

A modern, full-featured, and kid-friendly e-learning platform built with **PHP 8.5+** and **Laravel 13**, specifically designed for **1st to 10th Standard** school students, certified mentors, and platform administrators.

---

## 🌟 Key Features Overview

### 1. 👑 Super Admin Panel
- **Dashboard**: Real-time KPIs for Total Revenue, Total Students, Active Mentors, Pending Verifications, and Active Live Classes. Recent transactions and student signups.
- **Course Management**: Create, edit, publish/draft courses. Assign standard (1st to 10th), subject, and mentor. Set pricing or 100% free access.
- **Logo & Branding Customization**: Upload site logo, browser favicon, and UPI QR code directly. Configure site title, tagline, support phone/email, and currency symbol.
- **Subject Management**: Curriculum grouped by Standards (Grade 1 to 10). Add, edit, and toggle subjects with custom icons and color badges.
- **User Management**: Manage Students, Mentors, and Administrators. Filter by standard and role. One-click account activation / deactivation toggle.
- **Verifications**: Review pending mentor applications with qualifications and bio. One-click **Approve** or **Reject**.
- **Payment Management**: Complete financial audit trail. View transaction IDs, student receipts, approve pending UPI payments to instantly unlock course access, or manually grant free scholarships.

### 2. 👩‍🏫 Mentor / Teacher Portal
- **Enrolled Students List**: View all active student purchasers per course with their attendance rate and quick message shortcut.
- **Attendance Management**: Mark daily student attendance (Present, Absent, Late) with optional remarks for any date.
- **Exam Scheduling & Grading**: Schedule quizzes/exams, set duration, total marks, pass marks, instructions, and upload Question Paper PDFs. Review student answer sheets and grade them with custom feedback.
- **Live Class Features**: Schedule live classes with built-in interactive **Jitsi Meet** video rooms (or Zoom / Google Meet links). Studio view with one-click **"Go LIVE"** and **"End Class"** controls.
- **Recorded Class Features**: Add video lessons (YouTube embed, Vimeo, direct MP4) organized by chapters and units.
- **Notes Upload (PDF)**: Upload study worksheets and revision notes strictly in PDF format.
- **Doubts Forum**: Respond to student questions with explanations and attachments.
- **Messages**: Direct real-time chat with enrolled students and Super Admin.
- **Strict Access Control**: Live classes, recorded lessons, and notes are accessible **strictly to course purchasers only**.

### 3. 🎒 Student Portal ("Simple Mode" for 1st - 10th Standard)
- **Class Standard Selection**: Upon login or at any time, students select their grade (**Class 1** to **Class 10**).
- **Grade-Scoped View**: When a student selects e.g. **1st Standard**, the platform **only shows 1st Standard subjects, courses, and mentors**.
- **Simple Mode UI**: Clean, cheerful, vibrant, high-contrast kid-friendly design with large buttons, friendly icons, and encouraging emoji feedback.
- **Course Purchase / Enrollment**: Seamless checkout with simulated instant card pay or UPI receipt upload.
- **Daily Attendance Marking**: One-click **"Mark Attendance Today ⭐"** button with gold star streak rewards.
- **Notes Downloading (PDF)**: Printable worksheets and study PDFs for enrolled courses.
- **Doubt Asking Feature**: Students can ask questions, upload notebook photos, and receive answers from their mentor.
- **Exams & Scorecards**: View test papers, submit written answers or answer sheet photos/PDFs, and receive evaluated grades.
- **Interactive Live Classroom**: Built-in 1-click video classroom join button.

---

## 🔑 Default Demo Accounts

All accounts use the password: `password`

| Role | Email | Password | Details |
|---|---|---|---|
| **Super Admin** | `admin@elearn.test` | `password` | Full administrative control |
| **Primary Mentor** | `anita@elearn.test` | `password` | Teaches Class 1 Math & Primary Science |
| **Middle School Mentor** | `rahul@elearn.test` | `password` | Teaches STEM & Class 10 Math |
| **Applicant Mentor** | `vikram@elearn.test` | `password` | Pending admin verification |
| **Student (1st Standard)** | `rohan@elearn.test` | `password` | Rohan Sharma (Class 1) |
| **Student (5th Standard)** | `aarav@elearn.test` | `password` | Aarav Patel (Class 5) |
| **Student (10th Standard)** | `sneha@elearn.test` | `password` | Sneha Gupta (Class 10) |

*Tip: The login page includes **1-Click Instant Demo Login Buttons** for instant access without typing credentials!*

---

## 🚀 How to Run the Application

Start the Laravel development server:
```bash
php artisan serve
```
Then open your browser and navigate to:
```
http://127.0.0.1:8000
```
