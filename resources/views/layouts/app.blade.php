<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#245a48">
    <title>@yield('title', 'Painel') · EBEN Gestão Escolar</title>
    <style>
        :root{--brand:#245a48;--brand-dark:#194a39;--brand-soft:#eaf1e6;--accent:#b8ce88;--ink:#202b27;--muted:#77827c;--line:#e8ece7;--canvas:#f5f7f3;--white:#fff;--sidebar:258px;--shadow:0 8px 26px #22372a0a}*{box-sizing:border-box}body{margin:0;background:var(--canvas);color:var(--ink);font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;font-size:14px;-webkit-font-smoothing:antialiased}a{color:inherit;text-decoration:none}button{font:inherit}.app-shell{min-height:100vh}.sidebar{position:fixed;z-index:30;inset:0 auto 0 0;width:var(--sidebar);display:flex;flex-direction:column;background:#fff;border-right:1px solid var(--line);transition:transform .22s ease}.brand{height:78px;display:flex;align-items:center;padding:0 23px;border-bottom:1px solid var(--line);gap:11px}.brand img{width:42px;height:42px;object-fit:contain}.brand-copy b{display:block;font-size:15px;letter-spacing:-.3px}.brand-copy small{display:block;margin-top:3px;color:var(--muted);font-size:10px;letter-spacing:.09em;text-transform:uppercase}.tenant-chip{margin:16px 15px 9px;padding:11px 12px;border:1px solid #e4eadd;background:#f7f9f3;border-radius:10px}.tenant-chip small{display:block;color:var(--muted);font-size:10px;text-transform:uppercase;letter-spacing:.06em}.tenant-chip strong{display:block;margin-top:4px;font-size:12px}.nav{padding:8px 11px;overflow:auto;scrollbar-width:none;-ms-overflow-style:none}.nav::-webkit-scrollbar{display:none;width:0;height:0}.nav-label{padding:13px 11px 7px;color:#98a19b;font-size:10px;font-weight:700;letter-spacing:.1em;text-transform:uppercase}.nav-link{height:42px;display:flex;align-items:center;gap:12px;padding:0 11px;margin:2px 0;color:#56635c;border-radius:8px;font-size:13px;font-weight:550;transition:background .15s,color .15s}.nav-link:hover{background:#f4f7f1;color:var(--brand)}.nav-link.active{background:var(--brand-soft);color:var(--brand);font-weight:680}.nav-icon{width:19px;height:19px;display:grid;place-items:center;flex:0 0 19px}.nav-icon svg{width:18px;height:18px;stroke:currentColor;stroke-width:1.7;fill:none;stroke-linecap:round;stroke-linejoin:round}.nav-link .arrow{margin-left:auto;color:#9aa39c}.sidebar-bottom{margin-top:auto;padding:13px;border-top:1px solid var(--line)}.identity{display:flex;align-items:center;gap:10px;padding:9px}.avatar{width:37px;height:37px;display:grid;place-items:center;flex:0 0 37px;border-radius:50%;background:var(--brand);color:#fff;font-size:14px;font-weight:700}.identity-copy{min-width:0;flex:1}.identity-copy strong{display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:12px}.identity-copy small{display:block;margin-top:3px;color:var(--muted);font-size:11px}.logout{width:100%;height:39px;display:flex;align-items:center;gap:11px;padding:0 11px;margin-top:6px;color:#a14f42;background:transparent;border:0;border-radius:8px;text-align:left;cursor:pointer}.logout:hover{background:#fff2ef}.main{min-height:100vh;margin-left:var(--sidebar)}.topbar{height:78px;display:flex;align-items:center;justify-content:space-between;padding:0 32px;background:#fff;border-bottom:1px solid var(--line)}.top-left{display:flex;align-items:center;gap:15px}.toggle{width:36px;height:36px;display:grid;place-items:center;border:1px solid var(--line);border-radius:8px;background:white;color:#68756c;cursor:pointer}.toggle svg{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7}.breadcrumb{color:var(--muted);font-size:12px}.breadcrumb strong{color:var(--ink);font-weight:650}.top-right{display:flex;align-items:center;gap:12px}.top-tenant{color:var(--muted);font-size:12px}.top-avatar{width:34px;height:34px;display:grid;place-items:center;border-radius:50%;background:var(--brand-soft);color:var(--brand);font-size:13px;font-weight:700}.content{width:min(1320px,100%);padding:30px 32px 46px;margin:0 auto}.page-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:20px;margin-bottom:23px}.page-heading h1{margin:0;font-size:25px;line-height:1.25;letter-spacing:-.045em}.page-heading p{margin:7px 0 0;color:var(--muted);font-size:13px}.panel{padding:23px;background:var(--white);border:1px solid var(--line);border-radius:12px;box-shadow:var(--shadow)}.panel-title{margin:0;font-size:15px;letter-spacing:-.02em}.panel-copy{margin:8px 0 0;color:var(--muted);font-size:13px;line-height:1.65}.stat-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:15px;margin-bottom:19px}.stat{padding:19px;background:#fff;border:1px solid var(--line);border-radius:11px}.stat-label{color:var(--muted);font-size:12px}.stat-value{margin-top:11px;font-size:24px;font-weight:700;letter-spacing:-.04em}.stat-note{margin-top:5px;color:#8b958e;font-size:11px}.mobile-overlay{display:none}.mobile-brand{display:none}@media(max-width:1050px){.stat-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:760px){.sidebar{transform:translateX(-100%);box-shadow:12px 0 32px #14251c14}.sidebar.open{transform:translateX(0)}.mobile-overlay.show{display:block;position:fixed;z-index:20;inset:0;background:#10201866}.main{margin-left:0}.topbar{height:67px;padding:0 17px}.content{padding:23px 17px 35px}.top-tenant{display:none}.breadcrumb{font-size:11px}.page-heading h1{font-size:22px}}@media(max-width:480px){.stat-grid{grid-template-columns:1fr 1fr;gap:9px}.stat{padding:14px}.stat-value{font-size:20px}.panel{padding:18px}}
    </style>
    @stack('head')
</head>
<body>
<div class="app-shell">
    <div class="mobile-overlay" id="mobileOverlay" data-sidebar-close></div>
    <aside class="sidebar" id="appSidebar">
        <a class="brand" href="{{ route('dashboard') }}"><img src="{{ asset('logo.png') }}" alt=""><span class="brand-copy"><b>EBEN</b><small>Gestão Escolar</small></span></a>
        <div class="tenant-chip"><small>Unidade atual</small><strong>{{ app(\App\Support\CurrentTenant::class)->get()->name }}</strong></div>
        <nav class="nav" aria-label="Navegação principal">
            <div class="nav-label">Visão geral</div>
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span class="nav-icon"><svg viewBox="0 0 24 24"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></svg></span>Painel</a>

            @if(auth()->user()->hasPermission('people.view') || auth()->user()->hasPermission('people.manage'))
                <div class="nav-label">Comunidade escolar</div>
                @if(auth()->user()->hasPermission('people.manage'))
                    <a class="nav-link {{ request()->routeIs('people.*') ? 'active' : '' }}" href="#"><span class="nav-icon"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.3"/><path d="M3.5 19.5v-1.2a4.7 4.7 0 0 1 4.7-4.7h1.6a4.7 4.7 0 0 1 4.7 4.7v1.2M16 5.3a3.3 3.3 0 0 1 0 6.3m1.2 2.1a4.5 4.5 0 0 1 3.3 4.3v1.5"/></svg></span>Pessoas</a>
                @else
                    <a class="nav-link" href="#"><span class="nav-icon"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.3"/><path d="M3.5 19.5v-1.2a4.7 4.7 0 0 1 4.7-4.7h1.6a4.7 4.7 0 0 1 4.7 4.7v1.2"/></svg></span>Alunos e responsáveis</a>
                @endif
            @endif

            @if(auth()->user()->hasPermission('academic.manage'))
                <div class="nav-label">Acadêmico</div>
                <a class="nav-link" href="#"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="m3 9 9-5 9 5-9 5-9-5Z"/><path d="M6 11v5.5c3.5 3 8.5 3 12 0V11M21 9v6"/></svg></span>Anos e turmas</a>
                <a class="nav-link" href="#"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M5 4.5h14v15H5zM8 8h8M8 11.5h8M8 15h5"/></svg></span>Disciplinas e matrículas</a>
            @endif

            @if(auth()->user()->hasPermission('grades.manage') || auth()->user()->hasPermission('attendance.manage') || auth()->user()->hasPermission('reports.review'))
                <div class="nav-label">Acompanhamento</div>
                @if(auth()->user()->hasPermission('grades.manage'))<a class="nav-link" href="#"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M4 19V5m0 14h16M8 15l3-4 3 2 5-7"/></svg></span>Notas</a>@endif
                @if(auth()->user()->hasPermission('attendance.manage'))<a class="nav-link" href="#"><span class="nav-icon"><svg viewBox="0 0 24 24"><rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M7.5 3.5v3M16.5 3.5v3M3.5 9h17m-12 4 2 2 4-4"/></svg></span>Frequência</a>@endif
                @if(auth()->user()->hasPermission('reports.review') || auth()->user()->hasPermission('reports.publish'))<a class="nav-link" href="#"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M6 3.5h8l4 4v13H6zM14 3.5v4h4M9 12h6M9 15.5h6"/></svg></span>Boletins</a>@endif
            @endif

            @if(auth()->user()->hasPermission('announcements.manage'))
                <div class="nav-label">Comunicação</div><a class="nav-link" href="#"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M4 6.5A2.5 2.5 0 0 1 6.5 4h11A2.5 2.5 0 0 1 20 6.5v8a2.5 2.5 0 0 1-2.5 2.5H10l-5 3v-5.5a2.5 2.5 0 0 1-1-2zM8 9h8m-8 4h5"/></svg></span>Comunicados</a>
            @endif
            @if(auth()->user()->hasPermission('documents.manage') || auth()->user()->hasPermission('documents.review'))
                <div class="nav-label">Secretaria</div><a class="nav-link" href="#"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M7 3.5h7l4 4v13H7a2 2 0 0 1-2-2v-13a2 2 0 0 1 2-2ZM14 3.5v4h4M9 12h6M9 15.5h6"/></svg></span>Documentos</a>
            @endif
            @if(auth()->user()->hasPermission('users.manage') || auth()->user()->hasPermission('roles.manage'))
                <div class="nav-label">Administração</div>
                @if(auth()->user()->hasPermission('users.manage'))<a class="nav-link" href="#"><span class="nav-icon"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3.5 19a5.5 5.5 0 0 1 11 0m2.5-9h4m-2-2v4"/></svg></span>Usuários</a>@endif
                @if(auth()->user()->hasPermission('roles.manage'))<a class="nav-link" href="#"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M12 3.5 19 6v5.5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6zM9 12l2 2 4-4"/></svg></span>Papéis e permissões</a>@endif
            @endif
        </nav>
        <div class="sidebar-bottom"><div class="identity"><span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span><span class="identity-copy"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->email }}</small></span></div><form method="POST" action="{{ route('logout') }}">@csrf<button class="logout" type="submit"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M10 5H5v14h5m4-11 4 4-4 4m4-4H9"/></svg></span>Sair da conta</button></form></div>
    </aside>

    <div class="main">
        <header class="topbar"><div class="top-left"><button class="toggle" type="button" aria-label="Abrir menu" id="sidebarToggle"><svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button><div class="breadcrumb">EBEN <span style="padding:0 7px;color:#b1b9b2">/</span><strong>@yield('title', 'Painel')</strong></div></div><div class="top-right"><span class="top-tenant">{{ app(\App\Support\CurrentTenant::class)->get()->name }}</span><span class="top-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span></div></header>
        <main class="content">@yield('content')</main>
    </div>
</div>
<script>const sidebar=document.getElementById('appSidebar'),overlay=document.getElementById('mobileOverlay');document.getElementById('sidebarToggle')?.addEventListener('click',()=>{sidebar.classList.toggle('open');overlay.classList.toggle('show')});overlay?.addEventListener('click',()=>{sidebar.classList.remove('open');overlay.classList.remove('show')});</script>
@stack('scripts')
</body>
</html>
