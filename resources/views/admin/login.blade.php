@extends('layouts.app')
@section('title','Admin Login')

@section('content')
<h2>Bank Admin Login</h2>

@if(session('err')) <p style="color:red">{{ session('err') }}</p> @endif

<form method="POST" action="/admin/login">
  @csrf
  <div>
    <label class="muted">Email</label><br>
    <input class="input" name="email" value="admin@bank.local">
  </div>
  <div style="margin-top:10px">
    <label class="muted">Password</label><br>
    <input class="input" type="password" name="password" value="admin123">
  </div>
  <div style="margin-top:14px">
    <button class="btn primary">Login</button>
  </div>
</form>
@endsection
