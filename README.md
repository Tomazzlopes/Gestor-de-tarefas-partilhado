# Gestor de tarefas partilhado

## 1. Sobre o projeto
Este projeto foi desenvolvido no âmbito da unidade curricular de Programação para a Web em PHP, do curso de Engenharia Informática da Escola Superior de Tecnologia de Santarém, pertencente ao Instituto Politécnico de Santarém.
O projeto consiste numa aplicação onde equipas, famílias ou turmas partilham listas de tarefas com prazos e
responsáveis, e cada membro recebe avisos por email.
**Ano letivo:** 2026/2027

**Estado do projeto:** Em desenvolvimento

---

## 2. Objetivos

### Objetivo principal

Criar um sistema funcional e aprender os conceitos lá implementados

### Objetivos específicos
- Um utilizador pode criar um grupo e convidar membros por email.
- Cada convite possui:
  - Um token de uso único.
  - Uma validade de 7 dias.
  - Um link de registo para utilizadores sem conta.
- Permissões dos utilizadores:
  - O dono do grupo gere os membros.
  - Os membros podem criar, editar e concluir tarefas.
- Cada tarefa contém:
  - Título.
  - Descrição.
  - Prazo.
  - Responsável.
  - Estado.
- Quando uma tarefa é atribuída, é enviado imediatamente um email ao responsável.
- Todos os dias, às 8h, é enviado por cron um resumo por email contendo:
  - Tarefas que vencem nesse dia.
  - Tarefas em atraso.
  - Nenhum email é enviado caso não existam tarefas pendentes.
- Cada utilizador pode configurar as preferências de notificação:
  - Email imediato.
  - Apenas resumo diário.
  - Nenhuma notificação.
- O site inclui um centro de notificações com:
  - Uma tabela `notificacoes`.
  - Estado de leitura ou não leitura.
  - Contador de notificações não lidas no menu.
- As tarefas podem ter comentários.
  - Os restantes participantes são notificados sobre novos comentários.
- As tarefas podem ser recorrentes:
  - Recorrência semanal.
  - Recorrência mensal.
  - Novas tarefas são geradas automaticamente pelo cron.
- Cada tarefa mantém um histórico de alterações com:
  - Utilizador que realizou a alteração.
  - Campo alterado.
  - Valor anterior e novo valor.
  - Data e hora da alteração.
---

## 3. Aluno/os

| Nome | Número de aluno |
|------|-----------------|
| Tomás Lopes | 250000927 |
| XXXXXXXXXXX | [Número] | 

---

## 4. Acesso à aplicação
- **Repositório:** http://github.com/Tomazzlopes/Gestor-de-tarefas-partilhado
---

## 5. Funcionalidades

### 5.1 Autenticação

- [ ] Registo de utilizadores
- [ ] Confirmação do email no registo através de token de uso único e com validade
- [ ] Login clássico com palavra-passe guardada por `password_hash()` e verificada por `password_verify()`
- [ ] Logout
- [ ] Recuperação de palavra-passe por email com token de uso único válido por, no máximo, 30 minutos
- [ ] Regeneração do ID de sessão após login com `session_regenerate_id(true)` e destruição da sessão no logout

### 5.2 Gestão de grupos

- [ ] Criação de grupos
- [ ] Listagem de grupos
- [ ] Gestão de membros
- [ ] Remoção de membros
- [ ] Sistema de permissões
- [ ] Envio de convites por email
- [ ] Convites com token de utilização única e validade de 7 dias
- [ ] Registo através de convite

### 5.3 Gestão de tarefas

- [ ] Criação de tarefas
- [ ] Visualização de tarefas
- [ ] Edição de tarefas
- [ ] Conclusão de tarefas
- [ ] Definição de prazos
- [ ] Atribuição de responsáveis
- [ ] Gestão do estado das tarefas

### 5.4 Sistema de notificações

- [ ] Notificação imediata por email
- [ ] Resumo diário às 08h00
- [ ] Identificação de tarefas em atraso
- [ ] Identificação de tarefas que vencem no dia
- [ ] Exclusão de resumos sem tarefas pendentes
- [ ] Gestão das preferências de notificação
- As notificações e os códigos de autenticação são enviados por email; não será usado SMS.

### 5.5 Segurança

- [ ] Consultas à base de dados com PDO e *prepared statements*
- [ ] Token CSRF em todos os formulários que alteram dados
- [ ] Escape da saída HTML com `htmlspecialchars()`
- [ ] Limitação de tentativas de login e pedidos de código por email e por IP, registadas na base de dados
- [ ] Credenciais reais da base de dados e SMTP não devem ser publicadas no repositório

