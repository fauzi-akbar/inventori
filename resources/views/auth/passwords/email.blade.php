<form action="{{ route('password.email') }}" method="POST">
    @csrf
    <div>
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required>
    </div>
    <button type="submit">Pulihkan Kata Sandi</button>
</form>
