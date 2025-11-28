<?php
// perfil.php - Vista del perfil completo del usuario - (ESTA VISTA SOLO ES DE BASE PARA LOS USUARIOS)
//session_start();

// Simulación de datos del usuario ( vendrían de la base de datos)
$user = [
    'id' => $_SESSION['user_id'] ?? 1,
    'nombre' => $_SESSION['nombre'] ?? 'Juan Pérez',
    'email' => $_SESSION['email'] ?? 'juan@ejemplo.com',
    'telefono' => $_SESSION['telefono'] ?? '+57 300 123 4567',
    'fecha_nacimiento' => $_SESSION['fecha_nacimiento'] ?? '1990-05-15',
    'genero' => $_SESSION['genero'] ?? 'Masculino',
    'direccion' => $_SESSION['direccion'] ?? 'Calle 123 #45-67',
    'ciudad' => $_SESSION['ciudad'] ?? 'Bogotá',
    'pais' => $_SESSION['pais'] ?? 'Colombia',
    'avatar' => $_SESSION['avatar'] ?? 'https://via.placeholder.com/150x150/4F46E5/FFFFFF?text=JP',
    'rol' => $_SESSION['rol'] ?? 'Usuario',
    'fecha_registro' => $_SESSION['fecha_registro'] ?? '2024-01-15',
    'biografia' => $_SESSION['biografia'] ?? 'Desarrollador apasionado por la tecnología y la innovación.',
];

// Procesamiento del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Aquí procesarías la actualización del perfil
    $mensaje = "Perfil actualizado correctamente";
    $tipo_mensaje = "success";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - Panel de Usuario</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar-item:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transform: translateX(5px);
        }
        .form-group {
            transition: all 0.3s ease;
        }
        .form-group:focus-within {
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-lg">
            <div class="p-6 border-b">
                <div class="flex items-center space-x-3">
                    <img src="<?php echo $user['avatar']; ?>" alt="Avatar" class="w-12 h-12 rounded-full">
                    <div>
                        <h3 class="font-semibold text-gray-800"><?php echo htmlspecialchars($user['nombre']); ?></h3>
                        <p class="text-sm text-gray-600"><?php echo htmlspecialchars($user['rol']); ?></p>
                    </div>
                </div>
            </div>
            
            <nav class="mt-6">
                <div class="px-4 space-y-2">
                    <a href="perfil.php" class="sidebar-item flex items-center px-4 py-3 text-gray-700 rounded-lg transition-all duration-200 bg-indigo-50 text-indigo-600">
                        <i class="fas fa-user mr-3"></i>
                        <span>Mi Perfil</span>
                    </a>
                    <a href="notificaciones.php" class="sidebar-item flex items-center px-4 py-3 text-gray-700 rounded-lg transition-all duration-200 hover:bg-gray-100">
                        <i class="fas fa-bell mr-3"></i>
                        <span>Notificaciones</span>
                    </a>
                    <a href="seguridad.php" class="sidebar-item flex items-center px-4 py-3 text-gray-700 rounded-lg transition-all duration-200 hover:bg-gray-100">
                        <i class="fas fa-shield-alt mr-3"></i>
                        <span>Seguridad</span>
                    </a>
                    <a href="privacidad.php" class="sidebar-item flex items-center px-4 py-3 text-gray-700 rounded-lg transition-all duration-200 hover:bg-gray-100">
                        <i class="fas fa-lock mr-3"></i>
                        <span>Privacidad</span>
                    </a>
                    <a href="cuenta.php" class="sidebar-item flex items-center px-4 py-3 text-gray-700 rounded-lg transition-all duration-200 hover:bg-gray-100">
                        <i class="fas fa-info-circle mr-3"></i>
                        <span>Información de Cuenta</span>
                    </a>
                    <a href="config.php" class="sidebar-item flex items-center px-4 py-3 text-gray-700 rounded-lg transition-all duration-200 hover:bg-gray-100">
                        <i class="fas fa-arrow-left mr-3"></i>
                        <span>Volver</span>
                    </a>
                </div>
            </nav>
        </div>

        <!-- Contenido Principal -->
        <div class="flex-1 p-8">
            <div class="max-w-4xl mx-auto">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Mi Perfil</h1>
                    <p class="text-gray-600">Actualiza tu información personal y preferencias</p>
                </div>

                <!-- Mensaje de confirmación -->
                <?php if (isset($mensaje)): ?>
                <div class="mb-6 p-4 rounded-lg <?php echo $tipo_mensaje === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                    <i class="fas fa-check-circle mr-2"></i>
                    <?php echo $mensaje; ?>
                </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data" class="space-y-6">
                    <!-- Información Personal -->
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-user mr-3 text-indigo-600"></i>
                            Información Personal
                        </h3>
                        
                        <!-- Foto de perfil -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Foto de Perfil</label>
                            <div class="flex items-center space-x-4">
                                <img src="<?php echo $user['avatar']; ?>" alt="Avatar" class="w-20 h-20 rounded-full object-cover">
                                <div>
                                    <input type="file" name="avatar" accept="image/*" class="hidden" id="avatar-upload">
                                    <label for="avatar-upload" class="cursor-pointer bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                                        <i class="fas fa-camera mr-2"></i>
                                        Cambiar Foto
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nombre Completo</label>
                                <input type="text" name="nombre" value="<?php echo htmlspecialchars($user['nombre']); ?>" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                            </div>
                            
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                            </div>
                            
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Teléfono</label>
                                <input type="tel" name="telefono" value="<?php echo htmlspecialchars($user['telefono']); ?>" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                            </div>
                            
                            
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Dirección</label>
                                <input type="text" name="direccion" value="<?php echo htmlspecialchars($user['direccion']); ?>" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                            </div>
                            
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Ciudad</label>
                                <input type="text" name="ciudad" value="<?php echo htmlspecialchars($user['ciudad']); ?>" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                            </div>
                            <br>
                           
                        <div class="form-group mt-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Biografía</label>
                            <textarea name="biografia" rows="4" 
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                      placeholder="Cuéntanos un poco sobre ti..."><?php echo htmlspecialchars($user['biografia']); ?></textarea>
                        </div>
                    </div>

                    <!-- Redes Sociales -->
                    <!--<div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-share-alt mr-3 text-indigo-600"></i>
                            Redes Sociales
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-globe mr-2 text-blue-600"></i>
                                    Sitio Web
                                </label>
                                <input type="url" name="sitio_web" value="<?php echo htmlspecialchars($user['sitio_web']); ?>" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                       placeholder="https://tusitio.com">
                            </div>
                            
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fab fa-linkedin mr-2 text-blue-700"></i>
                                    LinkedIn
                                </label>
                                <input type="url" name="linkedin" value="<?php echo htmlspecialchars($user['linkedin']); ?>" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                       placeholder="https://linkedin.com/in/tuperfil">
                            </div>
                            
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fab fa-twitter mr-2 text-blue-400"></i>
                                    Twitter
                                </label>
                                <input type="url" name="twitter" value="<?php echo htmlspecialchars($user['twitter']); ?>" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                       placeholder="https://twitter.com/tuusuario">
                            </div>
                        </div>
                    </div>-->

                    <!-- Botones de acción -->
                    <div class="flex justify-end space-x-4">
                        <a href="config.php" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                            Cancelar
                        </a>
                        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                            <i class="fas fa-save mr-2"></i>
                            Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Preview de imagen antes de subir
        document.getElementById('avatar-upload').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.querySelector('img[alt="Avatar"]').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });

    </script>
</body>
</html>