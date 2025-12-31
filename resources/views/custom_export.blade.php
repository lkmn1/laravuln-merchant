@extends('layouts.app')
@section('title','Custom Export')

@section('content')
<h2>Custom Export</h2>

<p>Configure your custom export format below:</p>

<form method="POST" action="/transactions/export">
    @csrf
    <input type="hidden" name="from" value="{{ $from ?? '' }}">
    <input type="hidden" name="to" value="{{ $to ?? '' }}">
    <input type="hidden" name="rrn" value="{{ $rrn ?? '' }}">
    <input type="hidden" name="format" value="custom">
    
    <div class="form-group">
        <label for="custom_format">Custom Format (PHP code):</label>
        <textarea name="custom_format" id="custom_format" class="form-control" rows="5">
return $transaction->id . ',' . $transaction->rrn . ',' . $transaction->amount;
        </textarea>
        <small class="form-text text-muted">
            Use $transaction variable to access transaction data. Example: $transaction->id, $transaction->rrn, etc.
        </small>
    </div>
    
    <button class="btn primary" type="submit">Export</button>
</form>
@endsection