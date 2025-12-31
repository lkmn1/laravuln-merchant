@extends('layouts.app')
@section('title','Admin - Transactions')

@section('content')
<h2>Transactions (All)</h2>
<p><a href="/admin/dashboard">← Back</a></p>

<form method="GET" action="/admin/transactions" style="margin-bottom:14px">
  <input class="input" name="merchant_id" placeholder="merchant_id" value="{{ $merchant_id ?? '' }}">
  <input class="input" name="from" placeholder="from (YYYY-MM-DD)" value="{{ $from ?? '' }}">
  <input class="input" name="to" placeholder="to (YYYY-MM-DD)" value="{{ $to ?? '' }}">
  <button class="btn primary" type="submit">Filter</button>
</form>

<table class="table">
  <tr>
    <th>ID</th><th>Merchant</th><th>RRN</th><th>Amount</th><th>Time</th><th>Status</th>
  </tr>
  @foreach($rows as $r)
    <tr>
      <td>{{ $r->id }}</td>
      <td>{{ $r->merchant_name }} (#{{ $r->merchant_id }})</td>
      <td>{{ $r->rrn }}</td>
      <td>{{ $r->amount }}</td>
      <td>{{ $r->transaction_time }}</td>
      <td>{{ $r->status }}</td>
    </tr>
  @endforeach
</table>
@endsection