### 5.6 Funcionalidades adicionais (opcionais)

- [ ] Centro de notificações
- [ ] Comentários nas tarefas
- [ ] Tarefas recorrentes
- [ ] Histórico de alterações
- [ ] Login com código de 6 dígitos enviado por email, guardado com hash, válido por 10 minutos e limitado a 5 tentativas
- [ ] Autenticação de dois fatores TOTP compatível com Google/Microsoft Authenticator (RFC 6238), configurada por QR code e com códigos de recuperação de uso único

---

## 6. Tecnologias utilizadas

### 6.1 Frontend

| Tecnologia | Finalidade |
|------------|------------|
| HTML5 dentro de ficheiros PHP | Estrutura das páginas e formulários |
| CSS3 | Estilização da aplicação |

### 6.2 Backend

| Tecnologia | Finalidade |
|------------|------------|
| PHP puro | Páginas e validação básica dos formulários |
| PDO | Ligação e valores de exemplo no mesmo ficheiro, `includes/db.php`; as páginas ainda não usam essa ligação |
| MySQL/MariaDB | Esquema inicial definido em `sql/schema.sql`; a ligação precisa dos dados da base de dados |
| PHPMailer ou `mail()` | Envio de email a decidir quando essa funcionalidade for desenvolvida |

### 6.3 Base de dados

| Tecnologia | Finalidade |
|------------|------------|
| MySQL / MariaDB | Armazenamento e gestão de dados |

### 6.4 Ferramentas de desenvolvimento

| Ferramenta | Finalidade |
|------------|------------|
| Visual Studio Code | Desenvolvimento de código |
| Git | Controlo de versões |
| GitHub | Gestão do repositório |
| GitHub Actions | Publicação automática |
| Hostinger | Alojamento da aplicação |
| Cron | Execução de tarefas agendadas |
---

## 7. Estrutura do projeto
Por agora, existem quatro páginas em PHP com estrutura HTML e validação básica. A ligação PDO e o esquema SQL estão preparados, mas ainda não estão ligados às páginas.

```text
.
├── .github/
│   └── workflows/
├── assets/
│   ├── css/
│   │   ├── auth-base.css
│   │   ├── confirmar.css
│   │   ├── login.css
│   │   ├── recuperar.css
│   │   └── registo.css
│   └── html/
│       ├── confirmar.php
│       ├── login.php
│       ├── recuperar.php
│       └── registo.php
├── auth/
├── docs/
│   └── img/
├── groups/
├── includes/
│   └── db.php
├── notifications/
├── settings/
├── sql/
│   └── schema.sql
└── tasks/
```

### Explicação das pastas

| Pasta | Finalidade |
|-------|------------|
| `.github/workflows/` | Guardar o workflow do GitHub Actions que publica a aplicação na Hostinger. |
| `assets/css/` | Guardar os estilos comuns e um ficheiro CSS específico para cada página. |
| `assets/html/` | Guardar as páginas PHP com o HTML e a validação básica de login, registo, recuperação e confirmação. |
| `auth/` | Reservar para a lógica de autenticação que será desenvolvida mais tarde. |
| `docs/img/` | Guardar capturas de ecrã incluídas na documentação do README. |
| `groups/` | Organizar as páginas e operações de grupos, membros e convites. |
| `includes/` | Guardar `db.php`, que contém os valores de ligação e devolve uma ligação PDO MySQL. |
| `notifications/` | Organizar as funcionalidades e preferências de notificações. |
| `settings/` | Organizar as páginas de definições e preferências da conta. |
| `sql/` | Guardar `schema.sql`, que cria as tabelas iniciais da aplicação. |
| `tasks/` | Organizar as páginas e operações de criação, edição, visualização e conclusão de tarefas. |

Os formulários ainda não guardam dados, iniciam sessão nem enviam emails. Para configurar o PDO, preenche os valores de exemplo no início de `includes/db.php`. Não coloques credenciais reais num ficheiro versionado ou publicado. Não é utilizado JavaScript.

---

## 8. Base de dados

O esquema inicial está em `sql/schema.sql`. Cria primeiro uma base de dados MySQL/MariaDB vazia e importa esse ficheiro. Depois preenche os valores de ligação no início de `includes/db.php`. Ainda não existe uma ligação testada e as páginas de autenticação não usam PDO.

### 8.1 Tabelas essenciais do esquema inicial

