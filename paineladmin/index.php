<?php
session_start();
?>
<!DOCTYPE html>

<html class="light" lang="pt-br"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Login | IPN News Portal</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "on-error-container": "#93000a",
                    "surface-container-highest": "#e4e2e3",
                    "on-primary-fixed-variant": "#3c475a",
                    "tertiary-fixed": "#fadfb8",
                    "surface-container": "#f0edef",
                    "primary-container": "#1e293b",
                    "on-tertiary-fixed": "#271902",
                    "surface-dim": "#dcd9db",
                    "on-surface-variant": "#45474c",
                    "primary-fixed-dim": "#bcc7de",
                    "tertiary-fixed-dim": "#ddc39d",
                    "secondary-fixed-dim": "#4edea3",
                    "secondary-container": "#6cf8bb",
                    "surface-bright": "#fbf8fa",
                    "on-tertiary": "#ffffff",
                    "primary-fixed": "#d8e3fb",
                    "surface-container-high": "#eae7e9",
                    "secondary-fixed": "#6ffbbe",
                    "on-tertiary-container": "#a38c6a",
                    "inverse-surface": "#303032",
                    "on-primary": "#ffffff",
                    "tertiary-container": "#35260c",
                    "surface-container-low": "#f5f3f4",
                    "on-error": "#ffffff",
                    "background": "#fbf8fa",
                    "surface-variant": "#e4e2e3",
                    "inverse-on-surface": "#f3f0f2",
                    "surface": "#fbf8fa",
                    "on-secondary": "#ffffff",
                    "on-tertiary-fixed-variant": "#564427",
                    "on-primary-fixed": "#111c2d",
                    "outline-variant": "#c5c6cd",
                    "on-secondary-fixed": "#002113",
                    "error": "#ba1a1a",
                    "on-surface": "#1b1b1d",
                    "error-container": "#ffdad6",
                    "on-secondary-fixed-variant": "#005236",
                    "secondary": "#006c49",
                    "primary": "#091426",
                    "tertiary": "#1e1200",
                    "on-secondary-container": "#00714d",
                    "outline": "#75777d",
                    "on-primary-container": "#8590a6",
                    "on-background": "#1b1b1d",
                    "inverse-primary": "#bcc7de",
                    "surface-tint": "#545f73",
                    "surface-container-lowest": "#ffffff"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "xs": "8px",
                    "xl": "32px",
                    "md": "16px",
                    "lg": "24px",
                    "max-content-width": "1440px",
                    "sidebar-width": "260px",
                    "sm": "12px",
                    "base": "4px"
            },
            "fontFamily": {
                    "body-md": ["Inter"],
                    "stat-value": ["Inter"],
                    "h2": ["Inter"],
                    "body-lg": ["Inter"],
                    "h1": ["Inter"],
                    "h3": ["Inter"],
                    "label-caps": ["Inter"]
            },
            "fontSize": {
                    "body-md": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                    "stat-value": ["28px", {"lineHeight": "32px", "fontWeight": "700"}],
                    "h2": ["24px", {"lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                    "body-lg": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                    "h1": ["30px", {"lineHeight": "38px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "h3": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                    "label-caps": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}]
            }
          },
        },
      }
    </script>
<style>.material-symbols-outlined {
    font-variation-settings: "FILL" 0, "wght" 400, "GRAD" 0, "opsz" 24
    }
.bg-campus-blur {
    background-image: linear-gradient(rgba(0, 0, 0, 0.603), rgba(0, 0, 0, 0.452))
    ,url('../img/fun1.jpg');
    background-size: cover;
    background-position: center;
    backdrop-filter: blur(10px);
    }</style>
