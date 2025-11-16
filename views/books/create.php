<article>
        <!-- vista para la creacion de nuevos libros  -->
    <header>
        <h2>Añadir Nuevo Libro</h2>
        <a href="<?php echo $_ENV['APP_URL']; ?>/public/books/index">Volver...</a>
    </header>

    <form action="<?php echo $_ENV['APP_URL']; ?>/public/books/store" method="POST">

        <label for="title">Título</label>
        <input 
            type="text" 
            id="title" 
            name="title" 
            value="<?php echo $old['title'] ?? ''; ?>"
            required
        >
        <?php if (isset($errors['title'])): ?>
            <small"><?php echo $errors['title'][0]; ?></small>
        <?php endif; ?>

        <label for="authorId">Autor</label>
        <select id="authorId" name="authorId" required>
            <option value="" disabled selected>Seleccione un autor...</option>
            <?php foreach ($authors as $author): ?>
                <option 
                    value="<?php echo $author->id; ?>"
                    <?php echo (isset($old['authorId']) && $old['authorId'] == $author->id) ? 'selected' : ''; ?>
                >
                    <?php echo htmlspecialchars($author->firstName . ' ' . $author->lastName); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['authorId'])): ?>
            <small"><?php echo $errors['authorId'][0]; ?></small>
        <?php endif; ?>

        <label for="isbn">ISBN</label>
        <input 
            type="text" 
            id="isbn" 
            name="isbn" 
            value="<?php echo $old['isbn'] ?? ''; ?>"
            required
        >
        <?php if (isset($errors['isbn'])): ?>
            <small"><?php echo $errors['isbn'][0]; ?></small>
        <?php endif; ?>

        <label for="stock">Stock (Cantidad)</label>
        <input 
            type="number" 
            id="stock" 
            name="stock" 
            value="<?php echo $old['stock'] ?? 1; ?>"
            min="0"
            required
        >
        <?php if (isset($errors['stock'])): ?>
            <smal"><?php echo $errors['stock'][0]; ?></small>
        <?php endif; ?>

        <button type="submit">Guardar Libro</button>
    </form>
</article>