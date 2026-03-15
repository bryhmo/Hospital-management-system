<?php
// app/helpers/email.php

require_once __DIR__ . '/../../vendor/autoload.php';
// Do not require email config at file-load time because it may reference
// constants (APP_NAME, BASE_URL) defined in `config.php` which might
// not have been loaded yet by the caller.

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class EmailHelper
{
    private $mailer;
    private $config;

    public function __construct()
    {
        // Ensure main app config is loaded so constants like APP_NAME and
        // BASE_URL are defined before loading the email config.
        if (!defined('APP_NAME') || !defined('BASE_URL')) {
            require_once __DIR__ . '/../config/config.php';
        }

        $this->config = require __DIR__ . '/../config/email.php';
        $this->mailer = new PHPMailer(true);
        $this->setupMailer();
    }

    private function setupMailer()
    {
        try {
            // Server settings
            if ($this->config['debug']) {
                $this->mailer->SMTPDebug = SMTP::DEBUG_SERVER;
            } else {
                $this->mailer->SMTPDebug = 0;
            }

            $this->mailer->isSMTP();
            $this->mailer->Host = $this->config['smtp']['host'];
            $this->mailer->SMTPAuth = true;
            $this->mailer->Username = $this->config['smtp']['username'];
            $this->mailer->Password = $this->config['smtp']['password'];
            // Normalize encryption setting to PHPMailer constants where possible
            $enc = strtolower($this->config['smtp']['encryption']);
            if ($enc === 'tls' || $enc === 'starttls') {
                $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } elseif ($enc === 'ssl') {
                $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } else {
                $this->mailer->SMTPSecure = '';
            }

            // Ensure UTF-8
            $this->mailer->CharSet = 'UTF-8';
            $this->mailer->Port = $this->config['smtp']['port'];

            // Recipients
            $this->mailer->setFrom(
                $this->config['smtp']['from_email'],
                $this->config['smtp']['from_name']
            );
            $this->mailer->addReplyTo(
                $this->config['smtp']['from_email'],
                $this->config['smtp']['from_name']
            );
        } catch (\Exception $e) {
            error_log("Email setup failed: " . $e->getMessage());
            throw new \Exception('Email configuration error');
        }
    }

    public function sendPasswordResetEmail($toEmail, $toName, $resetToken)
    {
        try {
            if ($this->config['test_mode']) {
                return $this->logEmail($toEmail, $toName, $resetToken);
            }

            $resetLink = BASE_URL . "auth/reset_password.php?token=" . $resetToken;

            // Clear any previous recipients/attachments from the mailer
            $this->mailer->clearAllRecipients();
            $this->mailer->clearAttachments();
            $this->mailer->clearReplyTos();

            // Recipient
            $this->mailer->addAddress($toEmail, $toName);

            // Content
            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'Password Reset Request - ' . APP_NAME;

            $emailTemplate = $this->getPasswordResetTemplate($toName, $resetLink);
            $this->mailer->Body = $emailTemplate;
            $this->mailer->AltBody = $this->getPlainTextTemplate($toName, $resetLink);

            $this->mailer->send();
            return true;
        } catch (\Exception $e) {
            error_log("Password reset email failed for {$toEmail}: " . $e->getMessage());
            return false;
        }
    }

    public function sendWelcomeEmail($toEmail, $toName, $username)
    {
        try {
            if ($this->config['test_mode']) {
                return $this->logWelcomeEmail($toEmail, $toName, $username);
            }

            $this->mailer->clearAllRecipients();
            $this->mailer->clearAttachments();
            $this->mailer->clearReplyTos();

            $this->mailer->addAddress($toEmail, $toName);

            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'Welcome to ' . APP_NAME;

            $emailTemplate = $this->getWelcomeTemplate($toName, $username);
            $this->mailer->Body = $emailTemplate;
            $this->mailer->AltBody = $this->getWelcomePlainTextTemplate($toName, $username);

            $this->mailer->send();
            return true;
        } catch (\Exception $e) {
            error_log("Welcome email failed for {$toEmail}: " . $e->getMessage());
            return false;
        }
    }

    public function sendConsultationConfirmation($toEmail, $toName, $service)
    {
        try {
            if ($this->config['test_mode']) {
                return $this->logConsultationConfirmation($toEmail, $toName, $service);
            }

            $this->mailer->clearAllRecipients();
            $this->mailer->clearAttachments();
            $this->mailer->clearReplyTos();

            $this->mailer->addAddress($toEmail, $toName);

            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'Consultation Request Received - ' . APP_NAME;

            $emailTemplate = $this->getConsultationConfirmationTemplate($toName, $service);
            $this->mailer->Body = $emailTemplate;
            $this->mailer->AltBody = $this->getConsultationConfirmationPlainTextTemplate($toName, $service);

            $this->mailer->send();
            return true;
        } catch (\Exception $e) {
            error_log("Consultation confirmation email failed for {$toEmail}: " . $e->getMessage());
            return false;
        }
    }

    public function sendConsultationNotification($userEmail, $userName, $service, $phone, $message)
    {
        try {
            if ($this->config['test_mode']) {
                return $this->logConsultationNotification($userEmail, $userName, $service, $phone, $message);
            }

            $this->mailer->clearAllRecipients();
            $this->mailer->clearAttachments();
            $this->mailer->clearReplyTos();

            // Send to admin email
            $adminEmail = $this->config['smtp']['from_email'];
            $this->mailer->addAddress($adminEmail, 'Admin - ' . APP_NAME);

            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'New Consultation Request - ' . APP_NAME;

            $emailTemplate = $this->getConsultationNotificationTemplate($userEmail, $userName, $service, $phone, $message);
            $this->mailer->Body = $emailTemplate;
            $this->mailer->AltBody = $this->getConsultationNotificationPlainTextTemplate($userEmail, $userName, $service, $phone, $message);

            $this->mailer->send();
            return true;
        } catch (\Exception $e) {
            error_log("Consultation notification email failed: " . $e->getMessage());
            return false;
        }
    }

    public function sendConsultationUpdate($toEmail, $toName, $consultationData, $updateType)
    {
        try {
            if ($this->config['test_mode']) {
                return $this->logConsultationUpdate($toEmail, $toName, $consultationData, $updateType);
            }

            $this->mailer->clearAllRecipients();
            $this->mailer->clearAttachments();
            $this->mailer->clearReplyTos();

            $this->mailer->addAddress($toEmail, $toName);

            $this->mailer->isHTML(true);

            switch ($updateType) {
                case 'status_update':
                    $this->mailer->Subject = 'Consultation Status Update - ' . APP_NAME;
                    $emailTemplate = $this->getStatusUpdateTemplate($toName, $consultationData);
                    $this->mailer->AltBody = $this->getStatusUpdatePlainTextTemplate($toName, $consultationData);
                    break;
                case 'assignment':
                    $this->mailer->Subject = 'Consultation Assigned - ' . APP_NAME;
                    $emailTemplate = $this->getAssignmentTemplate($toName, $consultationData);
                    $this->mailer->AltBody = $this->getAssignmentPlainTextTemplate($toName, $consultationData);
                    break;
                case 'comprehensive_update':
                    $this->mailer->Subject = 'Consultation Update - ' . APP_NAME;
                    $emailTemplate = $this->getComprehensiveUpdateTemplate($toName, $consultationData);
                    $this->mailer->AltBody = $this->getComprehensiveUpdatePlainTextTemplate($toName, $consultationData);
                    break;
                default:
                    return false;
            }

            $this->mailer->Body = $emailTemplate;
            $this->mailer->send();
            return true;
        } catch (\Exception $e) {
            error_log("Consultation update email failed for {$toEmail}: " . $e->getMessage());
            return false;
        }
    }

    // ==================== TEMPLATE METHODS ====================

    private function getPasswordResetTemplate($name, $resetLink)
    {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; text-align: center; color: white; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .button { background: #667eea; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 20px 0; }
                .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>" . APP_NAME . "</h1>
                    <h2>Password Reset Request</h2>
                </div>
                <div class='content'>
                    <p>Hello <strong>{$name}</strong>,</p>
                    <p>You have requested to reset your password for your " . APP_NAME . " account.</p>
                    <p>Click the button below to reset your password:</p>
                    
                    <div style='text-align: center;'>
                        <a href='{$resetLink}' class='button'>Reset Password</a>
                    </div>
                    
                    <p>Or copy and paste this link in your browser:</p>
                    <p style='background: #f0f0f0; padding: 10px; border-radius: 5px; word-break: break-all;'>
                        <a href='{$resetLink}'>{$resetLink}</a>
                    </p>
                    
                    <p><strong>This link will expire in 1 hour.</strong></p>
                    
                    <p>If you didn't request this password reset, please ignore this email. Your account remains secure.</p>
                    
                    <p>Best regards,<br>The " . APP_NAME . " Team</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " " . APP_NAME . ". All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    private function getPlainTextTemplate($name, $resetLink)
    {
        return "
Password Reset Request - " . APP_NAME . "

Hello {$name},

You have requested to reset your password for your " . APP_NAME . " account.

Click the link below to reset your password:
{$resetLink}

This link will expire in 1 hour.

If you didn't request this password reset, please ignore this email.

Best regards,
The " . APP_NAME . " Team
        ";
    }

    private function getWelcomeTemplate($name, $username)
    {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; text-align: center; color: white; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Welcome to " . APP_NAME . "</h1>
                </div>
                <div class='content'>
                    <p>Hello <strong>{$name}</strong>,</p>
                    <p>Welcome to " . APP_NAME . "! Your account has been successfully created.</p>
                    
                    <div style='background: white; padding: 20px; border-radius: 5px; border-left: 4px solid #667eea;'>
                        <p><strong>Username:</strong> {$username}</p>
                        <p><strong>Login URL:</strong> " . BASE_URL . "auth/login.php</p>
                    </div>
                    
                    <p>You can now log in to your account and start using our services.</p>
                    
                    <p>If you have any questions, please don't hesitate to contact our support team.</p>
                    
                    <p>Best regards,<br>The " . APP_NAME . " Team</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " " . APP_NAME . ". All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    private function getWelcomePlainTextTemplate($name, $username)
    {
        return "
Welcome to " . APP_NAME . "

Hello {$name},

Welcome to " . APP_NAME . "! Your account has been successfully created.

Account Details:
Username: {$username}
Login URL: " . BASE_URL . "auth/login.php

You can now log in to your account and start using our services.

If you have any questions, please don't hesitate to contact our support team.

Best regards,
The " . APP_NAME . " Team
        ";
    }

    private function getConsultationConfirmationTemplate($name, $service)
    {
        $serviceNames = [
            'psychological_assessments' => 'Psychological Assessments',
            'therapeutic_programs' => 'Therapeutic Programs',
            'rehabilitation' => 'Rehabilitation & Reintegration',
            'other' => 'Other Services'
        ];

        $serviceName = $serviceNames[$service] ?? ucfirst(str_replace('_', ' ', $service));

        return "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='utf-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #1a56db 0%, #0e9f6e 100%); padding: 30px; text-align: center; color: white; border-radius: 10px 10px 0 0; }
            .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
            .info-box { background: white; padding: 20px; border-radius: 5px; border-left: 4px solid #1a56db; margin: 20px 0; }
            .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #666; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>" . APP_NAME . "</h1>
                <h2>Consultation Request Received</h2>
            </div>
            <div class='content'>
                <p>Hello <strong>{$name}</strong>,</p>
                <p>Thank you for your interest in our services. We have received your consultation request and our team will contact you within 24 hours.</p>
                
                <div class='info-box'>
                    <h3 style='margin-top: 0; color: #1a56db;'>Request Details:</h3>
                    <p><strong>Service Interested In:</strong> {$serviceName}</p>
                    <p><strong>Status:</strong> Under Review</p>
                </div>
                
                <p><strong>What happens next?</strong></p>
                <ul>
                    <li>Our specialist will review your request</li>
                    <li>We will contact you to schedule an appointment</li>
                    <li>You'll receive personalized treatment recommendations</li>
                </ul>
                
                <p>If you have any urgent questions, please call us at <strong>(555) 123-HELP</strong>.</p>
                
                <p>Best regards,<br>The " . APP_NAME . " Team</p>
            </div>
            <div class='footer'>
                <p>&copy; " . date('Y') . " " . APP_NAME . ". All rights reserved.</p>
                <p>123 Wellness Avenue, Health District, City 10001</p>
            </div>
        </div>
    </body>
    </html>
    ";
    }

    private function getConsultationConfirmationPlainTextTemplate($name, $service)
    {
        $serviceNames = [
            'psychological_assessments' => 'Psychological Assessments',
            'therapeutic_programs' => 'Therapeutic Programs',
            'rehabilitation' => 'Rehabilitation & Reintegration',
            'other' => 'Other Services'
        ];

        $serviceName = $serviceNames[$service] ?? ucfirst(str_replace('_', ' ', $service));

        return "
Consultation Request Received - " . APP_NAME . "

Hello {$name},

Thank you for your interest in our services. We have received your consultation request and our team will contact you within 24 hours.

Request Details:
Service Interested In: {$serviceName}
Status: Under Review

What happens next?
- Our specialist will review your request
- We will contact you to schedule an appointment
- You'll receive personalized treatment recommendations

If you have any urgent questions, please call us at (555) 123-HELP.

Best regards,
The " . APP_NAME . " Team

" . APP_NAME . "
123 Wellness Avenue, Health District, City 10001
    ";
    }

    private function getConsultationNotificationTemplate($userEmail, $userName, $service, $phone, $message)
    {
        $serviceNames = [
            'psychological_assessments' => 'Psychological Assessments',
            'therapeutic_programs' => 'Therapeutic Programs',
            'rehabilitation' => 'Rehabilitation & Reintegration',
            'other' => 'Other Services'
        ];

        $serviceName = $serviceNames[$service] ?? ucfirst(str_replace('_', ' ', $service));

        return "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='utf-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #1a56db 0%, #0e9f6e 100%); padding: 30px; text-align: center; color: white; border-radius: 10px 10px 0 0; }
            .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
            .info-box { background: white; padding: 20px; border-radius: 5px; border-left: 4px solid #1a56db; margin: 20px 0; }
            .message-box { background: #f8f9fa; padding: 15px; border-radius: 5px; border: 1px solid #e9ecef; }
            .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #666; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>New Consultation Request</h1>
                <h2>" . APP_NAME . "</h2>
            </div>
            <div class='content'>
                <p>A new consultation request has been submitted through the website.</p>
                
                <div class='info-box'>
                    <h3 style='margin-top: 0; color: #1a56db;'>Client Information:</h3>
                    <p><strong>Name:</strong> {$userName}</p>
                    <p><strong>Email:</strong> {$userEmail}</p>
                    <p><strong>Phone:</strong> " . ($phone ?: 'Not provided') . "</p>
                    <p><strong>Service:</strong> {$serviceName}</p>
                    <p><strong>Submitted:</strong> " . date('F j, Y \a\t g:i A') . "</p>
                </div>
                
                <div class='message-box'>
                    <h4 style='margin-top: 0; color: #1a56db;'>Client Message:</h4>
                    <p>{$message}</p>
                </div>
                
                <p><strong>Action Required:</strong></p>
                <ul>
                    <li>Contact client within 24 hours</li>
                    <li>Schedule initial consultation</li>
                    <li>Update consultation status in system</li>
                </ul>
                
                <p>Please follow up with the client promptly.</p>
            </div>
            <div class='footer'>
                <p>&copy; " . date('Y') . " " . APP_NAME . ". This is an automated notification.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    }

    private function getConsultationNotificationPlainTextTemplate($userEmail, $userName, $service, $phone, $message)
    {
        $serviceNames = [
            'psychological_assessments' => 'Psychological Assessments',
            'therapeutic_programs' => 'Therapeutic Programs',
            'rehabilitation' => 'Rehabilitation & Reintegration',
            'other' => 'Other Services'
        ];

        $serviceName = $serviceNames[$service] ?? ucfirst(str_replace('_', ' ', $service));

        return "
New Consultation Request - " . APP_NAME . "

A new consultation request has been submitted through the website.

Client Information:
Name: {$userName}
Email: {$userEmail}
Phone: " . ($phone ?: 'Not provided') . "
Service: {$serviceName}
Submitted: " . date('F j, Y \a\t g:i A') . "

Client Message:
{$message}

Action Required:
- Contact client within 24 hours
- Schedule initial consultation
- Update consultation status in system

Please follow up with the client promptly.

This is an automated notification from " . APP_NAME . ".
    ";
    }

    private function getStatusUpdateTemplate($name, $consultation)
    {
        $statusConfig = [
            'pending' => ['color' => '#f59e0b', 'text' => 'Under Review'],
            'contacted' => ['color' => '#3b82f6', 'text' => 'Contacted'],
            'scheduled' => ['color' => '#10b981', 'text' => 'Scheduled'],
            'completed' => ['color' => '#6b7280', 'text' => 'Completed'],
            'cancelled' => ['color' => '#ef4444', 'text' => 'Cancelled']
        ];

        $status = $consultation['status'] ?? 'pending';
        $statusInfo = $statusConfig[$status] ?? $statusConfig['pending'];

        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #1a56db 0%, #0e9f6e 100%); padding: 30px; text-align: center; color: white; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .status-badge { display: inline-block; padding: 8px 16px; background: {$statusInfo['color']}; color: white; border-radius: 20px; font-weight: bold; }
                .info-box { background: white; padding: 20px; border-radius: 5px; border-left: 4px solid #1a56db; margin: 20px 0; }
                .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>" . APP_NAME . "</h1>
                    <h2>Consultation Status Update</h2>
                </div>
                <div class='content'>
                    <p>Hello <strong>{$name}</strong>,</p>
                    <p>Your consultation request has been updated. Here are the current details:</p>
                    
                    <div class='info-box'>
                        <h3 style='margin-top: 0; color: #1a56db;'>Current Status</h3>
                        <p><span class='status-badge'>{$statusInfo['text']}</span></p>
                        <p><strong>Service:</strong> " . htmlspecialchars($consultation['service']) . "</p>
                        <p><strong>Reference ID:</strong> #{$consultation['id']}</p>
                    </div>
                    
                    <p><strong>Next Steps:</strong></p>
                    <ul>
                        <li>Our team will continue to review your request</li>
                        <li>You will be contacted if additional information is needed</li>
                        <li>We aim to respond to all inquiries within 24 hours</li>
                    </ul>
                    
                    <p>If you have any questions, please don't hesitate to contact us.</p>
                    
                    <p>Best regards,<br>The " . APP_NAME . " Team</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " " . APP_NAME . ". All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    private function getAssignmentTemplate($name, $consultation)
    {
        $staffName = $consultation['staff_full_name'] ?? $consultation['assigned_staff_name'] ?? 'Our Specialist';
        $appointmentDate = $consultation['appointment_date'] ? date('F j, Y \a\t g:i A', strtotime($consultation['appointment_date'])) : 'To be scheduled';
        $instructions = $consultation['instructions'] ?? 'Please wait for further instructions from our team.';

        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #1a56db 0%, #0e9f6e 100%); padding: 30px; text-align: center; color: white; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .info-box { background: white; padding: 20px; border-radius: 5px; border-left: 4px solid #10b981; margin: 20px 0; }
                .instructions { background: #f0f9ff; padding: 15px; border-radius: 5px; border: 1px solid #bae6fd; }
                .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>" . APP_NAME . "</h1>
                    <h2>Consultation Assigned</h2>
                </div>
                <div class='content'>
                    <p>Hello <strong>{$name}</strong>,</p>
                    <p>Great news! Your consultation request has been assigned to one of our specialists.</p>
                    
                    <div class='info-box'>
                        <h3 style='margin-top: 0; color: #1a56db;'>Assignment Details</h3>
                        <p><strong>Assigned Specialist:</strong> {$staffName}</p>
                        <p><strong>Appointment Date:</strong> {$appointmentDate}</p>
                        <p><strong>Service:</strong> " . htmlspecialchars($consultation['service']) . "</p>
                        <p><strong>Reference ID:</strong> #{$consultation['id']}</p>
                    </div>
                    
                    <div class='instructions'>
                        <h4 style='margin-top: 0; color: #0369a1;'>Next Steps & Instructions:</h4>
                        <p>{$instructions}</p>
                    </div>
                    
                    <p><strong>Important Notes:</strong></p>
                    <ul>
                        <li>Please arrive 15 minutes before your scheduled appointment</li>
                        <li>Bring any relevant medical records or documents</li>
                        <li>Contact us immediately if you need to reschedule</li>
                    </ul>
                    
                    <p>We look forward to assisting you with your healthcare needs.</p>
                    
                    <p>Best regards,<br>The " . APP_NAME . " Team</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " " . APP_NAME . ". All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    // Add the missing template methods
    private function getComprehensiveUpdateTemplate($name, $consultation)
    {
        // Implementation for comprehensive update template
        return $this->getAssignmentTemplate($name, $consultation); // Fallback for now
    }

    private function getStatusUpdatePlainTextTemplate($name, $consultation)
    {
        $status = $consultation['status'] ?? 'pending';
        return "
Consultation Status Update - " . APP_NAME . "

Hello {$name},

Your consultation status has been updated to: {$status}

Service: " . htmlspecialchars($consultation['service']) . "
Reference ID: #{$consultation['id']}

Our team will contact you if additional information is needed.

Best regards,
The " . APP_NAME . " Team
        ";
    }

    private function getAssignmentPlainTextTemplate($name, $consultation)
    {
        $staffName = $consultation['staff_full_name'] ?? $consultation['assigned_staff_name'] ?? 'Our Specialist';
        $appointmentDate = $consultation['appointment_date'] ? date('F j, Y \a\t g:i A', strtotime($consultation['appointment_date'])) : 'To be scheduled';
        $instructions = $consultation['instructions'] ?? 'Please wait for further instructions from our team.';

        return "
Consultation Assigned - " . APP_NAME . "

Hello {$name},

Your consultation has been assigned to: {$staffName}
Appointment Date: {$appointmentDate}
Service: " . htmlspecialchars($consultation['service']) . "
Reference ID: #{$consultation['id']}

Instructions:
{$instructions}

Please arrive 15 minutes early and bring relevant documents.

Best regards,
The " . APP_NAME . " Team
        ";
    }

    private function getComprehensiveUpdatePlainTextTemplate($name, $consultation)
    {
        return $this->getAssignmentPlainTextTemplate($name, $consultation); // Fallback for now
    }

    // ==================== LOGGING METHODS ====================

    private function logEmail($toEmail, $toName, $resetToken)
    {
        $resetLink = BASE_URL . "auth/reset_password.php?token=" . $resetToken;
        $logMessage = "
        ==================================
        TEST EMAIL - Password Reset
        ==================================
        To: {$toName} <{$toEmail}>
        Subject: Password Reset Request - " . APP_NAME . "
        Reset Link: {$resetLink}
        ==================================
        ";

        error_log($logMessage);

        $logDir = __DIR__ . '/../../logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0777, true);
        }

        file_put_contents($logDir . '/email_test.log', $logMessage . PHP_EOL, FILE_APPEND);
        return true;
    }

    private function logWelcomeEmail($toEmail, $toName, $username)
    {
        $logMessage = "
        ==================================
        TEST EMAIL - Welcome
        ==================================
        To: {$toName} <{$toEmail}>
        Subject: Welcome to " . APP_NAME . "
        Username: {$username}
        ==================================
        ";

        error_log($logMessage);

        $logDir = __DIR__ . '/../../logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0777, true);
        }

        file_put_contents($logDir . '/email_test.log', $logMessage . PHP_EOL, FILE_APPEND);
        return true;
    }

    private function logConsultationConfirmation($toEmail, $toName, $service)
    {
        $logMessage = "
        ==================================
        TEST EMAIL - Consultation Confirmation
        ==================================
        To: {$toName} <{$toEmail}>
        Subject: Consultation Request Received - " . APP_NAME . "
        Service: {$service}
        ==================================
        ";

        error_log($logMessage);

        $logDir = __DIR__ . '/../../logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0777, true);
        }

        file_put_contents($logDir . '/email_test.log', $logMessage . PHP_EOL, FILE_APPEND);
        return true;
    }

    private function logConsultationNotification($userEmail, $userName, $service, $phone, $message)
    {
        $logMessage = "
        ==================================
        TEST EMAIL - Consultation Notification
        ==================================
        To: Admin
        Subject: New Consultation Request - " . APP_NAME . "
        Client: {$userName} <{$userEmail}>
        Phone: {$phone}
        Service: {$service}
        Message: {$message}
        ==================================
        ";

        error_log($logMessage);

        $logDir = __DIR__ . '/../../logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0777, true);
        }

        file_put_contents($logDir . '/email_test.log', $logMessage . PHP_EOL, FILE_APPEND);
        return true;
    }

    private function logConsultationUpdate($toEmail, $toName, $consultationData, $updateType)
    {
        $logMessage = "
        ==================================
        TEST EMAIL - Consultation Update
        ==================================
        To: {$toName} <{$toEmail}>
        Update Type: {$updateType}
        Consultation ID: {$consultationData['id']}
        Status: {$consultationData['status']}
        ==================================
        ";

        error_log($logMessage);

        $logDir = __DIR__ . '/../../logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0777, true);
        }

        file_put_contents($logDir . '/email_test.log', $logMessage . PHP_EOL, FILE_APPEND);
        return true;
    }
}