| Tabela | Dados principais | Finalidade |
|---|---|---|
| `users` | `id`, `first_name`, `last_name`, `email`, `password_hash` | Guardar utilizadores. O email é único e a palavra-passe será guardada como hash. |
| `task_groups` | `id`, `name`, `owner_user_id` | Guardar grupos e identificar o dono de cada grupo. |
| `group_members` | `group_id`, `user_id` | Associar utilizadores aos grupos de que são membros. |
| `tasks` | `id`, `group_id`, `title`, `description`, `status`, `due_at`, `created_by_user_id`, `responsible_user_id` | Guardar tarefas, o grupo, o estado, o prazo, quem criou e quem é responsável. |

As tabelas de convites, tokens de email e limite de tentativas ficam para quando essas funcionalidades forem desenvolvidas.

### 8.2 Relações entre tabelas

- Um utilizador pode ser dono de vários grupos e também pode ser membro de outros.
- `group_members` associa os membros que não são donos aos grupos; `task_groups.owner_user_id` identifica o dono.
- Um grupo tem várias tarefas.
- Cada tarefa pertence a um grupo, tem um utilizador que a criou e pode ter um utilizador responsável.
- Cada grupo tem exatamente um dono, guardado em `task_groups.owner_user_id`. Os membros adicionais ficam em `group_members`.

### 8.3 Ordem de implementação

1. Criar uma base de dados vazia e importar `sql/schema.sql`.
2. Preencher os dados da base de dados em `includes/db.php` e testar a ligação PDO.
3. Fazer o registo guardar a palavra-passe com `password_hash()`; assim existe uma conta para testar.
4. Ligar o login: procurar pelo email com uma consulta preparada e verificar o hash com `password_verify()`.
5. Criar grupos com `owner_user_id`, adicionar membros e criar tarefas. Em cada pedido, o PHP confirma que a pessoa pertence ao grupo antes de permitir consultar ou alterar os seus dados.

O esquema SQL já foi criado, mas ainda não foi executado numa base de dados real. `includes/db.php` contém apenas valores de exemplo; não publiques credenciais reais no repositório.

---

## 9. Aspetos técnicos

Esta secção descreve o fluxo previsto para orientar o desenvolvimento. As páginas atuais são apenas a estrutura visual e a validação básica dos formulários; nenhuma autenticação está implementada.

### 9.1 Registo, confirmação e login

1. A pessoa preenche o formulário de registo com nome, email e palavra-passe.
2. O servidor valida os campos e guarda apenas o hash da palavra-passe, criado com `password_hash()`. A conta fica por confirmar.
3. É enviado um email com um link de confirmação. O token do link é de uso único e tem validade limitada.
4. Ao abrir um link válido, o servidor confirma a conta e invalida o token.
5. No login, o browser envia o email e a palavra-passe ao servidor através de `POST` (por HTTPS).
6. O PHP verifica que os campos foram preenchidos e que o email tem um formato válido. Depois procura o utilizador pelo email com uma consulta PDO preparada.
7. A base de dados devolve o hash guardado, não a palavra-passe original. O PHP compara a palavra-passe enviada com esse hash usando `password_verify()`; não compara duas palavras-passe em texto simples.
8. O servidor também confirma que a conta já verificou o email. Se o utilizador não existir, a palavra-passe não corresponder ou o email não estiver confirmado, mostra uma mensagem genérica e não inicia sessão.
9. Se tudo estiver correto, o servidor chama `session_regenerate_id(true)`, guarda o ID do utilizador na sessão e redireciona para uma página protegida. As páginas protegidas verificam essa sessão em cada pedido.
10. O logout destrói a sessão.

`htmlspecialchars()` serve para escapar valores quando são apresentados dentro do HTML, por exemplo ao voltar a preencher o campo do email. Não valida credenciais nem deve ser aplicado à palavra-passe antes de a verificar.

Se a pessoa não se lembrar da palavra-passe, pede um link de recuperação por email. O token é de uso único e expira em, no máximo, 30 minutos. Ao definir uma nova palavra-passe, o servidor guarda o novo hash e invalida o token.

Como extensões opcionais, o projeto pode permitir login com um código de seis dígitos enviado por email (guardar apenas o hash, expirar em 10 minutos e aceitar no máximo cinco tentativas) e autenticação TOTP segundo a RFC 6238, configurada por QR code e acompanhada por códigos de recuperação de uso único.

### 9.2 Grupos, membros e permissões

Um utilizador autenticado pode criar um grupo e torna-se o seu dono. O dono pode convidar e remover membros. Os membros podem consultar o grupo e criar, editar e concluir tarefas. Em cada pedido, o servidor verifica a sessão e a pertença/permissão para o grupo; esconder uma ação na interface não substitui esta verificação.

### 9.3 Convites por email

