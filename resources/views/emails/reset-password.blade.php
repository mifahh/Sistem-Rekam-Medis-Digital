{{-- <x-mail::message>
# Reset Password Anda

Halo {{ $user->nama_lengkap }},

Anda menerima email ini karena kami menerima permintaan reset password untuk akun Anda.

<x-mail::button :url="$actionUrl" color="primary">
Reset Password
</x-mail::button>

Atau copy dan paste link ini di browser Anda:
{{ $actionUrl }}

Link reset password ini akan berlaku selama 60 menit.

Jika Anda tidak membuat permintaan reset password ini, abaikan email ini.

Salam,<br>
Tim K-One Animal Care
</x-mail::message> --}}

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>

<h2>Forgot Password</h2>

<p>
Halo {{ $user->nama_lengkap }},
Terima kasih telah mendaftar di K-One Animal Care. Untuk menyelesaikan proses reset password, silakan mengklik link di bawah ini.</p>

<a href="{{ $actionUrl }}">
    Reset Password
</a>

<p>
Link reset password ini akan berlaku selama 60 menit.

Jika Anda tidak membuat permintaan reset password ini, abaikan email ini.

Salam,
</p>
<br>
<h3>
    Tim K-One Animal Care
</h3>
{{-- <img src="assets/images/about/K-One Animal Care Logo.png" class="rounded-circle w-40 h-auto" alt="logo"> --}}
</body>
</html>
