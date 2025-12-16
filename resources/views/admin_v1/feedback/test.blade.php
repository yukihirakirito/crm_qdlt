<form action="/admin/export" method="post" enctype="multipart/form-data">
    @csrf
    <input type="file" name="file">
    <button type="submit">upload</button>
</form>
