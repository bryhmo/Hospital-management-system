# Hospital Management System

A comprehensive web-based hospital management system built with PHP, MySQL, and Tailwind CSS. This system streamlines operations across patient management, appointments, prescriptions, laboratory testing, billing, rehabilitation, and staff coordination.

## 🏥 Project Overview

The Hospital Management System is designed to centralize and automate key hospital operations, providing role-based access for different user types including administrators, doctors, nurses, therapists, lab technicians, and patients.

### Key Features

- **Patient Management** - Comprehensive patient records with demographics, medical history, and activity tracking
- **Appointment Scheduling** - Doctor-patient appointment management with status tracking
- **Prescriptions & Pharmacy** - Drug inventory management, prescription creation, and pharmaceutical tracking
- **Laboratory Testing** - Lab test ordering, result tracking, and patient notifications
- **Rehabilitation Sessions** - Therapy session scheduling and progress monitoring
- **Billing & Payments** - Invoice generation, payment tracking, and financial reporting
- **Care Teams** - Multi-disciplinary team management for patient care coordination
- **User Authentication** - Secure login with role-based access control
- **Notifications** - Real-time notification system for critical updates
- **Audit Logs** - Complete activity logging for compliance and security
- **Reports & Analytics** - Comprehensive reporting with CSV/JSON export capabilities

## 📁 Project Structure

```
hospital_management_system/
├── app/
│   ├── config/
│   │   ├── config.php              # Application configuration
│   │   ├── database.php            # Database connection
│   │   └── email.php               # Email configuration
│   ├── controllers/
│   │   ├── AppointmentController.php
│   │   ├── AssessmentController.php
│   │   ├── BillingController.php
│   │   ├── CareTeamController.php
│   │   ├── InvoiceController.php
│   │   ├── LabTestController.php
│   │   ├── NotificationController.php
│   │   ├── PatientController.php
│   │   ├── PharmacyController.php
│   │   ├── PrescriptionController.php
│   │   ├── PrescriptionItemController.php
│   │   ├── RehabController.php
│   │   ├── ReportController.php
│   │   ├── StaffController.php
│   │   ├── TreatmentPlanController.php
│   │   ├── UserController.php
│   │   └── NurseAssignmentController.php
│   ├── helpers/
│   │   ├── auth.php                # Authentication utilities
│   │   ├── email.php               # Email helper with PHPMailer
│   │   ├── logger.php              # Activity logging
│   │   └── notification_helper.php # Notification system
│   ├── models/
│   │   ├── Appointment.php
│   │   ├── Assessment.php
│   │   ├── AuditLog.php
│   │   ├── Billing.php
│   │   ├── CareTeam.php
│   │   ├── LabTest.php
│   │   ├── Notification.php
│   │   ├── Patient.php
│   │   ├── PharmacyInventory.php
│   │   ├── Prescription.php
│   │   ├── PrescriptionItem.php
│   │   ├── Rehabilitation.php
│   │   ├── Staff.php
│   │   ├── SupportContact.php
│   │   ├── TreatmentPlan.php
│   │   ├── User.php
│   │   └── NurseAssignment.php
├── view/
│   ├── layouts/
│   │   ├── header.php
│   │   ├── sidebar.php
│   │   └── footer.php
│   ├── auth/
│   │   ├── login.php
│   │   ├── register.php
│   │   ├── forgot_password.php
│   │   └── reset_password.php
│   ├── appointments/
│   ├── assessments/
│   ├── billing/
│   ├── care_teams/
│   ├── dashboard/
│   ├── lab_tests/
│   ├── patients/
│   ├── pharmacy/
│   ├── prescriptions/
│   ├── profile/
│   ├── rehab/
│   ├── reports/
│   ├── staffs/
│   ├── support_contacts/
│   ├── treatment_plans/
│   ├── index.php               # Landing page
│   └── unauthorized.php        # Access denied page
├── fpdf/                       # PDF generation library (FPDF 1.86)
├── public/
│   ├── .htaccess              # URL rewriting rules
│   ├── index.php              # Entry point
│   └── assets/
│       ├── css/
│       └── js/
├── logs/                      # Application logs
├── vendor/                    # Composer dependencies
├── database.sql              # Database schema
├── composer.json             # PHP dependencies
└── README.md                 # This file
```

## 🗄️ Database Schema

The system uses 20+ relational tables including:

