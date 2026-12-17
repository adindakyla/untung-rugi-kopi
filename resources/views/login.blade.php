@extends('layout')
@section('content')
<h1>Masuk</h1>
<form method="post" action="/login" class="card">@csrf
  <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
  <input type="password" name="password" placeholder="Password" required>
  <button>Masuk</button>
</form>
@endsection