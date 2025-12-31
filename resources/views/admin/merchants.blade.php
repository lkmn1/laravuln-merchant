@extends('layouts.app')
@section('title','Admin - Merchants')

@section('content')
<h2>Merchants</h2>
<p><a href="/admin/dashboard">← Back</a></p>

<table class="table">
  <tr><th>ID</th><th>Name</th><th>Email</th></tr>
  @foreach($rows as $m)
    <tr>
      <td>{{ $m->id }}</td>
      <td>{{ $m->name }}</td>
      <td>{{ $m->email }}</td>
    </tr>
  @endforeach
</table>
@endsection
