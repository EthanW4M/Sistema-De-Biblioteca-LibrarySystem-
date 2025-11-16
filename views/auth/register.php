<article>
        <!-- vista para el registro de nuevos usuarios, los cuales son registrados con el rol de member -->
    <header>
        <h2>Crear una nueva cuenta</h2>
    </header>

    <form action="<?php echo $_ENV['APP_URL']; ?>/public/auth/register" method="POST">
        
        <label for="name">Nombre</label>
        <input 
            type="text" 
            id="name" 
            name="name"
            value="<?php echo $old['name'] ?? ''; ?>" 
            required
        >
        <?php if (isset($errors['name'])): ?>
            <small><?php echo $errors['name'][0]; ?></small>
        <?php endif; ?> 
        
        <br>

        <label for="email">Correo Electrónico</label>
        <input 
            type="email" 
            id="email" 
            name="email" 
            value="<?php echo $old['email'] ?? ''; ?>"
            required
        >
        <?php if (isset($errors['email'])): ?>
            <?php foreach($errors['email'] as $error): ?>
                <small"><?php echo $error; ?></small><br>
            <?php endforeach; ?>
        <?php endif; ?>

        <br>

        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required>
        <?php if (isset($errors['password'])): ?>
            <small"><?php echo $errors['password'][0]; ?></small>
        <?php endif; ?>

        <br>

        <button type="submit">Registrarse</button>
    </form>
</article>