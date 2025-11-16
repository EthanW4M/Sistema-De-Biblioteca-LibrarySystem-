<article>
        <!-- pagina visible solo para admins, encargada de la edicion de datos de los autores -->
    <header>
        <h2>Editar Autor: <?php echo htmlspecialchars($author->firstName . ' ' . $author->lastName); ?></h2>
        <a href="<?php echo $_ENV['APP_URL']; ?>/public/authors/index">Volver...</a>
    </header>

    <form action="<?php echo $_ENV['APP_URL']; ?>/public/authors/update" method="POST">

        <input type="hidden" name="id" value="<?php echo htmlspecialchars($author->id); ?>">

        <label for="firstName">Nombre</label>
        <input 
            type="text" 
            id="firstName" 
            name="firstName" 
            value="<?php echo htmlspecialchars($author->firstName); ?>"
            required
        >
        <?php if (isset($errors['firstName'])): ?>
            <small><?php echo $errors['firstName'][0]; ?></small>
        <?php endif; ?>

        <label for="lastName">Apellido</label>
        <input 
            type="text" 
            id="lastName" 
            name="lastName" 
            value="<?php echo htmlspecialchars($author->lastName); ?>"
            required
        >
        <?php if (isset($errors['lastName'])): ?>
            <small><?php echo $errors['lastName'][0]; ?></small>
        <?php endif; ?>

        <button type="submit">Actualizar Autor</button>
    </form>
</article>