# Brevo Email Integration Setup Guide

## Overview
Implementasi ini mengintegrasikan Brevo (formerly Sendinblue) untuk mengirim email verification dan password reset.

## Prerequisites
1. Akun Brevo (https://www.brevo.com)
2. API key dari Brevo dashboard

## Installation Steps

### 1. Get Brevo API Key
1. Login ke https://app.brevo.com/account/overview
2. Pergi ke Settings → API Keys
3. Copy API key Anda

### 2. Update Environment Variables
Edit file `.env` dan tambahkan:

```env
MAIL_MAILER=brevo
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="K-One Animal Care"

# Brevo Configuration
BREVO_KEY=your_api_key_here
BREVO_SECRET=your_secret_here
```

### 3. Install Dependencies
Pastikan Guzzle HTTP client sudah terinstall:
```bash
composer require guzzlehttp/guzzle
```

## Features Implemented

### Email Verification
- User diminta verifikasi email setelah registrasi
- Link verifikasi berlaku 60 menit
- Custom email template di `resources/views/emails/verify-email.blade.php`

### Forgot Password
- User bisa request password reset dari login page
- Link reset password berlaku 60 menit
- Custom email template di `resources/views/emails/reset-password.blade.php`

## File Structure

### Controllers (Routes already exist)
- `app/Http/Controllers/Auth/PasswordResetLinkController.php` - Forgot password logic
- `app/Http/Controllers/Auth/EmailVerificationNotificationController.php` - Send verification email
- `app/Http/Controllers/Auth/NewPasswordController.php` - Reset password logic

### New Files Created
- `app/Services/BrevoService.php` - Brevo SMTP transport implementation
- `app/Notifications/VerifyEmailNotification.php` - Email verification notification
- `app/Notifications/ResetPasswordNotification.php` - Password reset notification
- `resources/views/emails/verify-email.blade.php` - Verification email template
- `resources/views/emails/reset-password.blade.php` - Reset password email template

### Updated Files
- `app/Models/User.php` - Implements MustVerifyEmail and custom notification methods
- `config/services.php` - Added Brevo configuration
- `config/mail.php` - Added brevo mailer option
- `.env` - Added Brevo credentials
- `.env.example` - Updated with Brevo configuration
- `app/Providers/AppServiceProvider.php` - Registered Brevo transport

## Email Routes

### Verification Email
```
Route: GET /verify-email
- Show verification prompt if email not verified
Route: GET /verify-email/{id}/{hash}
- Verify email from link
Route: POST /email/verification-notification
- Resend verification email
```

### Password Reset
```
Route: GET /forgot-password
- Show forgot password form
Route: POST /forgot-password
- Request password reset link
Route: GET /reset-password/{token}
- Show reset password form
Route: POST /reset-password
- Store new password
```

## Testing

### Test Email Verification
1. Register user baru
2. Check email untuk verification link
3. Click link untuk verify email

### Test Password Reset
1. Go to `/forgot-password`
2. Enter email
3. Check email untuk reset link
4. Click link dan set password baru

## Configuration in Brevo

### Sender Details
Brevo akan mengirim email dari sender yang dikonfigurasi. Pastikan:
1. Email address di `MAIL_FROM_ADDRESS` sudah verified di Brevo
2. Email sender name di `MAIL_FROM_NAME` sesuai dengan brand Anda

### Monitoring
Track email delivery di Brevo Dashboard:
- Pergi ke Campaigns → Transactional
- Lihat status pengiriman email verification dan password reset

## Troubleshooting

### "Invalid API Key"
- Pastikan `BREVO_KEY` di `.env` sudah benar
- Cek API key di Brevo dashboard

### "Sender email not verified"
- Verify email address di Brevo: Settings → Senders & API
- Atau gunakan email yang sudah verified

### Email tidak terkirim
- Check Laravel logs: `storage/logs/laravel.log`
- Verify Brevo API status: https://status.brevo.com

## Best Practices

1. **Rate Limiting**: Routes sudah dilengkapi rate limiting (6 per 1 menit)
2. **Token Expiration**: Verification tokens berlaku 60 menit
3. **Security**: Password harus minimal 8 karakter dengan kombinasi uppercase, lowercase, number, dan special character
4. **Email Templates**: Customize templates di `resources/views/emails/` sesuai brand Anda

## References
- Brevo Documentation: https://developers.brevo.com/
- Laravel Mail: https://laravel.com/docs/mail
- Laravel Notifications: https://laravel.com/docs/notifications
