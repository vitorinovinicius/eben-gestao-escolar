<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f8f4">
    <title>{{ config('app.name', 'EBEN Gestão Escolar') }}</title>
    <style>
        :root { color-scheme: light; --ink:#1c2926; --muted:#63716b; --green:#245a48; --lime:#dce9b8; --line:#e4e9e1; --paper:#fff; --canvas:#f7f8f4; }
        * { box-sizing:border-box }
        body { margin:0; background:var(--canvas); color:var(--ink); font-family:Inter, ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif; -webkit-font-smoothing:antialiased }
        a { color:inherit; text-decoration:none }
        .shell { width:min(1180px,calc(100% - 48px)); margin:auto }
        header { height:88px; display:flex; align-items:center; justify-content:space-between }
        .brand { display:flex; align-items:center; gap:12px }
        .brand img { width:50px; height:50px; object-fit:contain }
        .brand-name { font-size:15px; font-weight:750; letter-spacing:-.35px }
        .brand-caption { display:block; margin-top:3px; color:var(--muted); font-size:11px; letter-spacing:.06em; text-transform:uppercase }
        .header-note { color:var(--muted); font-size:13px }
        main { padding:52px 0 64px }
        .hero { display:grid; grid-template-columns:1.03fr .97fr; overflow:hidden; min-height:440px; background:var(--paper); border:1px solid var(--line); border-radius:20px; box-shadow:0 16px 50px #24382c0a }
        .hero-copy { display:flex; flex-direction:column; align-items:flex-start; justify-content:center; padding:62px 62px 58px }
        .eyebrow { display:inline-flex; align-items:center; gap:9px; padding:8px 12px; color:var(--green); background:#eff4e5; border-radius:999px; font-size:12px; font-weight:700; letter-spacing:.02em }
        .eyebrow i { display:inline-block; width:7px; height:7px; border-radius:50%; background:#81a655 }
        h1 { max-width:520px; margin:25px 0 16px; font-size:clamp(38px,5vw,58px); line-height:1.02; letter-spacing:-.055em; font-weight:680 }
        .lead { max-width:460px; margin:0; color:var(--muted); font-size:16px; line-height:1.75 }
        .hero-actions { display:flex; align-items:center; gap:18px; margin-top:30px }
        .primary { display:inline-flex; align-items:center; gap:10px; padding:13px 18px; color:#fff; background:var(--green); border-radius:9px; font-size:14px; font-weight:650; box-shadow:0 5px 12px #245a4822 }
        .primary:hover { background:#194a39 }
        .primary svg { width:16px; height:16px }
        .quiet { color:var(--muted); font-size:13px; font-weight:600 }
        .hero-art { position:relative; display:grid; place-items:center; overflow:hidden; min-height:440px; background:#eef2e7 }
        .hero-art:before,.hero-art:after { content:""; position:absolute; border:1px solid #b8cba4; border-radius:50%; width:440px; height:440px; right:-100px; top:-150px }
        .hero-art:after { width:330px; height:330px; right:-45px; top:-95px; border-color:#cfdbbd }
        .art-glow { position:absolute; width:340px; height:340px; border-radius:50%; background:radial-gradient(circle,#dbe8bf 0%,#dbe8bf88 35%,transparent 72%); left:12%; bottom:-130px }
        .art-card { position:relative; z-index:1; width:min(78%,390px); padding:28px; border:1px solid #e1e8d9; border-radius:16px; background:#ffffffea; box-shadow:0 20px 50px #23452a12; transform:rotate(-2deg) }
        .art-top { display:flex; align-items:center; justify-content:space-between; padding-bottom:17px; border-bottom:1px solid var(--line) }
        .art-top img { width:42px; height:42px; object-fit:contain }
        .art-tag { padding:6px 9px; color:#597646; background:#edf3e6; border-radius:99px; font-size:10px; font-weight:700 }
        .art-title { margin:23px 0 16px; font-size:18px; font-weight:700; letter-spacing:-.03em }
        .art-line { height:8px; margin:10px 0; background:#edf0e9; border-radius:10px }
        .art-line.short { width:58% }
        .art-row { display:flex; gap:10px; margin-top:24px }
        .art-pill { flex:1; height:54px; padding:11px; background:#f3f6ee; border-radius:9px }
        .art-pill span { display:block; height:6px; width:65%; margin-bottom:8px; background:#dce5d2; border-radius:8px }
        .art-pill b { font-size:12px; color:var(--green) }
        .section-head { display:flex; align-items:end; justify-content:space-between; margin:42px 2px 17px }
        .section-head h2 { margin:0; font-size:19px; letter-spacing:-.03em }
        .section-head p { margin:0; color:var(--muted); font-size:13px }
        .modules { display:grid; grid-template-columns:repeat(4,1fr); gap:14px }
        .module { min-height:135px; padding:20px; background:var(--paper); border:1px solid var(--line); border-radius:13px }
        .module-icon { display:grid; place-items:center; width:34px; height:34px; margin-bottom:16px; color:var(--green); background:#eff4e5; border-radius:9px }
        .module-icon svg { width:18px; height:18px }
        .module strong { display:block; font-size:13px; font-weight:680 }
        .module small { display:block; margin-top:6px; color:var(--muted); font-size:11px; line-height:1.5 }
        footer { display:flex; justify-content:space-between; padding:25px 2px 34px; color:#849087; font-size:11px }
        @media(max-width:800px) { .hero { grid-template-columns:1fr } .hero-art { min-height:320px; order:-1 } .hero-copy { padding:40px 34px 44px } .modules { grid-template-columns:repeat(2,1fr) } main { padding-top:24px } }
        @media(max-width:520px) { .shell { width:calc(100% - 30px) } header { height:72px } .header-note { display:none } .hero-art { min-height:270px } .art-card { width:80%; padding:20px } .hero-copy { padding:34px 24px 38px } h1 { font-size:40px } .lead { font-size:14px } .section-head { display:block; margin-top:32px } .section-head p { margin-top:7px } .modules { gap:9px } .module { padding:15px; min-height:128px } footer { gap:12px; flex-direction:column } }
    </style>
</head>
<body>
    <div class="shell">
        <header>
            <a class="brand" href="/" aria-label="EBEN Gestão Escolar, início">
                <img src="{{ asset('logo.png') }}" alt="">
                <span><span class="brand-name">EBEN</span><span class="brand-caption">Gestão Escolar</span></span>
            </a>
            <span class="header-note">Organização para a comunidade escolar</span>
        </header>

        <main>
            <section class="hero">
                <div class="hero-copy">
                    <span class="eyebrow"><i></i> Um novo espaço para a escola</span>
                    <h1>Mais cuidado com cada etapa da aprendizagem.</h1>
                    <p class="lead">Uma plataforma para aproximar pessoas, organizar a rotina escolar e acompanhar cada jornada com clareza.</p>
                    <div class="hero-actions">
                        <a class="primary" href="#solucoes">Conheça a plataforma
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                        <a class="quiet" href="{{ route('login') }}">Acessar minha conta</a>
                    </div>
                </div>
                <div class="hero-art" aria-hidden="true">
                    <div class="art-glow"></div>
                    <div class="art-card">
                        <div class="art-top"><img src="{{ asset('logo.png') }}" alt=""><span class="art-tag">ROTINA ESCOLAR</span></div>
                        <div class="art-title">Acompanhar. Cuidar. Desenvolver.</div>
                        <div class="art-line"></div><div class="art-line short"></div>
                        <div class="art-row"><div class="art-pill"><span></span><b>Aprendizagem</b></div><div class="art-pill"><span></span><b>Comunidade</b></div></div>
                    </div>
                </div>
            </section>

            <section id="solucoes" aria-labelledby="modules-title">
                <div class="section-head"><h2 id="modules-title">A escola, conectada em um só lugar</h2><p>Uma base para a rotina de todos</p></div>
                <div class="modules">
                    <article class="module"><span class="module-icon"><svg viewBox="0 0 24 24" fill="none"><path d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20m6-9a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm6-6.5a3.5 3.5 0 0 1 0 6.8M20 20v-1.5a3.5 3.5 0 0 0-2.5-3.35" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></span><strong>Pessoas e vínculos</strong><small>Alunos, famílias e equipes escolares</small></article>
                    <article class="module"><span class="module-icon"><svg viewBox="0 0 24 24" fill="none"><path d="M4 19.5V5.8c0-.8.7-1.3 1.4-1.1L12 6.5l6.6-1.8c.7-.2 1.4.3 1.4 1.1v13.7c0 .7-.7 1.2-1.4 1L12 18.7l-6.6 1.8c-.7.2-1.4-.3-1.4-1Zm8-13v12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span><strong>Vida acadêmica</strong><small>Turmas, disciplinas e acompanhamento</small></article>
                    <article class="module"><span class="module-icon"><svg viewBox="0 0 24 24" fill="none"><path d="M7 3.8h7l4 4V20H7a2 2 0 0 1-2-2V5.8a2 2 0 0 1 2-2Zm7 0v4h4m-9 5h6m-6 3h6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span><strong>Documentos e processos</strong><small>Formulários, revisão e histórico</small></article>
                    <article class="module"><span class="module-icon"><svg viewBox="0 0 24 24" fill="none"><path d="M4 6.5A2.5 2.5 0 0 1 6.5 4h11A2.5 2.5 0 0 1 20 6.5v8a2.5 2.5 0 0 1-2.5 2.5H10l-5 3v-5.5a2.5 2.5 0 0 1-1-2V6.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M8 9h8m-8 4h5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></span><strong>Comunicação escolar</strong><small>Informativos para cada comunidade</small></article>
                </div>
            </section>
        </main>
        <footer><span>© {{ date('Y') }} EBEN Gestão Escolar</span><span>Feito para apoiar a comunidade escolar</span></footer>
    </div>
</body>
</html>
