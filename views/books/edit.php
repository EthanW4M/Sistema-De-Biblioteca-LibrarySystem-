<article>
        <!-- vista encargada de la actualizacion de los libros  -->
    <header>
        <h2>Editar Libro: <?php echo htmlspecialchars($book->title); ?></h2>
        <a href="<?php echo $_ENV['APP_URL']; ?>/public/books/index">Volver...</a>
    </header>

    <form action="<?php echo $_ENV['APP_URL']; ?>/public/books/update" method="POST">

        <input type="hidden" name="id" value="<?php echo htmlspecialchars($book->id); ?>">

        <label for="title">Título</label>
        <input 
            type="text" 
            id="title" 
            name="title" 
            value="<?php echo htmlspecialchars($book->title); ?>"
            required
        >
        <?php if (isset($errors['title'])): ?>
            <small"><?php echo $errors['title'][0]; ?></small>
        <?php endif; ?>

        <label for="authorId">Autor</label>
        <select id="authorId" name="authorId" required>
            <?php foreach ($authors as $author): ?>
                <option 
                    value="<?php echo $author->id; ?>"
                    <?php echo ($book->authorId == $author->id) ? 'selected' : ''; ?>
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
            value="<?php echo htmlspecialchars($book->isbn); ?>"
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
            value="<?php echo htmlspecialchars($book->stock); ?>"
            min="0"
            required
        >
        <?php if (isset($errors['stock'])): ?>
            <small"><?php echo $errors['stock'][0]; ?></small>
        <?php endif; ?>

        <button type="submit">Actualizar Libro</button>
    </form>
</article>