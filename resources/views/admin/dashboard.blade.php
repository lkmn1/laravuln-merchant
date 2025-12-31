@extends('layouts.app')
@section('title','Admin Dashboard')

@section('content')
<h2>Admin Dashboard</h2>
<p class="muted">Logged in as: <b>{{ session('admin_name') }}</b> ({{ session('admin_role') }})</p>

<ul>
  <li>Total merchants: <b>{{ $merchantCount }}</b></li>
  <li>Total transactions: <b>{{ $txnCount }}</b></li>
  <li>Total disputes: <b>{{ $disputeCount }}</b></li>
</ul>

<p>
  <a class="btn primary" href="/admin/merchants">Merchants</a>
  <a class="btn primary" href="/admin/transactions">Transactions</a>
  <a class="btn primary" href="/admin/disputes">Disputes</a>
</p>

<form method="POST" action="/admin/logout">
  @csrf
  <button class="btn">Logout</button>
</form>
@endsection
