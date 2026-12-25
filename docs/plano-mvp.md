# Plano inicial do MVP escolar

## Stack

Na verificação de 25/12/2026, PHP 8.6.1 é a versão estável atual e Laravel 13 é a versão estável atual. Laravel 13 declara suporte para PHP 8.3–8.6. A aplicação usa `php: ^8.6` e `laravel/framework: ^13.17`, com versões resolvidas travadas no `composer.lock`. Fontes: [PHP downloads](https://www.php.net/downloads.php) e [Laravel 13 release notes](https://laravel.com/docs/13.x/releases).

## Referências analisadas

### meuboteco

Tem autenticação por sessão, contas ativas/inativas, papéis, middleware, validação, serviços, relatórios, notificações e telas Blade. Reutilizar somente padrões e conceitos: autenticação, telas administrativas, listagens, filtros, notificações e organização de operações. As permissões escolares precisam considerar papel e vínculo com aluno, turma, disciplina e ano letivo; o papel sozinho não deve expor dados acadêmicos.

O projeto declara PHP 8.3 e Laravel 13. Seu diretório de trabalho tem mudanças locais não commitadas. Foi inspecionado em modo somente leitura e não deve ser alterado.

### corp-bio-manguinhos-web

É um projeto legado Laravel 8 com dependências antigas. Seu fluxo divide formulários em seções e subseções, atribui cada seção a um setor e usuário, permite preenchimento, análise, solicitação de correção e conclusão, envia avisos por e-mail e gera `.docx` com conteúdo e imagens.

Podem inspirar o novo fluxo: atribuição por etapa, formulário estruturado, encaminhamento, retorno para correção, aviso ao próximo responsável e exportação consolidada para Word. Não copiar diretamente: dependências e código Laravel 8, estados numéricos ambíguos, nem transições de estado por `GET`. No sistema escolar, as transições terão autorização, validação, motivo quando necessário e evento histórico próprio. Os dois projetos de referência permanecem intactos.

## Escopo priorizado

### P0 — base, tenants e acesso

- Multi-tenancy desde o início: cada escola/organização é um tenant, com isolamento de dados obrigatório.
- Login sem cadastro público.
- Cadastro de alunos, responsáveis, professores e funcionários.
- Ano letivo, séries, turmas, disciplinas e matrículas.
- Usuário autenticável separado do cadastro de pessoa; uma conta poderá pertencer a um ou mais tenants conforme a política confirmada.
- Papéis, atribuições e vínculos de pessoa sempre pertencem ao tenant; permissões podem ser um catálogo global de capacidades, sem concessão implícita.
- Policies e consultas limitadas pelo vínculo acadêmico e autorização familiar.

### P1 — rotina acadêmica

- Registro e consulta de notas e frequência.
- Docentes limitados às turmas e disciplinas atribuídas.
- Revisão conforme fluxo definido pela escola e trilha de eventos.

### P2 — boletins e comunicados

- Preparar, revisar e publicar boletins.
- Portal autenticado para responsáveis autorizados.
- Correções com justificativa, nova versão e preservação do boletim já publicado.
- Comunicados com seleção de público/turma e registro da publicação.

### P3 — documentos

- Formulário ou arquivo com etapas configuráveis de preenchimento, revisão, devolução e aprovação.
- Histórico de responsáveis, transições, observações e versões.
- Anexos em armazenamento privado, acessados por rota autorizada.

## Fluxos principais

1. **Configuração e matrícula:** secretaria prepara o ano letivo, turmas e disciplinas; cadastra pessoas, vínculos familiares e matrícula.
2. **Professor:** abre suas turmas atribuídas, registra frequência e notas e envia para revisão quando aplicável.
3. **Boletim:** usuários autorizados preparam e revisam; publicação libera uma versão aos responsáveis vinculados. Correção exige justificativa e cria nova versão.
4. **Responsável:** autentica-se e vê somente os alunos associados e autorizados, seus boletins, frequência e comunicados direcionados.
5. **Comunicado:** usuário autorizado cria, segmenta, revisa e publica; o sistema registra autor, público e data.
6. **Documento:** uma etapa é atribuída, preenchida e enviada; o próximo responsável revisa, aprova ou devolve com observação. Cada ação compõe histórico.

## Modelo de dados inicial

| Área | Entidades |
| --- | --- |
| Tenancy | `tenants` (escolas/organizações), estado e configurações institucionais |
| Identidade | `users`, associação usuário–tenant, `people`, papéis por tenant, catálogo global de `permissions` e vínculos papel–permissão |
| Pessoas | Perfis de aluno, responsável, docente e funcionário; relação responsável–aluno com tipo e situação da autorização |
| Acadêmico | `school_years`, séries/níveis, `classrooms`, `subjects`, `class_subjects`, `enrollments` e atribuições de docentes |
| Avaliação | Períodos configuráveis, avaliações, notas, aulas/encontros e registros de frequência |
| Boletins | Versões, itens, estado, publicação, autor, data e motivo da correção |
| Comunicação | Comunicados, segmentações, publicação e público-alvo |
| Documentos | Modelos, processos, etapas, atribuições, submissões, versões de arquivo e eventos |
| Auditoria | Eventos com ator, ação, alvo e data, sem duplicar dados pessoais sensíveis sem necessidade |

## Arquitetura proposta

Monólito Laravel em DDD simples, organizado por módulos de negócio: Tenancy, Identity, Pessoas, Acadêmico, Acompanhamento, Comunicação, Documentos e Auditoria. Controllers ficam na borda HTTP: recebem Form Requests, delegam a Actions/Use Cases do módulo e retornam view ou redirect. Regras de negócio e transições ficam nos módulos; Eloquent é usado diretamente onde suficiente, sem criar repositórios genéricos por padrão.

Toda consulta e gravação de dado escolar deve incluir tenant. Resolver tenant pela associação autenticada/contexto selecionado no servidor, nunca confiar apenas num `tenant_id` recebido do navegador. Aplicar escopo tenant em policies e consultas, validar que chaves relacionadas pertencem ao mesmo tenant e verificar acesso cruzado entre escolas. Interface Blade usa shell persistente com sidebar, cabeçalho e componentes de listagem/cartão seguindo o padrão visual do meuboteco, com marca e paleta EBEN e nomes escolares. Notificações assíncronas podem usar filas quando os canais forem decididos.

Não decidir agora um motor de workflow genérico nem pacote externo de permissões. A primeira organização/tenant poderá ser a escola piloto, mas o schema e as autorizações já devem suportar múltiplos tenants sem compartilhamento acidental de dados.

## Privacidade, segurança e auditoria

- Não permitir cadastro público de estudante/funcionário nem acesso por ID sem policy.
- Isolar todos os registros escolares por tenant, inclusive buscas, exports, arquivos, jobs e notificações; validar relações dentro do mesmo tenant.
- Definir se usuários podem pertencer a várias escolas e como selecionam a escola ativa sem misturar sessões ou resultados.
- Restringir leitura por usuário autenticado, papel, matrícula, turma, disciplina e relação familiar autorizada.
- Guardar documentos e anexos em disco privado; servir download somente após autorização.
- Validar tamanho, tipo e conteúdo de arquivos; registrar autor e data de envio.
- Registrar lançamento, edição, revisão, publicação e correção de dados acadêmicos; evitar apagar versões publicadas.
- Guardar motivo e autor das correções de boletim. Definir quais perfis podem aprovar e publicar antes de implementar.
- Aplicar princípio de minimização e definir retenção e acesso para dados de menores com a escola.

## Decisões pendentes da escola

1. Modelo de tenancy: escola individual ou organização com unidades; conta pode pertencer a uma ou várias escolas? Quem cria e administra tenants?
2. Estrutura de etapas, séries, turmas e períodos; possibilidade de mais de uma matrícula ativa.
3. Fórmula de nota, pesos, arredondamento, recuperação e critérios de aprovação.
4. Frequência: por aula, disciplina ou período; justificativas e regras de fechamento.
5. Quem revisa/publica boletins e quem autoriza/corrige uma publicação; necessidade de motivo ou aprovação dupla.
6. Como validar vínculo, guarda e eventuais restrições de acesso de responsáveis.
7. Papéis reais e permissões de cada perfil em cada tenant.
8. Públicos e canais de comunicados.
9. Primeiros tipos de formulário/documento e etapas responsáveis.
10. Retenção, arquivamento e exclusão de dados e documentos.

## Próximas etapas

1. **Concluído:** esqueleto Laravel 13/PHP 8.6, identidade visual EBEN e ambiente Docker/MySQL.
2. **Base inicial implementada:** tenants, memberships, tenant resolver, pessoas, papéis e permissões; falta consolidar policies e restrições relacionais contra associação cruzada.
3. **Base inicial implementada:** login/logout, rate limit de login, painel autenticado e contas de demonstração. O shell visual segue sidebar/header, usa marca EBEN e exibe itens segundo permissões; destinos de módulos ainda são placeholders.
4. Consolidar o módulo Identity/Tenancy em Actions/use cases e controllers finos; criar administração de contas, memberships, papéis e permissões.
5. Confirmar escopos e permissões com a escola; criar cadastros de pessoas e vínculos familiares.
6. Implementar estrutura acadêmica e matrículas com tenant obrigatório.
7. Implementar notas/frequência conforme decisões confirmadas.
8. Implementar boletins, publicação, comunicados e, depois, fluxo documental.
