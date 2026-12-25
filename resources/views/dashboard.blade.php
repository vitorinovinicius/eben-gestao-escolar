@extends('layouts.app')

@section('title', 'Painel')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Olá, {{ auth()->user()->name }}</h1>
            <p>Bem-vindo ao espaço de gestão da sua comunidade escolar.</p>
        </div>
    </div>

    <div class="stat-grid">
        @if(auth()->user()->hasPermission('people.view') || auth()->user()->hasPermission('people.manage'))
            <article class="stat"><div class="stat-label">Comunidade escolar</div><div class="stat-value">Pessoas</div><div class="stat-note">Cadastros e vínculos</div></article>
        @endif
        @if(auth()->user()->hasPermission('academic.manage'))
            <article class="stat"><div class="stat-label">Organização</div><div class="stat-value">Acadêmico</div><div class="stat-note">Anos letivos e turmas</div></article>
        @endif
        @if(auth()->user()->hasPermission('grades.manage') || auth()->user()->hasPermission('attendance.manage'))
            <article class="stat"><div class="stat-label">Acompanhamento</div><div class="stat-value">Registros</div><div class="stat-note">Notas e frequência</div></article>
        @endif
        @if(auth()->user()->hasPermission('documents.manage') || auth()->user()->hasPermission('documents.review'))
            <article class="stat"><div class="stat-label">Secretaria</div><div class="stat-value">Documentos</div><div class="stat-note">Formulários e processos</div></article>
        @endif
    </div>

    <section class="panel">
        <h2 class="panel-title">Seu espaço escolar</h2>
        <p class="panel-copy">A estrutura está preparada para receber os módulos de pessoas, organização acadêmica, acompanhamento e comunicação. Os dados de cada escola permanecem no contexto do tenant autorizado.</p>
    </section>
@endsection
