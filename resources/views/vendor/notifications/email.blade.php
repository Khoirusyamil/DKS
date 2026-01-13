{{-- resources/views/vendor/notifications/email.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            background-color: #f4f6f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }
        .header {
            background: #2563eb; /* biru */
            padding: 25px;
            text-align: center;
            color: white;
        }
        .header img {
            max-height: 50px;
            margin-bottom: 10px;
        }
        .content {
            padding: 30px;
            line-height: 1.7;
            font-size: 15px;
        }
        .button {
            display: inline-block;
            background: #2563eb;
            color: white !important;
            padding: 12px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            margin: 25px 0;
        }
        .footer {
            font-size: 12px;
            color: #777;
            padding: 20px;
            text-align: center;
            background: #f9fafb;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <img src="{{ asset('image/logoBPS.png') }}" alt="Logo"> 
        </div>

        <!-- Content -->
        <div class="content">
            <p>Halo <strong>{{ $user->name ?? 'Pengguna' }}</strong>, 👋</p>
            
            <p>Kami menerima permintaan untuk mengatur ulang kata sandi akun Anda. 
            Silakan klik tombol di bawah ini untuk membuat kata sandi baru:</p>
            
            <p style="text-align:center;">
                <a href="{{ $actionUrl }}" class="button">Atur Ulang Kata Sandi</a>
            </p>

            <p>🔒 Tautan ini hanya berlaku selama <strong>60 menit</strong> sejak email ini dikirimkan.</p>
            <p>Jika Anda tidak merasa melakukan permintaan ini, silakan abaikan email ini dan akun Anda akan tetap aman.</p>

            <p>Terima kasih,<br><strong>Tim Support Website PDS</strong></p>
        </div>

        <!-- Footer -->
        <div class="footer">
            Email ini dikirim secara otomatis, mohon untuk tidak membalas.  
            <br>© {{ date('Y') }} Website PDS.
        </div>
    </div>
</body>
</html>
