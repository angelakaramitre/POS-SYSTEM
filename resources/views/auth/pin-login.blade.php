<!DOCTYPE html>
<html lang="mk">
<head>
    <meta charset="UTF-8">
    <title>PIN Login</title>
</head>
<body>

<h2>🔐 Најава со PIN</h2>

@if ($errors->any())
    <p style="color:red">{{ $errors->first() }}</p>
@endif

<form method="POST" action="{{ route('pin.login.submit') }}">
    @csrf

    <input
        type="password"
        name="pin"
        placeholder="Внеси PIN"
        autofocus
    >

    <br><br>

    <button type="submit">Најави се</button>
</form>



</body>
</html>
