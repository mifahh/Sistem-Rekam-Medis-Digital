<x-mail::message>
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
</x-mail::message>
