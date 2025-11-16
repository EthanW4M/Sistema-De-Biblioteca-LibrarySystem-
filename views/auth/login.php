<article>
        <!-- vista principal para el acceso al sistema -->
    <header>
        <h2>Iniciar Sesión</h2>
    </header>

    <?php if (isset($errors['form'])): ?>
        <p><?php echo $errors['form'][0]; ?></p>
    <?php endif; ?>

    <form action="<?php echo $_ENV['APP_URL']; ?>/public/auth/login" method="POST">
        <label for="email">Correo Electrónico</label>
        <input type="email" id="email" name="email" required> <br>

        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required> <br>

        <button type="submit">Entrar</button>
    </form>

    <p>
        ¿Sin cuenta? No te preocupes... 
        <a href="<?php echo $_ENV['APP_URL']; ?>/public/auth/showRegister">Regístrate aquí</a>
    </p>
</article>