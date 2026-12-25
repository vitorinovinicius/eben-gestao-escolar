<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar · EBEN Gestão Escolar</title>
    <style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;background:#f7f8f4;color:#1c2926;font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;display:grid;place-items:center;padding:24px}.card{width:min(100%,430px);background:#fff;border:1px solid #e4e9e1;border-radius:18px;padding:34px;box-shadow:0 18px 48px #24382c0c}.brand{display:flex;align-items:center;gap:12px;margin-bottom:34px}.brand img{width:48px;height:48px;object-fit:contain}.brand strong{display:block;font-size:15px}.brand small{display:block;margin-top:3px;color:#63716b;font-size:11px;letter-spacing:.06em;text-transform:uppercase}h1{margin:0 0 8px;font-size:27px;letter-spacing:-.04em}.intro{margin:0 0 25px;color:#63716b;font-size:14px;line-height:1.6}label{display:block;margin:17px 0 7px;font-size:13px;font-weight:650}input[type=email],input[type=password]{width:100%;height:46px;padding:0 13px;border:1px solid #d9e0d7;border-radius:8px;background:#fff;font:inherit}input:focus{outline:3px solid #245a4826;border-color:#245a48}.remember{display:flex;align-items:center;gap:8px;margin:17px 0;color:#53625a;font-size:13px}.remember label{margin:0;font-weight:500}.button{width:100%;height:46px;border:0;border-radius:8px;background:#245a48;color:#fff;font:inherit;font-size:14px;font-weight:650;cursor:pointer}.button:hover{background:#194a39}.error{margin-top:14px;padding:11px 12px;background:#fff0ed;color:#a33d2d;border-radius:8px;font-size:13px}.back{display:block;margin-top:20px;text-align:center;color:#63716b;font-size:13px;text-decoration:none}.back:hover{color:#245a48}
    </style>
</head>
<body>
<main class="card">
    <a class="brand" href="/" aria-label="Voltar ao início"><img src="{{ asset('logo.png') }}" alt=""><span><strong>EBEN</strong><small>Gestão Escolar</small></span></a>
    <h1>Acesse sua conta</h1>
    <p class="intro">Entre com seu e-mail e senha para acessar a área da sua escola.</p>
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
        <label for="password">Senha</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        <div class="remember"><input id="remember" name="remember" type="checkbox" value="1"><label for="remember">Manter conectado</label></div>
        <button class="button" type="submit">Entrar</button>
        @if ($errors->any()) <div class="error" role="alert">{{ $errors->first() }}</div> @endif
    </form>
    <a class="back" href="/">Voltar ao início</a>
</main>
</body>
</html>