O dono indica o email da pessoa a convidar. O sistema cria um token aleatório de uso único, válido durante **7 dias**, e envia um link por email. Se a pessoa já tem conta, inicia sessão e aceita o convite. Se ainda não tem conta, regista-se a partir do convite e, depois de confirmar o email, pode aceitá-lo. O servidor valida o token e a correspondência do email antes de adicionar a pessoa ao grupo; depois, invalida o token. Abrir o link com `GET` apenas apresenta o convite; a aceitação que altera dados acontece com `POST`.

### 9.4 Tarefas e notificações

Cada tarefa pertence a um grupo e guarda título, descrição, prazo, responsável e estado. Um membro autorizado cria ou edita a tarefa e pode atribuí-la a um membro do mesmo grupo.

Quando uma tarefa é atribuída, o responsável recebe um email imediato se tiver escolhido essa preferência. Cada utilizador pode selecionar uma das opções: notificações imediatas, apenas resumo diário ou nenhuma notificação. O resumo diário inclui tarefas que vencem nesse dia e tarefas em atraso; quem não tem tarefas pendentes não recebe email. O centro de notificações, comentários e tarefas recorrentes são extensões previstas no projeto e só devem ser descritos como implementados depois de serem construídos.

### 9.5 Tarefa agendada (cron)

Um único `cron.php` será executado diariamente pelo cron da Hostinger para procurar tarefas que vencem nesse dia ou que estão em atraso e enviar os resumos aos utilizadores que escolheram essa opção. A configuração do horário deve considerar que o cron da Hostinger usa UTC, para corresponder às 08h pretendidas. O cron também poderá gerar tarefas recorrentes caso essa extensão seja implementada.

### 9.6 Segurança

Estes requisitos serão aplicados quando a autenticação e a base de dados forem implementadas: consultas PDO com *prepared statements*, tokens CSRF, saída HTML escapada com `htmlspecialchars()`, limitação de tentativas e palavras-passe guardadas com hash. As páginas atuais não guardam dados nem alteram contas.

### 9.7 Envio de email

O envio por email ainda não está implementado. A opção entre SMTP com PHPMailer e a função `mail()` será definida quando esta funcionalidade for desenvolvida. Não serão enviados SMS.

### 9.8 Publicação automática

O workflow `.github/workflows/deploy.yml` publica por FTPS após um `git push` para `main`, ou pode ser iniciado manualmente em **Actions**. Configura estes GitHub Actions Secrets: `HOSTINGER_FTP_HOST`, `HOSTINGER_FTP_USER` e `HOSTINGER_FTP_PASSWORD`. Configura também a variável `HOSTINGER_FTP_TARGET_DIR` com a pasta de destino que aparece na conta FTP da Hostinger (por exemplo, `public_html/`, se esse for o destino correto da conta). O workflow não apaga ficheiros antigos no servidor e exclui pastas de configuração, documentação e scripts SQL.

---

## 10. Fluxo de pedidos e respostas HTTP

O diagrama e os endereços abaixo descrevem o fluxo pretendido, não funcionalidades já implementadas. Atualmente, os quatro ficheiros em `assets/html/` apresentam páginas e validam alguns campos; não guardam contas nem enviam emails. Quando o backend for desenvolvido, `GET` mostrará páginas e `POST` executará operações; após um `POST` bem-sucedido será usado o padrão *Post/Redirect/Get*.

```mermaid
flowchart TD
    A[Visitante] -->|GET e POST: registo| B[Conta por confirmar]
    B -->|Email com token| C[Confirmação do email]
    C -->|Token válido e não usado| D[Conta confirmada]
    D -->|POST: login válido| E[Painel do utilizador]
    E -->|POST: criar grupo| F[Grupo criado; utilizador é dono]
    F -->|POST: convidar email| G[Convite enviado; token válido 7 dias]
    G -->|Convite aceite por POST| H[Convidado passa a membro]
    H -->|GET: consultar grupo| I[Lista de tarefas]
    I -->|POST: criar ou editar tarefa| J[Tarefa guardada com responsável e prazo]
    J -->|Preferência permite email imediato| K[Email ao responsável]
    I -->|POST: concluir tarefa| L[Estado atualizado]
    M[Cron diário] -->|Seleciona tarefas do dia e em atraso| N[Resumo diário por email]
    E -->|POST: alterar preferências| O[Preferências guardadas]
    O -.-> K
    O -.-> N
```

### 10.1 Registo e confirmação de email

