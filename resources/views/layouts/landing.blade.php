<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'SIRA')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root{
            --primary:#04387d;
            --accent:#21bf9d;
            --light:#f5f8ff;
        }

        body{
            font-family:'Poppins',sans-serif;
            background:
                radial-gradient(circle at top right, #e6f7f3, transparent 40%),
                linear-gradient(135deg,#f5f8ff,#eef4ff);
            color:#1f2937;
            overflow-x:hidden;
        }

        /* ===== HERO SECTION ===== */
        .hero{
            min-height: 100vh;
            display: flex;
            align-items: center;
            background:
                radial-gradient(circle at top right, rgba(33,191,157,.25), transparent 40%),
                radial-gradient(circle at bottom left, rgba(4,56,125,.35), transparent 45%),
                linear-gradient(135deg, #f5f8ff, #eef4ff);
            position: relative;
            overflow: hidden;
        }

        /* subtle grid pattern */
        .hero::before{
            content:"";
            position:absolute;
            inset:0;
            background-image:
                linear-gradient(rgba(4,56,125,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(4,56,125,.04) 1px, transparent 1px);
            background-size: 60px 60px;
            z-index:0;
        }

        .hero > .container{
            position: relative;
            z-index: 2;
        }

        /* Logo Glow */
        .glow{
            position:absolute;
            width:320px;
            height:320px;
            background: radial-gradient(circle, rgba(33,191,157,.35), transparent 70%);
            filter: blur(40px);
            top:50%;
            left:50%;
            transform: translate(-50%,-50%);
            z-index:-1;
        }

        /* Hero Logo */
        .hero-logo{
            width: 280px;
            max-width: 100%;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float{
            0%,100%{ transform: translateY(0); }
            50%{ transform: translateY(-14px); }
        }


        /* ===== NAVBAR ANIMATION ===== */
        .navbar.scrolled{
            box-shadow: 0 10px 28px rgba(4,56,125,0.25);
        }

        .nav-reveal{
            opacity: 0;
            transform: translateY(-60px);
            transition: all .8s cubic-bezier(.4,0,.2,1);
        }

        .nav-reveal.active{
            opacity: 1;
            transform: translateY(0);
        }

        .navbar-landing{
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            transition: all .4s ease;
            z-index: 999;
        }

        /* teks navbar */
        .navbar-landing .nav-link,
        .navbar-landing .navbar-brand{
            color: #0f172a !important;
            font-weight: 500;
        }

        /* saat scroll */
        .navbar-landing.scrolled{
            background: rgba(255,255,255,0.95);
            box-shadow: 0 10px 28px rgba(4,56,125,0.18);
        }

        /* login button di navbar */
        .navbar-landing .btn-main{
            padding: 8px 22px;
            border-radius: 30px;
        }


      /* ===== REVEAL SYSTEM ===== */
        .reveal{
            opacity:0;
            transform: translateY(40px);
            transition: all .9s cubic-bezier(.4,0,.2,1);
        }

        .reveal.active{
            opacity:1;
            transform: translateY(0);
        }

        /* arah */
        .reveal-up{ transform: translateY(60px); }
        .reveal-down{ transform: translateY(-60px); }
        .reveal-left{ transform: translateX(-70px); }
        .reveal-right{ transform: translateX(70px); }

        /* delay */
        .delay-1{ transition-delay:.15s; }
        .delay-2{ transition-delay:.3s; }
        .delay-3{ transition-delay:.45s; }
        .delay-4{ transition-delay:.6s; }



        .hero{
            min-height:100vh;
            display:flex;
            align-items:center;
        }

        .hero-title{
            font-size:48px;
            line-height:1.2;
        }

        .hero-logo{
            width:320px;
            opacity:.85;
        }

        .glow{
            position:absolute;
            width:380px;
            height:380px;
            background:var(--accent);
            filter:blur(120px);
            opacity:.35;
            z-index:-1;
        }

        .btn-main{
            background:var(--primary);
            padding:14px 34px;
            border-radius:40px;
            color:white;
            border:none;
            transition:.3s;
        }

        .btn-main:hover{
            background:var(--accent);
        }

        .section{
            padding:100px 0;
        }

        .feature-card{
            border:none;
            border-radius:18px;
            padding:28px;
            background:white;
            box-shadow:0 12px 30px rgba(4,56,125,.08);
            transition:.3s;
        }

        .feature-card:hover{
            transform:translateY(-8px);
        }

        .feature-icon{
            font-size:38px;
        }

        .footer{
            background:#0e1726;
            color:#cbd5e1;
        }
</style>

</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-landing px-4 nav-reveal">


    
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            <img src="{{ asset('images/logo.png') }}" height="34" class="me-2">
            SIRA
        </a>

        <div class="collapse navbar-collapse justify-content-end">
            <ul class="navbar-nav gap-4">
                <li class="nav-item"><a href="#about" class="nav-link">Tentang</a></li>
                <li class="nav-item"><a href="#features" class="nav-link">Fitur</a></li>
                <li class="nav-item">
                    <a href="{{ route('login') }}" class="btn btn-sm btn-main">
                        Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>


@yield('content')

</body>
<script>
const reveals = document.querySelectorAll('.reveal');

function revealOnScroll(){
    const windowHeight = window.innerHeight;
    reveals.forEach(el=>{
        const top = el.getBoundingClientRect().top;
        if(top < windowHeight - 80){
            el.classList.add('active');
        }
    });
}

window.addEventListener('scroll', revealOnScroll);
revealOnScroll();

 // NAVBAR
    const nav = document.querySelector('.nav-reveal');
    if(nav) nav.classList.add('active');

    window.addEventListener('scroll', () => {
    const nav = document.querySelector('.navbar');
    if(window.scrollY > 20){
        nav.classList.add('scrolled');
    }else{
        nav.classList.remove('scrolled');
    }
});
</script>

</html>
