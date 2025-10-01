<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Laundry</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <style>
        :root{ 
            --purple:#6f42c1; 
            --purple-dark:#5b2fb6; 
            --purple-soft:#f3eaff; 
            --gray-50:#f8f9fa;
            --gray-100:#f1f3f5;
            --gray-300:#dee2e6;
            --gray-600:#6c757d;
            --gray-900:#212529;
        }
        .btn-success, .btn-primary{ background-color: var(--purple) !important; border-color: var(--purple) !important; }
        .btn-outline-primary{ color: var(--purple) !important; border-color: var(--purple) !important; }
        .btn-outline-primary:hover{ background-color: var(--purple) !important; color:#fff !important; }
        .text-success, .text-primary{ color: var(--purple) !important; }
        .bg-success-subtle, .bg-primary-subtle{ background-color: var(--purple-soft) !important; }
        a.nav-link.text-white{ opacity:.9; }
        a.nav-link.text-white:hover{ opacity:1; background-color: rgba(255,255,255,.08); }
		.card{ border-radius:14px; transition: transform .25s ease, box-shadow .25s ease, background-color .25s ease; border:1px solid var(--gray-300); }
		.card:hover{ transform: translateY(-3px); box-shadow: 0 14px 32px rgba(111,66,193,.18); background-color:#fff; }
		.table tbody tr{ transition: background-color .2s ease, transform .2s ease; }
		.table tbody tr:hover{ background-color: var(--purple-soft); transform: translateX(2px); }
		.btn{ transition: transform .15s ease, box-shadow .2s ease, opacity .2s ease; }
		.btn:hover{ transform: translateY(-1px); box-shadow: 0 10px 24px rgba(111,66,193,.25); }
		.nav .nav-link{ transition: background-color .2s ease, padding-left .2s ease, opacity .2s ease; }
		.nav .nav-link:hover{ padding-left: 12px; }
        .form-control:focus, .form-select:focus{ border-color: var(--purple); box-shadow: 0 0 0 .2rem rgba(111,66,193,.15); }
		/* Page fade-in */
		body{ opacity:0; animation: pageFade .4s ease forwards; }
		@keyframes pageFade{ from{ opacity:0 } to{ opacity:1 } }
		@media (prefers-reduced-motion: reduce){
			*{ animation-duration: .001ms !important; animation-iteration-count: 1 !important; transition-duration: .001ms !important; scroll-behavior: auto !important; }
		}
        html,body{ height:100%; }
        body{ display:flex; flex-direction:column; min-height:100vh; background: linear-gradient(180deg, var(--gray-50), #ffffff); color: var(--gray-900); }
        main{ flex:1 0 auto; }
        .app-footer{
            background: linear-gradient(90deg, var(--purple), var(--purple-dark));
            color: #ffffff;
        }
        .app-footer a{ color: #ffffff; text-decoration: none; opacity:.9; }
        .app-footer a:hover{ opacity:1; text-decoration: underline; }
        .app-footer .icon-link{ display:inline-flex; align-items:center; gap:.5rem; }
        /* Subtle divider */
        .app-divider{ height:1px; background: linear-gradient(90deg, transparent, var(--gray-300), transparent); margin: 1rem 0; }
        /* Navbar */
        .app-navbar{ background: linear-gradient(90deg, var(--purple), var(--purple-dark)); box-shadow: 0 6px 18px rgba(111,66,193,.18); }
        .app-navbar .navbar-brand{ display:inline-flex; align-items:center; gap:.5rem; font-weight:600; }
        .app-navbar .nav-link{ color:#fff !important; opacity:.9; }
        .app-navbar .nav-link:hover{ opacity:1; }
        /* Tables */
        .table thead th{ background: var(--purple-soft); color: var(--purple); border-bottom-color: var(--gray-300); }
        /* Badges */
        .badge-status{ display:inline-flex; align-items:center; gap:.35rem; font-weight:600; border-radius: 999px; padding:.35rem .7rem; font-size:.75rem; }
        .badge-status.baru{ background:#e7f1ff; color:#0b63ce; }
        .badge-status.proses{ background:#fff3cd; color:#9a7b00; }
        .badge-status.selesai{ background:#e6ffec; color:#2b8a3e; }
        .badge-status.diambil{ background:#e3fafc; color:#0b7285; }
        .badge-payment.dibayar{ background:#e6ffec; color:#2b8a3e; }
        .badge-payment.belum_dibayar{ background:#fff5f5; color:#c92a2a; }
    </style>
</head>
<body>
    <div class="app-navbar" style="padding: 10px 0;">
        <div class="container d-flex align-items-center" style="min-height:44px;">
            <span class="text-white fw-semibold d-inline-flex align-items-center gap-2">
                <i class="bi bi-droplet-half"></i>
                LaundryApp
            </span>
        </div>
    </div>
    <main>
        @yield('content')
    </main>

    <footer class="app-footer mt-auto py-4">
        <div class="container">
            <div class="row gy-3 align-items-center">
                <div class="col-md-4 d-flex flex-column">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="fw-bold">LaundryApp</span>
                        <span class="opacity-75">| Bersih, Cepat, Profesional</span>
                    </div>
                    <small class="opacity-75">&copy; {{ date('Y') }} LaundryApp. All rights reserved.</small>
                </div>
                <div class="col-md-4 d-flex flex-column gap-2">
                    <a class="icon-link" href="https://wa.me/6281234567890" target="_blank" rel="noopener">
                        <i class="bi bi-whatsapp"></i>
                        <span>WhatsApp: +62 812-3456-7890</span>
                    </a>
                    <a class="icon-link" href="mailto:hello@laundryapp.id">
                        <i class="bi bi-envelope"></i>
                        <span>hey@laundryapp.id</span>
                    </a>
                    <span class="icon-link">
                        <i class="bi bi-geo-alt"></i>
                        <span>Jl. Condet, Jakarta</span>
                    </span>
                </div>
                <div class="col-md-4 d-flex gap-3 justify-content-md-end">
                    <a class="icon-link" href="#" target="_blank" rel="noopener">
                        <i class="bi bi-instagram"></i>
                        <span class="d-none d-md-inline">Instagram</span>
                    </a>
                    <a class="icon-link" href="#" target="_blank" rel="noopener">
                        <i class="bi bi-facebook"></i>
                        <span class="d-none d-md-inline">Facebook</span>
                    </a>
                    <a class="icon-link" href="#" target="_blank" rel="noopener">
                        <i class="bi bi-globe2"></i>
                        <span class="d-none d-md-inline">Website</span>
                    </a>
                </div>
            </div>
        </div>
    </footer>

	<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
	<script>
		(function(){
			// Auto-apply AOS fade-up to common elements if not annotated
			document.addEventListener('DOMContentLoaded', function(){
				var selectors = ['.card', '.table', '.app-footer', '.nav .nav-link'];
				selectors.forEach(function(sel){
					Array.prototype.slice.call(document.querySelectorAll(sel)).forEach(function(el){
						if (!el.getAttribute('data-aos')) {
							el.setAttribute('data-aos','fade-up');
						}
					});
				});
				AOS.init({ duration: 700, easing: 'ease-out-cubic', once: true, offset: 24 });
			});
		})();
	</script>
</body>
</html>
