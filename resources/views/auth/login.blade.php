@if ($errors->any())
<div style="color:red;">
    {{ $errors->first() }}
</div>
@endif

<form method="POST" action="/login">
    @csrf

    <input type="email" name="email" placeholder="Email" required>

    <input type="password" name="password" placeholder="Password" required>

    <button type="submit">Login</button>
</form>

<a href="/register">Register</a>