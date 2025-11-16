<article>
        <!-- pagina de inicio para el apartado de libros -->
    <header>
        <h2>Gestión de Libros</h2>
        
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
            <a href="<?php echo $_ENV['APP_URL']; ?>/public/books/create" role="button">
                Añadir Nuevo Libro
            </a>
        <?php endif; ?>
    </header>

    <table>
        <thead>
            <tr>
                <th scope="col">Título</th>
                <th scope="col">Autor</th>
                <th scope="col">ISBN</th>
                <th scope="col">Stock</th>
                
                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
                    <th scope="col">Acciones</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $book): ?>
            <tr>
                <td><?php echo htmlspecialchars($book->title); ?></td>
                <td><?php echo htmlspecialchars($book->firstName . ' ' . $book->lastName); ?></td>
                <td><?php echo htmlspecialchars($book->isbn); ?></td>
                <td><?php echo htmlspecialchars($book->stock); ?></td>
                
                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
                    <td>
                        <a href="<?php echo $_ENV['APP_URL']; ?>/public/books/edit/<?php echo $book->id; ?>" 
                           role="button" class="secondary">Editar</a>
                        <a href="<?php echo $_ENV['APP_URL']; ?>/public/books/destroy/<?php echo $book->id; ?>" 
                           role="button" class="contrast"
                           onclick="return confirm('¿Estás seguro de que quieres eliminar este libro?');">Eliminar</a>
                    </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</article>