- **users** - User accounts with authentication
- **patients** - Patient profiles and demographics
- **staff** - Staff/healthcare provider information
- **appointments** - Appointment scheduling
- **prescriptions** - Prescription records
- **prescription_items** - Individual prescription drugs
- **pharmacy_inventory** - Drug inventory management
- **lab_tests** - Laboratory test orders and results
- **assessments** - Patient psychological assessments
- **treatment_plans** - Customized treatment protocols
- **rehabilitation_sessions** - Therapy sessions
- **billing** - Invoice and billing records
- **payments** - Payment transactions
- **care_teams** - Multi-disciplinary care teams
- **notifications** - User notification records
- **audit_logs** - Activity logging

See `database.sql` for complete schema details.

## 🔐 User Roles & Permissions

| Role | Permissions |
|------|-------------|
| **Admin** | Full system access, user management, reports, audit logs |
| **Doctor** | Patient management, appointments, prescriptions, treatment plans |
| **Nurse** | Patient care, appointments, nursing notes, vital signs |
| **Therapist** | Rehabilitation sessions, treatment plans, patient assessments |
| **Lab Technician** | Lab test management, result entry, inventory tracking |
| **Pharmacist** | Pharmacy inventory, prescription fulfillment |
| **Patient** | View own records, schedule appointments, access prescriptions |

## 🛠️ Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3 (Tailwind CSS), JavaScript
- **PDF Generation**: FPDF 1.86
- **Email**: PHPMailer 6.12+
- **Dependency Management**: Composer
- **Web Server**: Apache with mod_rewrite

## 📦 Installation

### Prerequisites

- PHP >= 5.5.0
- MySQL >= 5.7
- Composer
- Apache with mod_rewrite enabled
- XAMPP or similar local development environment

### Setup Steps

1. **Clone or extract the project**
   ```bash
   cd hospital_management_system
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Create database**
   ```bash
   mysql -u root -p < database.sql
   ```

4. **Configure environment**
   - Update `app/config/config.php` with your app settings
   - Update `app/config/database.php` with your database credentials
   - Update `app/config/email.php` with SMTP settings

5. **Set file permissions**
   ```bash
   chmod 755 public/
   chmod 755 logs/
   ```

6. **Access the application**
   - Navigate to `http://localhost/hospital_management_system/public/`
   - Default admin credentials are set in the database setup

## 🚀 Usage

### User Authentication

- Users log in via `view/auth/login.php`
- Password reset functionality available via `view/auth/forgot_password.php`
- Session management handled by `app/helpers/auth.php`

### Key Workflows

#### Patient Registration
1. Admin creates user account
2. Link user to patient profile via PatientController
3. Patient can access their dashboard and personal information

#### Appointment Scheduling
1. Doctor/patient initiates appointment via AppointmentController
2. Notifications sent to involved parties
3. Appointment tracked and linked to prescriptions/assessments

#### Prescription Management
1. Doctor creates prescription via PrescriptionController
2. Prescription items (drugs) added via PrescriptionItemController
3. Pharmacy fulfills prescription from inventory
4. Patient receives notification

#### Laboratory Testing
1. Doctor orders lab test via LabTestController
2. Lab technician performs test and enters results
3. Patient notified of results
4. Results linked to patient record

#### Billing & Payments
1. Invoices created via BillingController
2. Payments recorded via InvoiceController
3. Financial reports generated for analysis

## 📊 Features in Detail

### Patient Management
- Complete patient demographics and medical history
- Multiple contact persons (emergency contacts)
- Activity summary (appointments, prescriptions, assessments, etc.)
- Medical billing history and balance tracking
- Nurse assignment tracking

### Appointments
- Schedule appointments with doctors
- Track appointment status (scheduled, completed, cancelled)
- Link appointments to prescriptions and assessments
- Role-based appointment visibility

### Prescriptions
- Create detailed prescriptions with multiple drugs
- Track prescription status and fulfillment
- Maintain drug dosage and duration information
- Link prescriptions to appointments

### Laboratory Tests
- Order lab tests with specific test names
- Track test status (pending, completed)
- Record lab results with timestamps
- Maintain test history per patient

### Rehabilitation
- Schedule therapy sessions
- Track session progress and notes
- Record therapy type and therapist assignments
- Monitor rehabilitation outcomes

### Care Teams
- Create multi-disciplinary care teams
- Assign staff and patients to teams
- Track team composition and responsibilities
- Facilitate coordinated patient care

### Notifications
- Real-time user notifications
- Notification categorization by type
- Mark notifications as read
- Notification history tracking

### Reporting & Analytics
- Generate comprehensive reports
- Filter by date ranges and categories
- Export data to CSV/JSON formats
- Dashboard analytics with charts

## 🔒 Security Features

