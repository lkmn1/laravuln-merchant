<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title></head>
<body>
  <h2>Merchant Login</h2>

  @if(session('err'))
    <p style="color:red">{{ session('err') }}</p>
  @endif

  <form method="POST" action="/login">
    @csrf
    <div>
      <label>Email</label><br>
      <input name="email" value="alpha@merchant.local" />
    </div>
    <div style="margin-top:8px">
      <label>Password</label><br>
      <input name="password" type="password" value="alpha123" />
    </div>
    <div style="margin-top:12px">
      <button type="submit">Login</button>
    </div>
  </form>
</body>
</html>
