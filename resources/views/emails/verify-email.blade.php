<x-mail::message>
# Verifikasi Email Anda

Halo {{ $user->nama_lengkap }},

Terima kasih telah mendaftar di K-One Animal Care. Untuk menyelesaikan proses registrasi, silakan verifikasi email Anda dengan mengklik tombol di bawah ini.

<x-mail::button :url="$actionUrl" color="primary">
Verifikasi Email
</x-mail::button>

Atau copy dan paste link ini di browser Anda:
{{ $actionUrl }}

Link verifikasi ini akan berlaku selama 60 menit.

Jika Anda tidak membuat akun ini, Anda dapat mengabaikan email ini.

Salam,<br>
Tim K-One Animal Care
</x-mail::message>
