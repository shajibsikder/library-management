<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        footer { color: #fff; }
        .foot { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; padding: 12px 14px; box-sizing: border-box; }
        .icon { display: flex; align-items: center; flex-wrap: wrap; gap: 6px; flex: 1; }
        .info { margin: 6px auto 0; text-align: center; flex: 0 1 auto; order: 2; }
        .info a { color: inherit; text-decoration: none; }
        .info a:hover { color: var(--gold, #d4a656); }
        .copyright { margin-top: 6px; flex: 1; text-align: right; word-break: break-word; opacity: 0.8; order: 3; }

        .fa-solid, .fa-brands { margin: 0 4px; padding: 1px; font-size: 18px; width: 22px; height: 22px; line-height: 22px; text-align: center; text-decoration: none; border-radius: 52%; }
        .fa-solid:hover, .fa-brands:hover { opacity: 0.6; }

        @media (max-width: 576px) {
            .foot { flex-direction: column; align-items: center; text-align: center; }
            .copyright { text-align: center; }
            h3 { font-size: 16px !important; }
        }
    </style>
</head>
<body>
<footer style="background-color: #17131f;">
    <div class="foot">
        <div class="icon">
            <h3 style="color: #fff; font-size: 20px; margin: 0;">Contact us</h3>
            <a href="https://github.com/shajibsikder" target="_blank" rel="noopener noreferrer" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
            <a href="https://www.facebook.com/shajibno1" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fa-brands fa-facebook"></i></a>
            <a href="https://www.linkedin.com/in/shajibsikder/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fa-brands fa-linkedin"></i></a>
            <a href="https://tech.weekmotion.com/" target="_blank" rel="noopener noreferrer" aria-label="Weekmotion Tech" title="Weekmotion Tech"><i class="fa-solid fa-globe"></i></a>
            <a href="mailto:shajibsikder11@gmail.com" aria-label="Email"><i class="fa-solid fa-envelope"></i></a>
        </div>

        <p class="info" style="color: #fff; font-size: 15px;">
            Email: <a href="mailto:shajibsikder11@gmail.com">shajibsikder11@gmail.com</a><br>
            Phone: <a href="tel:+8801732763317">+880 1732-763317</a>
        </p>

        <p class="copyright">
            Smart Library Management System &middot; 2026
        </p>
    </div>
</footer>
</body>
</html>
