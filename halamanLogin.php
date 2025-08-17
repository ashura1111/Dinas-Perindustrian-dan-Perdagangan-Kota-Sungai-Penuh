<?php
session_start();
if (isset($_SESSION['role'])) {
    switch($_SESSION['role']) {
        case 'admin':
            header('Location: admin/dashboard.php');
            exit;
        case 'user':
            header('Location: user/dashboard.php');
            exit;
    }
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>
   Login - Dinas Perindustrian dan Perdagangan Kota Sungai Penuh
  </title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&amp;display=swap" rel="stylesheet"/>
  <style>
    /* STABLE BACKGROUND - Single solid color to prevent gray artifacts */
    body {
        background: #f8fafc !important;
        min-height: 100vh !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    
    /* RESPONSIVE HEADER NAVIGATION */
    header {
        position: sticky !important;
        top: 0 !important;
        z-index: 40 !important;
    }
    
    .active-nav {
        background: #3b82f6 !important;
        color: white !important;
    }
    
    nav a {
        font-weight: 500 !important;
        text-decoration: none !important;
        transition: all 0.2s ease !important;
    }
    
    nav a:hover {
        transform: translateY(-1px) !important;
    }
    
    /* MOBILE RESPONSIVE ADJUSTMENTS */
    @media (max-width: 768px) {
        .container {
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }
        
        nav {
            gap: 0.5rem !important;
        }
        
        nav a {
            padding: 0.5rem !important;
            font-size: 0.875rem !important;
        }
    }
    
    /* STABLE LOGIN CONTAINER */
    .login-container {
        background: #ffffff !important;
        border-radius: 16px !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05) !important;
        position: relative !important;
        overflow: hidden !important;
    }
    
    /* NO HOVER EFFECTS TO PREVENT JITTER */
    .login-container:hover {
        transform: none !important;
    }
    
    /* STABLE INPUT STYLING */
    .input-group {
        position: relative !important;
        margin-bottom: 1.25rem !important;
    }
    
    .input-field {
        width: 100% !important;
        padding: 0.75rem 1rem 0.75rem 2.5rem !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 8px !important;
        font-size: 0.95rem !important;
        background: #ffffff !important;
        box-sizing: border-box !important;
    }
    
    /* ONLY ESSENTIAL TRANSITIONS FOR LOGIN FORM */
    .login-container .input-field {
        transition: border-color 0.15s ease !important;
    }
    
    .login-container .input-field:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
        outline: none !important;
    }
    
    .input-icon {
        position: absolute !important;
        left: 0.875rem !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        color: #9ca3af !important;
        pointer-events: none !important;
    }
    
    .login-button {
        background: #3b82f6 !important;
        color: white !important;
        padding: 0.75rem 2rem !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
        width: 100% !important;
        text-align: center !important;
        border: none !important;
        cursor: pointer !important;
    }
    
    .login-container .login-button:hover {
        background: #2563eb !important;
    }
    
    .login-title {
        color: #1e40af !important;
        font-size: 1.75rem !important;
        font-weight: 700 !important;
    }
    
    /* ULTRA STABLE MODAL - NO TRANSITIONS, NO ANIMATIONS, NO TRANSFORMS */
    #registerModal {
        position: fixed !important;
        inset: 0 !important;
        z-index: 50 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        background: rgba(0, 0, 0, 0.5) !important;
        backdrop-filter: none !important;
        transition: none !important;
        animation: none !important;
        transform: none !important;
        will-change: auto !important;
    }
    
    #registerModal.hidden {
        display: none !important;
    }
    
    #registerModal *,
    #registerModal *:before,
    #registerModal *:after {
        transition: none !important;
        animation: none !important;
        transform: none !important;
        will-change: auto !important;
        -webkit-transition: none !important;
        -moz-transition: none !important;
        -o-transition: none !important;
        -ms-transition: none !important;
        backface-visibility: hidden !important;
        -webkit-backface-visibility: hidden !important;
    }
  </style>
 </head>
 <body class="font-poppins flex flex-col min-h-screen">
  <header class="bg-white shadow-md">
   <div class="container mx-auto px-4 py-4 flex items-center justify-between flex-wrap">
    <div class="flex items-center">
     <img alt="Logo Dinas Perindustrian dan Perdagangan" class="w-12 h-12 md:w-16 md:h-16 mr-3" src="img/logo.png"/>
     <h1 class="text-lg md:text-3xl font-bold text-gray-800">
      Dinas Perindustrian dan Perdagangan Kota Sungai Penuh
     </h1>
    </div>
    <nav class="flex space-x-4 mt-2 md:mt-0">
     <a class="hover:text-blue-500 text-gray-900 flex items-center transition duration-200 px-3 py-2 rounded-md hover:bg-blue-50" href="index.php">
      <i class="fas fa-home mr-1 md:mr-2"></i>
      <span class="hidden sm:inline">Beranda</span>
     </a>
     <?php if (isset($_SESSION['username'])): ?>
     <span class="text-gray-900 flex items-center px-3 py-2">
      <i class="fas fa-user mr-1 md:mr-2"></i>
      <span class="hidden sm:inline"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
     </span>
     <a class="hover:text-red-500 text-gray-900 flex items-center transition duration-200 px-3 py-2 rounded-md hover:bg-red-50" href="auth/logout.php">
      <i class="fas fa-sign-out-alt mr-1 md:mr-2"></i>
      <span class="hidden sm:inline">Keluar</span>
     </a>
     <?php else: ?>
     <a class="bg-blue-500 text-white flex items-center transition duration-200 px-3 py-2 rounded-md hover:bg-blue-600 active-nav" href="halamanLogin.php">
      <i class="fas fa-sign-in-alt mr-1 md:mr-2"></i>
      <span class="hidden sm:inline">Masuk</span>
     </a>
     <?php endif; ?>
    </nav>
   </div>
  </header>
  <div class="container mx-auto mt-10 px-4 flex-grow flex items-center justify-center">
   <div class="max-w-sm w-full p-6 login-container">
    <div class="text-center mb-6">
     <img alt="Login Logo" class="w-16 h-16 mx-auto mb-4" src="img/logo.png"/>
     <h2 class="login-title mb-2">Selamat Datang</h2>
     <p class="text-gray-600 text-sm">Silahkan masuk ke akun Anda</p>
    </div>
    <form id="loginForm" action="auth/login.php" method="POST" class="space-y-4">
     <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
     <div class="input-group">
      <input class="input-field" 
             id="username" 
             name="username" 
             placeholder="Username" 
             required 
             type="text"
             pattern="[a-zA-Z0-9_-]{3,20}"
             title="Username harus 3-20 karakter dan hanya boleh mengandung huruf, angka, underscore, dan strip"
             autocomplete="username"/>
      <i class="fas fa-user input-icon"></i>
     </div>
     <div class="input-group">
      <input class="input-field" 
             id="password" 
             name="password" 
             placeholder="Password" 
             required 
             type="password"
             minlength="8"
             autocomplete="current-password"/>
      <i class="fas fa-lock input-icon"></i>
      <button class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none" 
              onclick="togglePassword()" 
              type="button">
       <i class="fas fa-eye" id="togglePasswordIcon"></i>
      </button>
     </div>
     <button class="login-button mt-2" type="submit">
      <span class="flex items-center justify-center">
       <span>Login</span>
      </span>
     </button>
     <div class="text-center mt-4">
      <span class="text-gray-600 text-sm">Belum punya akun?</span>
      <button type="button" id="openRegisterModal" class="text-blue-600 hover:underline font-semibold ml-1 focus:outline-none">Daftar Sekarang</button>
     </div>
    </form>
    <!-- Popup Modal Form Pendaftaran -->
    <div id="registerModal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black bg-opacity-50">
      <div class="bg-white rounded-lg max-w-md w-full mx-4 p-6 relative shadow-xl max-h-[90vh] overflow-y-auto" id="registerModalContent">
        <button id="closeRegisterModal" class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 text-2xl focus:outline-none z-10">&times;</button>
        <h2 class="text-xl font-bold mb-6 text-blue-700 text-center">Form Pendaftaran</h2>
        <form id="registerForm" action="auth/register.php" method="POST" class="space-y-4">
          <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
          <div class="input-group">
            <input class="input-field" 
                   id="reg_nama" 
                   name="nama" 
                   placeholder="Nama Kelompok Usaha" 
                   required 
                   type="text"
                   minlength="3"
                   maxlength="50"
                   autocomplete="name"/>
            <i class="fas fa-user input-icon"></i>
          </div>
          <div class="input-group">
            <input class="input-field"
                   id="reg_nib"
                   name="nib"
                   placeholder="NIB (Nomor Induk Berusaha)"
                   type="text"
                   minlength="10"
                   maxlength="30"
                   autocomplete="off"/>
            <i class="fas fa-id-card input-icon"></i>
          </div>
          <!-- Hapus field nama_penanggung_jawab -->
          <div class="input-group">
            <input class="input-field" 
                   id="reg_alamat" 
                   name="alamat" 
                   placeholder="Alamat Usaha" 
                   required 
                   type="text"
                   autocomplete="street-address"/>
            <i class="fas fa-map-marker-alt input-icon"></i>
          </div>
          <div class="input-group">
            <input class="input-field" 
                   id="reg_telpon" 
                   name="telpon" 
                   placeholder="Nomor Telepon" 
                   required 
                   type="text"
                   pattern="[0-9]{1,15}"
                   title="Nomor telepon hanya angka, maksimal 15 digit"
                   autocomplete="tel"/>
            <i class="fas fa-phone input-icon"></i>
          </div>
          <div class="input-group">
            <input class="input-field" 
                   id="reg_username" 
                   name="username" 
                   placeholder="Username" 
                   required 
                   type="text"
                   pattern="[a-zA-Z0-9_-]{3,20}"
                   title="Username harus 3-20 karakter dan hanya boleh mengandung huruf, angka, underscore, dan strip"
                   autocomplete="username"/>
            <i class="fas fa-user input-icon"></i>
          </div>
          <div class="input-group">
            <input class="input-field" 
                   id="reg_password" 
                   name="password" 
                   placeholder="Password" 
                   required 
                   type="password"
                   minlength="8"
                   autocomplete="new-password"/>
            <i class="fas fa-lock input-icon"></i>
            <button class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none" 
                    onclick="toggleRegisterPassword()" 
                    type="button">
             <i class="fas fa-eye" id="toggleRegisterPasswordIcon"></i>
            </button>
          </div>
          <button class="login-button mt-2" type="submit">
            <span class="flex items-center justify-center">
              <span>Daftar</span>
            </span>
          </button>
          <div class="text-center mt-4">
            <button type="button" id="backToLogin" class="text-blue-600 hover:underline font-semibold focus:outline-none">Kembali ke halaman Login</button>
          </div>
        </form>
      </div>
    </div>
   </div>
  </div>
  <footer class="bg-gray-800 text-white mt-10">
   <div class="container mx-auto px-4 py-6 text-center">
    <p>
     © 2025 Dinas Perindustrian dan Perdagangan Kota Sungai Penuh. Hak cipta dilindungi undang-undang.
    </p>
   </div>
  </footer>
  <style>
    /* STABLE MODAL CONTENT - No shadows, no transforms, no blur effects */
    #registerModalContent {
        background: white !important;
        border-radius: 8px !important;
        box-shadow: none !important;
        border: 1px solid #e5e7eb !important;
        max-width: 28rem !important;
        width: 100% !important;
        max-height: 90vh !important;
        overflow-y: auto !important;
        position: relative !important;
        margin: 1rem !important;
    }
    
    /* STABLE FORM INPUTS IN MODAL - No effects, no transitions */
    #registerModal .input-field {
        width: 100% !important;
        padding: 0.75rem 1rem 0.75rem 2.5rem !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 8px !important;
        font-size: 0.95rem !important;
        background: #ffffff !important;
        box-sizing: border-box !important;
        transition: none !important;
    }
    
    #registerModal .input-field:focus {
        border-color: #3b82f6 !important;
        box-shadow: none !important;
        outline: 1px solid #3b82f6 !important;
        outline-offset: -1px !important;
    }
    
    #registerModal .input-group {
        position: relative !important;
        margin-bottom: 1.25rem !important;
    }
    
    #registerModal .input-icon {
        position: absolute !important;
        left: 0.875rem !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        color: #9ca3af !important;
        pointer-events: none !important;
    }
    
    /* STABLE BUTTONS - No hover effects */
    #registerModal .login-button {
        background: #3b82f6 !important;
        color: white !important;
        padding: 0.75rem 2rem !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
        width: 100% !important;
        border: none !important;
        cursor: pointer !important;
    }
    
    #registerModal .login-button:hover {
        background: #2563eb !important;
    }
    
    /* RESPONSIVE WITHOUT TRANSFORMS */
    @media (max-width: 640px) {
        #registerModalContent {
            max-width: calc(100vw - 2rem) !important;
            margin: 1rem !important;
        }
    }
    
    /* PREVENT ANY WEBKIT/BROWSER SPECIFIC EFFECTS */
    * {
        -webkit-font-smoothing: antialiased !important;
        -moz-osx-font-smoothing: grayscale !important;
        text-rendering: optimizeLegibility !important;
    }
    
    /* FORCE HARDWARE ACCELERATION OFF TO PREVENT ARTIFACTS */
    #registerModal,
    #registerModalContent {
        -webkit-transform: translate3d(0, 0, 0) !important;
        transform: translate3d(0, 0, 0) !important;
        will-change: auto !important;
    }
  </style>
  <script>
   // Enhanced Navigation Functions
   function initializeNavigation() {
     // Add active state management
     const currentPage = window.location.pathname;
     const navLinks = document.querySelectorAll('nav a');
     
     navLinks.forEach(link => {
       const linkPath = new URL(link.href).pathname;
       if (linkPath === currentPage) {
         link.classList.add('active-nav');
       }
     });
     
     // Smooth scroll for anchor links
     navLinks.forEach(link => {
       link.addEventListener('click', function(e) {
         // Allow normal navigation for external links
         if (this.href.includes('#')) {
           e.preventDefault();
           const target = document.querySelector(this.getAttribute('href'));
           if (target) {
             target.scrollIntoView({ behavior: 'smooth' });
           }
         }
       });
     });
   }

   // Password toggle functions
   function togglePassword() {
            const passwordField = document.getElementById('password');
            const togglePasswordIcon = document.getElementById('togglePasswordIcon');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                togglePasswordIcon.classList.remove('fa-eye');
                togglePasswordIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                togglePasswordIcon.classList.remove('fa-eye-slash');
                togglePasswordIcon.classList.add('fa-eye');
            }
        }

   function toggleRegisterPassword() {
            const passwordField = document.getElementById('reg_password');
            const togglePasswordIcon = document.getElementById('toggleRegisterPasswordIcon');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                togglePasswordIcon.classList.remove('fa-eye');
                togglePasswordIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                togglePasswordIcon.classList.remove('fa-eye-slash');
                togglePasswordIcon.classList.add('fa-eye');
            }
        }

   // Initialize navigation on page load
   document.addEventListener('DOMContentLoaded', initializeNavigation);

   // Login form handler
   document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);

    // Basic validation
    const username = formData.get('username');
    const password = formData.get('password');

    if (username.length < 3 || username.length > 20) {
        Swal.fire({
            icon: 'error',
            title: 'Invalid Username',
            text: 'Username harus 3-20 karakter'
        });
        return;
    }

    if (password.length < 8) {
        Swal.fire({
            icon: 'error',
            title: 'Invalid Password',
            text: 'Password minimal 8 karakter'
        });
        return;
    }

    fetch(this.action, {
        method: 'POST',
        body: formData,
        credentials: 'same-origin' // Include cookies
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Login Berhasil!',
                text: data.message,
                showConfirmButton: false,
                timer: 1500
            }).then(() => {
                window.location.href = data.redirect;
            });
        } else {
            throw new Error(data.message || 'Login gagal');
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Login Gagal!',
            text: error.message
        });
    });
   });

   // Modal Register Logic - ULTRA STABLE VERSION
   const modal = document.getElementById('registerModal');
   const openBtn = document.getElementById('openRegisterModal');
   const closeBtn = document.getElementById('closeRegisterModal');
   const backBtn = document.getElementById('backToLogin');
   
   function showModal() {
     modal.style.display = 'flex';
     modal.classList.remove('hidden');
     // Prevent body scroll
     document.body.style.overflow = 'hidden';
   }
   
   function hideModal() {
     modal.style.display = 'none';
     modal.classList.add('hidden');
     // Restore body scroll
     document.body.style.overflow = 'auto';
   }
   
   // Event listeners with preventDefault to avoid any default behaviors
   openBtn.addEventListener('click', function(e) {
     e.preventDefault();
     showModal();
   });
   
   closeBtn.addEventListener('click', function(e) {
     e.preventDefault();
     hideModal();
   });
   
   backBtn.addEventListener('click', function(e) {
     e.preventDefault();
     hideModal();
   });
   
   // Close modal when clicking outside - more precise targeting
   modal.addEventListener('click', function(e) {
     if (e.target === modal) {
       e.preventDefault();
       hideModal();
     }
   });
   
   // ESC key to close
   document.addEventListener('keydown', function(event) {
     if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
       event.preventDefault();
       hideModal();
     }
   });

   // Register Form Submission
   document.getElementById('registerForm').addEventListener('submit', function(e) {
     e.preventDefault();
     const formData = new FormData(this);
     const username = formData.get('username');
     const password = formData.get('password');

     if (username.length < 3 || username.length > 20) {
       Swal.fire({
         icon: 'error',
         title: 'Username tidak valid',
         text: 'Username harus 3-20 karakter'
       });
       return;
     }
     
     if (password.length < 8) {
       Swal.fire({
         icon: 'error',
         title: 'Password tidak valid',
         text: 'Password minimal 8 karakter'
       });
       return;
     }

     fetch(this.action, {
       method: 'POST',
       body: formData,
       credentials: 'same-origin'
     })
     .then(response => response.json())
     .then(data => {
       if (data.status === 'success') {
         Swal.fire({
           icon: 'success',
           title: 'Pendaftaran Berhasil!',
           text: data.message,
           showConfirmButton: false,
           timer: 1500
         }).then(() => {
           hideModal();
           document.getElementById('registerForm').reset();
         });
       } else {
         throw new Error(data.message || 'Pendaftaran gagal');
       }
     })
     .catch(error => {
       Swal.fire({
         icon: 'error',
         title: 'Pendaftaran Gagal!',
         text: error.message
       });
     });
   });
  </script>
 </body>
</html>
   