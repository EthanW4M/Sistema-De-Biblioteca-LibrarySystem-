<article>
        <!-- vista principal para el area de autores, visible solo para admins -->
    <header>
        <h2>Gestión de Autores</h2>
        <a href="<?php echo $_ENV['APP_URL']; ?>/public/authors/create" role="button">
            Añadir Nuevo Autor
        </a>
    </header>

    <table>
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Nombre</th>
                <th scope="col">Apellido</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($authors as $author): ?>
            <tr>
                <td><?php echo htmlspecialchars($author->id); ?></td>
                <td><?php echo htmlspecialchars($author->firstName); ?></td>
                <td><?php echo htmlspecialchars($author->lastName); ?></td>
                <td>
                    <a href="<?php echo $_ENV['APP_URL']; ?>/public/authors/edit/<?php echo $author->id; ?>" 
                    role="button" 
                    class="secondary">Editar</a>
                    
                    <a href="<?php echo $_ENV['APP_URL']; ?>/public/authors/destroy/<?php echo $author->id; ?>" 
                    role="button" 
                    class="contrast"
                    onclick="return confirm('¿Seguro que quieres eliminar a este autor?');">
                    Eliminar
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</article>