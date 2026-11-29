# Student Consultation Booking System (STIWK2014) — Full Multi-Role PHP Dummy Template

A complete, modular, PHP-ready dummy template covering **Student**, **Lecturer**, and **Admin** portals.
All client-side fake persistence has been removed—every form uses standard PHP `GET`/`POST`, `$_SESSION` flash alerts, and `// TODO:` markers ready for MySQL integration in XAMPP or Laragon.

## Demo Login Credentials (`login.php`)
- **Student:** ID `294812` / Password `student123` → redirects to `student/dashboard.php`
- **Lecturer:** ID `LEC101` / Password `lecturer123` → redirects to `lecturer/dashboard.php`
- **Admin:** ID `ADM001` / Password `admin123` → redirects to `admin/dashboard.php`

## Folder Structure

```text
consultation-booking-system-php-dummy/
├── index.php                        # Role-based entry redirect
├── login.php                        # Unified Login (Student, Lecturer, Admin)
├── config/
│   └── db.php                       # MySQLi connection template
├── database/
│   └── schema.sql                   # Full MySQL schema (users, slots, requests)
├── includes/
│   ├── sidebar.php                  # Role-aware sidebar navigation
│   └── topbar.php                   # Role-aware top header + notifications
├── student/
│   ├── dashboard.php                # Student Dashboard Overview
│   ├── slots.php                    # View Available Slots & Request Consultation
│   └── consultations.php            # My Consultations (Status tabs + Cancel)
├── lecturer/
│   ├── dashboard.php                # Lecturer Dashboard (Upcoming & Pending Summary)
│   ├── slots.php                    # Create & Manage Slots (Online/Face-to-Face)
│   └── requests.php                 # Approve, Reject (with remark), or Complete Requests
├── admin/
│   ├── dashboard.php                # System Overview & Analytics
│   ├── users.php                    # Manage Students & Lecturers
│   └── consultations.php            # Monitor All University Bookings
├── actions/
│   ├── login_process.php            # Unified authentication handler
│   ├── logout.php                   # Session destroy handler
│   ├── student_book_slot.php        # Book slot + Double-booking check (Mod 2)
│   ├── student_cancel_booking.php   # Cancel booking + release slot
│   ├── lecturer_create_slot.php     # Create slot (Mod 3: Online link / F2F location)
│   ├── lecturer_delete_slot.php     # Delete unbooked slot
│   ├── lecturer_update_request.php  # Approve / Reject / Mark Completed (Mod 1)
│   ├── admin_add_user.php           # Add Student or Lecturer account
│   └── admin_delete_user.php        # Delete user account
├── css/
│   ├── base.css, login.css, dashboard.css, slots.css, consultations.css, admin.css
└── js/
    └── ui.js                        # UI-only JS (modals, drawer, Online/F2F toggle, copy link)
```

## Quick Setup (XAMPP / Laragon)
1. Copy `consultation-booking-system-php-dummy/` into `htdocs/` (XAMPP) or `www/` (Laragon).
2. Start Apache and visit `http://localhost/consultation-booking-system-php-dummy/login.php`.
3. When ready for MySQL, import `database/schema.sql`, uncomment `config/db.php`, and replace `// TODO:` blocks with SQL queries.
