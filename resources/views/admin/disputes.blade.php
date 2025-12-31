@extends('layouts.app')
@section('title','Admin - Disputes')

@section('content')
<h2>Disputes</h2>
<p><a href="/admin/dashboard">← Back</a></p>

<table class="table">
  <tr><th>ID</th><th>Merchant</th><th>Txn</th><th>RRN</th><th>Amount</th><th>Comment</th><th>Created</th></tr>
  @foreach($rows as $d)
    <tr>
      <td>{{ $d->id }}</td>
      <td>{{ $d->merchant_name }} (#{{ $d->merchant_id }})</td>
      <td>#{{ $d->transaction_id }}</td>
      <td>{{ $d->rrn }}</td>
      <td>{{ $d->amount }}</td>
      <td>{!! $d->comment_html !!}</td>
      <td>{{ $d->created_at }}</td>
    </tr>
  @endforeach
</table>
@endsection