- **Password Security**: Hashed passwords using PHP password_hash()
- **Session Management**: Secure session handling with timeout
- **Input Validation**: Server-side validation on all forms
- **SQL Injection Prevention**: Prepared statements throughout
- **CSRF Protection**: Token validation on forms
- **Role-Based Access Control**: Fine-grained permission checking
- **Audit Logging**: Complete activity tracking for compliance
- **Email Security**: PHPMailer with TLS/SSL support

## 📝 API Endpoints

### Notifications
- `GET /app/controllers/NotificationController.php?get_notifications` - Fetch user notifications
- `GET /app/controllers/NotificationController.php?mark_read={id}` - Mark notification as read
- `GET /app/controllers/NotificationController.php?mark_all_read` - Mark all as read

### Reports
- `POST /view/reports/reports.php` - Generate reports
- `POST /app/controllers/ReportController.php` - Export reports (CSV/JSON)

### Treatment Plans
- `GET /app/controllers/get_treatment_plans.php?patient_id={id}` - Fetch patient treatment plans

## 🐛 Troubleshooting

### Database Connection Issues
- Verify MySQL is running
- Check database credentials in `app/config/database.php`
- Ensure database user has proper permissions

### Email Not Sending
- Check SMTP settings in `app/config/email.php`
- Verify PHPMailer is installed via Composer
- Check email logs in `logs` directory

### Permission Errors
- Ensure `logs` directory is writable: `chmod 755 logs/`
- Check Apache has read/write permissions

### Session Issues
- Clear browser cookies and try again
- Verify `session.save_path` is writable in php.ini
- Check session timeout settings in config.php

## 📧 Email Configuration

Email notifications are sent via `app/helpers/email.php` using PHPMailer. Configure SMTP settings in `app/config/email.php`:

```php
[
    'host'     => 'smtp.gmail.com',
    'port'     => 587,
    'username' => 'your-email@gmail.com',
    'password' => 'your-app-password',
    'debug'    => false
]
```

## 📄 PDF Generation

The system uses FPDF for PDF generation. Examples:
- Invoice PDF generation in InvoiceController
- Report exports with PDF option

## 🧪 Logging

Activity logs are recorded in `logs` directory:
- User actions tracked via `app/helpers/logger.php`
- Comprehensive audit trail for compliance
- Access audit logs via admin dashboard `view/dashboard/audit_logs.php`

## 📱 Responsive Design

The frontend uses Tailwind CSS for a responsive, mobile-friendly design:
- Mobile-optimized navigation
- Touch-friendly interface elements
- Responsive data tables with overflow handling
- Adaptive grid layouts

## 🎯 Future Enhancements

- Mobile application (iOS/Android)
- Advanced analytics and predictive insights
- Telemedicine integration
- Electronic health records (EHR) standards compliance
- Multi-language support
- API-first architecture
- Real-time collaboration features

## 📞 Support

For issues, questions, or contributions:
1. Check existing documentation
2. Review `app/helpers` for utility functions
3. Check model implementations in `app/models`
4. Review controller logic in `app/controllers`

## 📄 License

This project is provided as-is for educational and healthcare management purposes.

## 🤝 Contributing

Contributions are welcome! Please follow these guidelines:
1. Create a feature branch
2. Make your changes with clear commit messages
3. Test thoroughly
4. Submit a pull request with documentation

## ✅ System Requirements Compliance

- ✅ Role-based access control
- ✅ Data encryption (passwords)
- ✅ Audit logging for compliance
- ✅ Secure session management
- ✅ Input validation and sanitization
- ✅ SQL injection prevention
- ✅ HIPAA-friendly architecture

---

## 👨‍💻 Developer

**Isiaka Ibrahim** — Full Stack Developer & Lecturer

> *"Built for the benefit of mankind and to the glory of God"* 🙏

- 🌐 Portfolio: [portfolio-isiaka-ibrahim.vercel.app](https://portfolio-isiaka-ibrahim.vercel.app/)
- 💼 LinkedIn: [linkedin.com/in/techwithbrymo](https://www.linkedin.com/in/techwithbrymo)
- 🐙 GitHub: [github.com/bryhmo](https://github.com/bryhmo)
- 🐦 Twitter/X: [@codewithbryhmo](https://twitter.com/codewithbryhmo)
- 📱 WhatsApp: [+234 703 944 3182](https://wa.me/2347039443182)
- 🏥 Live Site: [ns-hospital.com](https://ns-hospital.com)

---

**Last Updated**: November 14, 2025  
**Version**: 1.0.0  
**Author**: Isiaka Ibrahim