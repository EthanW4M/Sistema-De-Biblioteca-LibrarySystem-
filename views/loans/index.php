<article>
    <!-- pagina principal para la vista de prestamos  -->
    <header>
        <h2>Gestión de Préstamos</h2>
        
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
            <a href="<?php echo $_ENV['APP_URL']; ?>/public/loans/create" role="button">
                Registrar Nuevo Préstamo
            </a>
        <?php endif; ?>
    </header>

    <table>
        <thead>
            <tr>
                <th scope="col">Libro</th>
                <th scope="col">Usuario</th>
                <th scope="col">Fecha de Préstamo</th>
                <th scope="col">Fecha de Devolución</th>
                
                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
                    <th scope="col">Acciones</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($loans as $loan): ?>
            <tr>
                <td><?php echo htmlspecialchars($loan->bookTitle); ?></td>
                <td><?php echo htmlspecialchars($loan->userName); ?></td>
                <td><?php echo date('d/m/Y', strtotime($loan->loanDate)); ?></td>
                <td>
                    <?php if ($loan->returnDate): ?>
                        <?php echo date('d/m/Y', strtotime($loan->returnDate)); ?>
                    <?php else: ?>
                        <span>Pendiente</span>
                    <?php endif; ?>
                </td>
                
                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
                    <td>
                        <?php if (!$loan->returnDate): ?>
                            <a href="<?php echo $_ENV['APP_URL']; ?>/public/loans/return/<?php echo $loan->id; ?>/<?php echo $loan->bookId; ?>" 
                               role="button" 
                               class="secondary"
                               onclick="return confirm('¿Confirmas la devolución de este libro?');">
                                Marcar Devolución
                            </a>
                        <?php else: ?>
                            Libro devuelto
                        <?php endif; ?>
                    </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</article>