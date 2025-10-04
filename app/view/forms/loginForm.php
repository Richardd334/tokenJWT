<!-- css, fints y js son controladores ; Imagenes son vistas
 

Para el form   ./controller/scripts/iniciarSesion.php  -->
<?php
function validarPassword($password) {
    // Verificar longitud máxima
    if (strlen($password) > 10) {
        return "La contraseña no puede tener más de 10 caracteres";
    }
    
    // Verificar que no esté vacía
    if (empty($password)) {
        return "La contraseña no puede estar vacía";
    }
    
    // Verificar que la primera letra sea mayúscula
    if (!ctype_upper($password[0])) {
        return "La primera letra debe ser mayúscula";
    }
    
    // Verificar que contenga al menos un signo de pesos
    if (strpos($password, '$') === false) {
        return "La contraseña debe contener al menos un signo de pesos ($)";
    }
    
    // Verificar que los números estén al final (si existen)
    $tieneNumeros = preg_match('/\d/', $password);
    if ($tieneNumeros) {
        // Encontrar la posición del primer número
        $primerNumeroPos = -1;
        for ($i = 0; $i < strlen($password); $i++) {
            if (is_numeric($password[$i])) {
                $primerNumeroPos = $i;
                break;
            }
        }
        
        // Verificar que después del primer número solo haya números
        for ($i = $primerNumeroPos; $i < strlen($password); $i++) {
            if (!is_numeric($password[$i])) {
                return "Los números deben estar todos al final de la contraseña";
            }
        }
    }
    
    // Verificar caracteres permitidos: letras, $, números
    if (!preg_match('/^[A-Za-z\$0-9]+$/', $password)) {
        return "Solo se permiten letras, signo de pesos ($) y números";
    }
    
    // Si pasa todas las validaciones
    return true;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login</title>

   <link rel="icon" href="/JWT/app/view/img/iconlogin.png">
   <link rel="stylesheet" href="/JWT/app/view/css/login.css" >
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

</head>


<body>

  <?php
  function validacion(){
	//Validar email
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$email = trim($_POST['correo']);
         $password = trim($_POST['clave']);
			
			if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
				echo "✅ Email válido: " . htmlspecialchars($email);

            //validarPassword($password);
			} else {
				echo "❌ Email inválido";
			}
		}

      // Validar password
    $password = '';
    $mensaje = '';
    $claseMensaje = '';
	//$resultado = false;
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $password = trim($_POST['pass'] ?? '');
		//echo $password;
        
        $resultado = validarPassword($password);
		//$resultado = 1;
        echo $resultado;

        if ($resultado === true) {
            $mensaje = "✅ ¡Contraseña válida!";
            $claseMensaje = 'success';
			echo $mensaje;
            // Aquí puedes procesar el formulario (guardar en BD, etc.)
        } else {
            $mensaje = $resultado;
            $claseMensaje = ' ❌ error';
			echo $claseMensaje;
        }
    }}
	?>


   <section class="py-3 py-md-5 py-xl-8">
      <div class="container">
         <div class="row gy-4 align-items-center">
            <div class="col-12 col-md-6 col-xl-7">
               <div class="d-flex justify-content-center text-bg-primary">
                  <div class="col-12 col-xl-9">
                     
                     <div class="wrap">
                        <div class="row">
                           <div class="col-12">
                              <img class="img-fluid rounded mb-4 border border-white rounded-circle" loading="lazy" src="/JWT/app/view/img/iconFormLogin.png" width="60" height="60" alt="BootstrapBrain Logo">
                           </div>
                        </div>
                           
                        
                        <hr class="border-primary-subtle mb-4">
                        <h2 class="h1 mb-3 text-white  rounded">Bienvenido a Kamazon</h2>
                        <p class="lead mb-4 text-white fw-bold">El mejor lugar para endeudarse</p>

                     </div>
                     
                     
                  </div>
               </div>
            </div>
            <div class="col-12 col-md-6 col-xl-5">
               <div class="card border-0 rounded-4">
                  <div class="card-body p-3 p-md-4 p-xl-5">
                     <div class="row">
                        <div class="col-12">
                           <div class="mb-4">
                              <h3> <img class="rounded-circle" src="/JWT/app/view/img/Logo_FormLogin_linkRegistrate.png" width="40" height="40" alt=""> Iniciar sesión </h3>
                              <p>¿No tienes una cuenta?  <a href="./view/pages/registro.php">Registrate!!!</a> </p> 

                           </div>
                        </div>
                     </div>
                <?php session_start();
                  if (!empty($_SESSION['login_error'])){
                     echo '<div class="alert alert-danger">'.htmlspecialchars($_SESSION['login_error']).'</div>'; 
                     unset($_SESSION['login_error']);
                  }
                ?>
                <form id="loginForm" action="#" method="POST">
                        <div class="row gy-3 overflow-hidden">
                           <div class="col-12">
                              <div class="form-floating mb-3">
                                 <input type="email" class="form-control" name="correo" id="correo" placeholder="name@example.com" required>
                                 <label for="correo" class="form-label">Correo</label>
                              </div>
                           </div>
                           <div class="col-12">
                              <div class="form-floating mb-3">
                                 <input type="password" class="form-control" name="clave" id="clave" value="" placeholder="Password" required>
                                 <label for="clave" class="form-label">Contraseña</label>
                              </div>
                           </div>
                           <div class="col-12">
                              <div class="form-check">
                                 <input class="form-check-input" type="checkbox" value="" name="remember_me" id="remember_me">
                                 <label class="form-check-label text-secondary" for="remember_me">
                                    Recordar usuario
                                 </label>
                              </div>
                           </div>
                           <div class="col-12">
                              <div class="d-grid">
                                 <button class="btn btn-primary btn-lg" type="submit">¡Entrar!</button>
                              </div>
                           </div>
                        </div>
                     </form>
                     <div class="row">
                        <div class="col-12">
                           <div class="d-flex gap-2 gap-md-4 flex-column flex-md-row justify-content-md-end mt-4">
                              <a href="#!">Constraseña olvidada</a>
                           </div>
                        </div>
                     </div>
                     <div class="row">
                        <div class="col-12">
                           <p class="mt-4 mb-4">O iniciar sesión con:</p>
                           <div class="d-flex gap-2 gap-sm-3 justify-content-centerX">
                              <a href="#!" class="btn btn-outline-danger bsb-btn-circle bsb-btn-circle-2xl">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-google" viewBox="0 0 16 16">
                                    <path d="M15.545 6.558a9.42 9.42 0 0 1 .139 1.626c0 2.434-.87 4.492-2.384 5.885h.002C11.978 15.292 10.158 16 8 16A8 8 0 1 1 8 0a7.689 7.689 0 0 1 5.352 2.082l-2.284 2.284A4.347 4.347 0 0 0 8 3.166c-2.087 0-3.86 1.408-4.492 3.304a4.792 4.792 0 0 0 0 3.063h.003c.635 1.893 2.405 3.301 4.492 3.301 1.078 0 2.004-.276 2.722-.764h-.003a3.702 3.702 0 0 0 1.599-2.431H8v-3.08h7.545z" />
                                 </svg>
                              </a>
                              <a href="#!" class="btn btn-outline-primary bsb-btn-circle bsb-btn-circle-2xl">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-facebook" viewBox="0 0 16 16">
                                    <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z" />
                                 </svg>
                              </a>
                              <a href="#!" class="btn btn-outline-dark bsb-btn-circle bsb-btn-circle-2xl">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-apple" viewBox="0 0 16 16">
                                    <path d="M11.182.008C11.148-.03 9.923.023 8.857 1.18c-1.066 1.156-.902 2.482-.878 2.516.024.034 1.52.087 2.475-1.258.955-1.345.762-2.391.728-2.43Zm3.314 11.733c-.048-.096-2.325-1.234-2.113-3.422.212-2.189 1.675-2.789 1.698-2.854.023-.065-.597-.79-1.254-1.157a3.692 3.692 0 0 0-1.563-.434c-.108-.003-.483-.095-1.254.116-.508.139-1.653.589-1.968.607-.316.018-1.256-.522-2.267-.665-.647-.125-1.333.131-1.824.328-.49.196-1.422.754-2.074 2.237-.652 1.482-.311 3.83-.067 4.56.244.729.625 1.924 1.273 2.796.576.984 1.34 1.667 1.659 1.899.319.232 1.219.386 1.843.067.502-.308 1.408-.485 1.766-.472.357.013 1.061.154 1.782.539.571.197 1.111.115 1.652-.105.541-.221 1.324-1.059 2.238-2.758.347-.79.505-1.217.473-1.282Z" />
                                    <path d="M11.182.008C11.148-.03 9.923.023 8.857 1.18c-1.066 1.156-.902 2.482-.878 2.516.024.034 1.52.087 2.475-1.258.955-1.345.762-2.391.728-2.43Zm3.314 11.733c-.048-.096-2.325-1.234-2.113-3.422.212-2.189 1.675-2.789 1.698-2.854.023-.065-.597-.79-1.254-1.157a3.692 3.692 0 0 0-1.563-.434c-.108-.003-.483-.095-1.254.116-.508.139-1.653.589-1.968.607-.316.018-1.256-.522-2.267-.665-.647-.125-1.333.131-1.824.328-.49.196-1.422.754-2.074 2.237-.652 1.482-.311 3.83-.067 4.56.244.729.625 1.924 1.273 2.796.576.984 1.34 1.667 1.659 1.899.319.232 1.219.386 1.843.067.502-.308 1.408-.485 1.766-.472.357.013 1.061.154 1.782.539.571.197 1.111.115 1.652-.105.541-.221 1.324-1.059 2.238-2.758.347-.79.505-1.217.473-1.282Z" />
                                 </svg>
                              </a>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>


   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
   <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

      <script>
         // Interceptar el submit y enviar JSON a /login (AuthController::login)
         document.getElementById('loginForm').addEventListener('submit', async function(e){
            e.preventDefault();
            const correo = document.getElementById('correo').value.trim();
            const clave = document.getElementById('clave').value;

            try {
                     const res = await fetch('/JWT/index.php/login', {
                  method: 'POST',
                  headers: { 'Content-Type': 'application/json' },
                  body: JSON.stringify({ correo: correo, pass: clave })
               });

                     // Intentar parsear JSON, pero manejar respuesta no-JSON (HTML 404, etc.)
                     let data;
                     const text = await res.text();
                     try {
                        data = JSON.parse(text);
                     } catch (err) {
                        // respuesta no es JSON
                        alert('Respuesta del servidor: ' + text);
                        return;
                     }

                     if (!res.ok) {
                        alert(data.error || 'Error en el login');
                        return;
                     }

               // Si el controlador retorna token en 'token'
               if (data.token) {
                  // Guardar token en cookie para que PHP lo pueda leer (no HttpOnly)
                  document.cookie = 'auth_token=' + encodeURIComponent(data.token) + ';path=/JWT;';
                  // Redirigir a dashboard
                  window.location.href = '/JWT/app/view/pages/dashboard.php';
               } else {
                  alert(data.message || 'Login respondido sin token');
               }

            } catch (err) {
               console.error(err);
               alert('Error de red');
            }
         });
      </script>

</body>


</html>