</head>
<body class="bg-background font-body-md text-on-background min-h-screen flex flex-col items-center justify-center relative overflow-hidden">
<!-- Blurred Background Layer -->
<div class="absolute inset-0 bg-campus-blur " data-alt="img"></div>
<div class=""></div>
<!-- Login Container -->
<main class="relative  z-10 w-full max-w-[440px] px-md">
<!-- Authentication Card -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-lg p-xl flex flex-col items-center">
<!-- Logo Section -->
<div class="mb-lg flex flex-col items-center gap-xs">
<div class="w-16 h-16 bg-blue-900 rounded-lg flex items-center justify-center text-white">
<span class="material-symbols-outlined text-[40px]" data-icon="school">school</span>
</div>
<h1 class="font-h2 text-h2 text-blue-900 mt-md text-center">Painel Administrativo</h1>
<p class="text-on-surface-variant text-body-md text-center">Entre para gerenciar o portal IPN</p>
</div>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<?php if (isset($_SESSION['login_error'])): ?>
    <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg">
        <?= $_SESSION['login_error']; ?>
    </div>
    <?php unset($_SESSION['login_error']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['login_success'])): ?>
    <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg">
        <?= $_SESSION['login_success']; ?>
    </div>
    <?php unset($_SESSION['login_success']); ?>
<?php endif; ?>

<!-- Login Form -->
<form class="w-full space-y-lg"
    method="POST"
    action="php/controllers/loginControllers.php" id="loginForm">
<!-- Username Input -->
<div class="flex flex-col gap-xs">
<label class="font-label-caps text-label-caps text-on-surface-variant" for="email">USERNAME OU EMAIL</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-md text-outline" data-icon="person">person</span>
<input class="w-full h-12 pl-[48px] pr-md bg-surface-container-lowest border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary/50 focus:border-primary outline-none transition-all font-body-md" id="email" placeholder="ex: admin@ipn.edu" type="email" name="email"/>
</div>
<div 
    id="mensagem-login"
    class="hidden p-3 rounded-lg text-center font-bold">
</div>
</div>
<!-- Password Input -->
<div class="flex flex-col gap-xs">
<div class="flex justify-between items-center">
<label class="font-label-caps text-label-caps text-on-surface-variant" for="password">SENHA</label>
<a class="text-label-caps text-secondary font-bold hover:underline" href="recover-password.html">ESQUECEU A SENHA?</a>
</div>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-md text-outline" data-icon="lock">lock</span>
<input class="w-full h-12 pl-[48px] pr-md bg-surface-container-lowest border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary/50 focus:border-primary outline-none transition-all font-body-md" id="password" placeholder="••••••••" type="password" name="senha"/>
</div>
</div>
<!-- Remember Me Toggle (Optional but professional) -->
<div class="flex items-center gap-xs">

</div>
<!-- Submit Button -->
<button class="w-full h-12 bg-blue-900 text-white font-h3 text-h3 rounded-lg hover:bg-blue-700 transition-all active:scale-[0.98] flex items-center justify-center gap-xs shadow-sm" type="submit">
                    Entrar
                    <span class="material-symbols-outlined" data-icon="login">login</span>
</button>
</form>
<!-- Additional Help -->
<div class="mt-xl pt-lg border-t border-outline-variant w-full flex flex-col items-center gap-xs">

</div>
</div>
<!-- Footer Text -->
<footer class="mt-xl text-center">
<p class="text-on-surface-variant/80 font-label-caps tracking-widest">© 2026 Portal IPN</p>
<div class="flex justify-center gap-md mt-xs opacity-60">
<a class="text-xs hover:text-blue-900 underline" href="#">Privacidade</a>
<a class="text-xs hover:text-blue-900 underline" href="#">Termos de Uso</a>
</div>
</footer>
</main>
<!-- Secure Indicator -->
<div class="fixed bottom-lg right-lg hidden md:flex items-center gap-xs px-md py-xs bg-surface-container-high rounded-full border border-outline-variant shadow-sm z-20">
<span class="material-symbols-outlined text-secondary text-[16px]" data-icon="verified_user" style="font-variation-settings: 'FILL' 1;">verified_user</span>
<span class="text-label-caps text-on-surface-variant">ACESSO SEGURO SSL</span>
</div>
</body>
<script src="js/login.js"></script>
</html>