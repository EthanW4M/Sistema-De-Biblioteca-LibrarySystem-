<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca</title>
</head>
<body>
    <!--  encabezado que se utilizara en varias vistas, con el fin de reciclar codigo. -->
    <nav class="container-fluid">      
        <ul>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="<?php echo $_ENV['APP_URL']; ?>/public/books/index">Libros</a></li>
                <li><a href="<?php echo $_ENV['APP_URL']; ?>/public/loans/index">Préstamos</a></li>
            <?php endif; ?>

            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
                <li><a href="<?php echo $_ENV['APP_URL']; ?>/public/authors/index">Autores</a></li>
            <?php endif; ?>

            <?php if (isset($_SESSION['user_id'])): ?>
                
                <li>
                    <details role="list" dir="rtl">
                        <summary aria-haspopup="listbox" role="link">
                            Bienvenido, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        </summary>
                        <ul role="listbox">
                            <li>
                                <a href="<?php echo $_ENV['APP_URL']; ?>/public/auth/logout">
                                    Cerrar Sesión
                                </a>
                            </li>
                        </ul>
                    </details>
                </li>

            <?php else: ?>

                <li>
                    <a href="<?php echo $_ENV['APP_URL']; ?>/public/auth/showLogin" role="button">
                        Iniciar Sesión
                    </a>
                </li>

            <?php endif; ?>
        
        </ul>
    </nav>

    <main class="container">
    