<h2>Register Akun PMR</h2>
        <form method="POST">
            <label>User Name (Jabatan):</label>
            <select name="username">
                <option value="Ketua_Unit">Ketua_Unit</option>
                <option value="Sekretaris">Sekretaris</option>
                <option value="Bendahara">Bendahara</option>
                <option value="Koordinator_Logistik">Koordinator_Logistik</option>
            </select>
            <label>Email:</label>
            <input type="email" name="email" required>
            <label>Password:</label>
            <input type="password" name="password" required>
            <label>Pilih Hak Akses / Jabatan:</label>
            <select name="jabatan">
                <option value="Ketua Unit">Ketua Unit</option>
                <option value="Sekretaris">Sekretaris</option>
                <option value="Bendahara">Bendahara</option>
                <option value="Koordinator Logistik">Koordinator Logistik</option>
            </select>
            <button type="submit" name="register">REGISTER</button>
        </form>
        <div class="link"><a href="index.php?menu=login">Sudah punya akun? Login</a></div>