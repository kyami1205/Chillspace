<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Reset Password</title>
</head>
<body>
<div style="max-width:420px;margin:40px auto;font-family:Arial,Helvetica,sans-serif">
    <h2 style="font-size:20px;margin-bottom:12px">Admin - Reset Password</h2>

    <form method="POST" action="{{ route('admin.password.update.token') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') ?? $request->token }}">

        <div style="margin-bottom:12px">
            <label for="email" style="display:block;margin-bottom:6px">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px">
            @error('email')<div style="color:#c00;font-size:13px">{{ $message }}</div>@enderror
        </div>

        <div style="margin-bottom:12px">
            <label for="password" style="display:block;margin-bottom:6px">Password Baru</label>
            <input id="password" name="password" type="password" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px">
            @error('password')<div style="color:#c00;font-size:13px">{{ $message }}</div>@enderror
        </div>

        <div style="margin-bottom:12px">
            <label for="password_confirmation" style="display:block;margin-bottom:6px">Konfirmasi Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px">
        </div>

        <div>
            <button type="submit" style="padding:8px 14px;background:#2463d1;color:#fff;border-radius:6px;border:none">Reset Password</button>
        </div>
    </form>
</div>
</body>
</html>
