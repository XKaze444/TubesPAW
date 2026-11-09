@extends('layouts.app')

@section('title', 'Dashboard')


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Profile</h1>

</body>


</html>
    <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="nav-logout">Keluar</button>
</form>
