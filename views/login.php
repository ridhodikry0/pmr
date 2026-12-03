<h2>Login PMR</h2>
        <form method="POST">
            <label>User Name (Jabatan):</label>
            <select name="username">
                <option value="Ketua_Unit">Ketua_Unit</option>
                <option value="Sekretaris">Sekretaris</option>
                <option value="Bendahara">Bendahara</option>
                <option value="Koordinator_Logistik">Koordinator_Logistik</option>
            </select>
            <label>Password:</label>
            <input type="password" name="password" required>
            <button type="submit" name="login">LOGIN</button>
        </form>
        <div class="link">
            <a href="index.php?menu=register">Belum punya akun? Register</a> |
            <a href="index.php?menu=forgot_password">Lupa Password?</a>
        </div>