<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Lupa Password</title>
</head>
<body>
<div style="max-width:420px;margin:40px auto;font-family:Arial,Helvetica,sans-serif">
    <h2 style="font-size:20px;margin-bottom:12px">Admin - Lupa Password</h2>

    @if(session('status'))
        <div style="margin-bottom:12px;color:green">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.password.email') }}">
        @csrf

        <div style="margin-bottom:12px">
            <label for="email" style="display:block;margin-bottom:6px">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px">
            @error('email')<div style="color:#c00;font-size:13px">{{ $message }}</div>@enderror
        </div>

        <div>
            <button type="submit" style="padding:8px 14px;background:#2463d1;color:#fff;border-radius:6px;border:none">Kirim Link Reset Password</button>
        </div>
    </form>
</div>
</body>
</html>
