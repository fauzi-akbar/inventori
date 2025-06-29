!-- resources/views/documentation/upload.blade.php -->
<h1>Unggah Dokumentasi</h1>
<form action="{{ route('documentation.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label for="file">Pilih File:</label>
    <input type="file" name="file" id="file" required>
    <button type="submit">Unggah</button>
</form>