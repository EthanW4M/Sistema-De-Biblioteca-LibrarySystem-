<article>
    <!-- pagina para el registro de un prestamo -->
    <header>
        <h2>Registrar Nuevo Préstamo</h2>
        <a href="<?php echo $_ENV['APP_URL']; ?>/public/loans/index">Volver...</a>
    </header>

    <form action="<?php echo $_ENV['APP_URL']; ?>/public/loans/store" method="POST">

        <?php if (isset($errors['form'])): ?>
            <p style="color: crimson; font-weight: bold;"><?php echo $errors['form'][0]; ?></p>
        <?php endif; ?>

        <label for="bookId">Libros Disponibles</label>
        <select id="bookId" name="bookId" required>
            <option value="" disabled selected>Seleccione un libro...</option>
            <?php foreach ($books as $book): ?>
                <option 
                    value="<?php echo $book->id; ?>"
                    <?php echo (isset($old['bookId']) && $old['bookId'] == $book->id) ? 'selected' : ''; ?>
                >
                    <?php echo htmlspecialchars($book->title); ?> (Stock: <?php echo $book->stock; ?>)
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['bookId'])): ?>
            <small><?php echo $errors['bookId'][0]; ?></small>
        <?php endif; ?>

        <label for="userId">Usuario</label>
        <select id="userId" name="userId" required>
            <option value="" disabled selected>Seleccione un usuario...</option>
            <?php foreach ($users as $user): ?>
                <option 
                    value="<?php echo $user->id; ?>"
                    <?php echo (isset($old['userId']) && $old['userId'] == $user->id) ? 'selected' : ''; ?>
                >
                    <?php echo htmlspecialchars($user->name); ?> (<?php echo $user->email; ?>)
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['userId'])): ?>
            <small><?php echo $errors['userId'][0]; ?></small>
        <?php endif; ?>

        <button type="submit">Registrar Préstamo</button>
    </form>
</article>