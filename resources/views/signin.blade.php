<form method="POST" action="/signin">
    @csrf

    <input type="text" name="username" placeholder="Username"><br>
    <input type="password" name="password" placeholder="Password"><br>
    <input type="password" name="repass" placeholder="Nhập lại password"><br>
    <input type="text" name="mssv" placeholder="MSSV"><br>
    <input type="text" name="lopmonhoc" placeholder="Lớp môn học"><br>

    <select name="gioitinh">
        <option value="nam">Nam</option>
        <option value="nu">Nữ</option>
    </select><br>

    <button type="submit">Sign In</button>
</form>