| Pedido | Dados enviados | Processamento e resposta |
|---|---|---|
| `GET /auth/registo.php` | — | Mostra o formulário (`200 OK`). |
| `POST /auth/registo.php` | Nome, email, palavra-passe e token CSRF | Valida dados, guarda o hash da palavra-passe e cria a conta por confirmar. Envia um link de confirmação. Redireciona (`303`) para uma página de aviso ou devolve o formulário com erros. |
| `GET /auth/confirmar-email.php?token=...` | Token de confirmação | Valida prazo e uso do token, confirma a conta e invalida o token. Mostra o resultado; token expirado/inválido é recusado. |

### 10.2 Login, logout e recuperação de palavra-passe

| Pedido | Dados enviados | Processamento e resposta |
|---|---|---|
| `GET /auth/login.php` | — | Mostra o formulário de login (`200 OK`). |
| `POST /auth/login.php` | Email, palavra-passe e token CSRF | Valida os campos e procura a conta por email com PDO preparado. Usa `password_verify()` para comparar a palavra-passe recebida com o hash guardado. Se a conta existir, a palavra-passe corresponder e o email estiver confirmado, regenera o ID da sessão e redireciona (`303`) para o painel; caso contrário, mostra uma mensagem genérica. |
| `POST /auth/logout.php` | Token CSRF | Destrói a sessão e redireciona (`303`) para o login ou página inicial. |
| `POST /auth/recuperar.php` | Email e token CSRF | Solicita a recuperação e envia o link quando a conta existe. A resposta não deve revelar se um email está registado. |
| `POST /auth/nova-palavra-passe.php` | Token, nova palavra-passe e token CSRF | Valida token de uso único com validade máxima de 30 minutos, guarda o novo hash e invalida o token. |

### 10.3 Criação de grupos

| Pedido | Dados enviados | Processamento e resposta |
|---|---|---|
| `GET /groups/criar.php` | Sessão autenticada | Mostra o formulário; sem sessão, redireciona para o login. |
| `POST /groups/criar.php` | Nome do grupo e token CSRF | Valida o nome, cria o grupo e associa o utilizador autenticado como dono. Redireciona (`303`) para o grupo criado. |

### 10.4 Envio e aceitação de convites

| Pedido | Dados enviados | Processamento e resposta |
|---|---|---|
| `POST /groups/convidar.php` | Email, ID do grupo e token CSRF | Confirma que a pessoa autenticada é dona, cria convite de uso único válido por 7 dias e envia o link. |
| `GET /groups/convite.php?token=...` | Token do convite | Verifica e apresenta o convite, mas não altera a pertença ao grupo nem consome o token. |
| `POST /groups/aceitar-convite.php` | Token, sessão autenticada e token CSRF | Valida convite, validade e email da conta; adiciona o membro e invalida o token. Se não existir conta, a pessoa segue primeiro o fluxo de registo/confirmar email. |

### 10.5 Criação e edição de tarefas

| Pedido | Dados enviados | Processamento e resposta |
|---|---|---|
| `GET /tasks/criar.php?grupo=...` | Sessão e ID do grupo | Confirma que a pessoa pertence ao grupo e mostra o formulário. |
| `POST /tasks/criar.php` | Grupo, título, descrição, prazo, responsável e token CSRF | Valida campos, autorização e responsável pertencente ao grupo; guarda a tarefa. Envia email imediato ao responsável se essa for a preferência dele. |
| `POST /tasks/editar.php` | ID da tarefa, campos alterados e token CSRF | Confirma acesso ao grupo, valida os dados e guarda alterações. Redireciona para a tarefa/lista ou apresenta erro. |

### 10.6 Conclusão de tarefas

`POST /tasks/concluir.php` recebe o ID da tarefa e o token CSRF. O servidor confirma a sessão e a pertença ao grupo, atualiza o estado para concluído e redireciona (`303`) para a lista ou detalhe da tarefa. Um pedido sem autorização ou com token inválido é recusado.

### 10.7 Preferências e resumo diário

As preferências são alteradas através de um `POST` autenticado com token CSRF. O `cron.php` é executado pelo alojamento, não pelo browser: procura tarefas que vencem no dia ou estão em atraso e envia o resumo apenas aos utilizadores com a preferência de resumo diário e tarefas pendentes. Não envia email a quem não tem tarefas relevantes.

---

## 11. Interface da aplicação

### 11.1 Página inicial

[Inserir captura de ecrã e legenda.]

### 11.2 Página de login

[Inserir captura de ecrã e legenda.]

### 11.3 Página de registo

[Inserir captura de ecrã e legenda.]

### 11.4 Painel principal

[Inserir captura de ecrã e legenda.]

### 11.5 Gestão de grupos

[Inserir captura de ecrã e legenda.]

### 11.6 Gestão de tarefas

[Inserir captura de ecrã e legenda.]

### 11.7 Perfil do utilizador

[Inserir captura de ecrã e legenda.]

---

