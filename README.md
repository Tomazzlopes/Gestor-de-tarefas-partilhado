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
- [ ] Credenciais de base de dados e SMTP fora do repositório; apenas `config.example.php` sem segredos será versionado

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
| HTML5 | Estrutura das páginas |
| CSS3 | Estilização da aplicação |
| JavaScript | Interatividade da aplicação |

### 6.2 Backend

| Tecnologia | Finalidade |
|------------|------------|
| PHP sem frameworks | Processamento e lógica da aplicação |
| PDO | Comunicação com a base de dados através de consultas preparadas |
| PHPMailer (previsto; confirmar quando instalado) | Envio de email por SMTP; a biblioteca e a versão usadas serão indicadas quando escolhidas |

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
Estrutura inicial de pastas. Os ficheiros das páginas serão adicionados à medida que cada funcionalidade for implementada.

```text
.
├── .github/
│   └── workflows/
├── assets/
│   ├── css/
│   ├── img/
│   └── js/
├── auth/
├── config/
├── docs/
│   └── img/
├── groups/
├── includes/
├── notifications/
├── settings/
├── sql/
└── tasks/
```

### Explicação das pastas

| Pasta | Finalidade |
|-------|------------|
| `.github/workflows/` | Guardar o workflow do GitHub Actions que publica a aplicação na Hostinger. |
| `assets/css/` | Guardar os ficheiros CSS para o aspeto visual das páginas. |
| `assets/img/` | Guardar imagens utilizadas na aplicação, como logótipos e ícones. |
| `assets/js/` | Guardar código JavaScript para interações no browser. |
| `auth/` | Organizar páginas e operações de registo, login, confirmação de email e recuperação de palavra-passe. |
| `config/` | Guardar a configuração da aplicação, mantendo credenciais reais fora do repositório. |
| `docs/img/` | Guardar capturas de ecrã incluídas na documentação do README. |
| `groups/` | Organizar as páginas e operações de grupos, membros e convites. |
| `includes/` | Guardar componentes PHP partilhados, como ligação à base de dados, sessão e funções auxiliares. |
| `notifications/` | Organizar as funcionalidades e preferências de notificações. |
| `settings/` | Organizar as páginas de definições e preferências da conta. |
| `sql/` | Guardar scripts SQL para criar e atualizar a base de dados. |
| `tasks/` | Organizar as páginas e operações de criação, edição, visualização e conclusão de tarefas. |

As pastas estão vazias por enquanto. Os ficheiros serão adicionados à medida que cada funcionalidade for implementada.

---

## 8. Base de dados

### 8.2 Descrição das tabelas

| Tabela | Descrição |
|--------|-----------|
| [Nome da tabela] | [Finalidade] |
| [Nome da tabela] | [Finalidade] |
| [Nome da tabela] | [Finalidade] |

### 8.3 Relações entre tabelas

[Explicar as principais relações entre as tabelas.]

### 8.4 Script SQL

O script de criação da base de dados encontra-se em:

`sql/database.sql`

---

## 9. Aspetos técnicos

Esta secção descreve o funcionamento previsto segundo os requisitos do projeto. Como a aplicação ainda não tem código, os fluxos abaixo são uma especificação para orientar a implementação, não uma afirmação de que estas funcionalidades já estão disponíveis.

### 9.1 Registo, confirmação e login

1. A pessoa preenche o formulário de registo com nome, email e palavra-passe.
2. O servidor valida os dados e guarda a palavra-passe usando `password_hash()`. A conta fica por confirmar.
3. É enviado um email com um link de confirmação. O token do link é de uso único e tem validade limitada.
4. Ao abrir um link válido, o servidor confirma a conta e invalida o token.
5. No login, o servidor procura a conta e valida a palavra-passe com `password_verify()`. Só uma conta confirmada pode iniciar sessão.
6. Depois do login, o servidor chama `session_regenerate_id(true)` e encaminha a pessoa para o painel.
7. O logout destrói a sessão.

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

Todas as consultas à base de dados devem usar PDO e *prepared statements*. Formulários que alteram dados devem validar um token CSRF. Os dados apresentados em HTML devem ser escapados com `htmlspecialchars()`. As tentativas de login e de pedidos de código devem ser limitadas por email e por IP e registadas numa tabela. As palavras-passe são guardadas com hash. As credenciais de base de dados e SMTP ficam num ficheiro de configuração fora do repositório; o repositório inclui apenas `config.example.php`, sem segredos reais.

### 9.7 Envio de email

O envio será feito por SMTP, preferencialmente com PHPMailer, através da conta de email do grupo na Hostinger. O código de envio ficará isolado numa função própria, por exemplo `enviarMail()`, chamada pelas funcionalidades de registo, recuperação, convites e notificações. Se for escolhida outra biblioteca ou a função `mail()`, essa escolha será indicada aqui. Não serão enviados SMS.

### 9.8 Publicação automática

Depois de um `git push` para `main`, o GitHub Actions executa o workflow de deploy e publica os ficheiros no subdomínio da Hostinger por FTP. As credenciais FTP são guardadas nos GitHub Actions Secrets, não no código. Os scripts SQL não são executados automaticamente pelo deploy e devem ser importados na base de dados quando necessário.

---

## 10. Fluxo de pedidos e respostas HTTP

O diagrama e os endereços abaixo são uma proposta de organização. Os nomes dos ficheiros/URLs podem mudar durante a implementação. Em geral, `GET` mostra páginas e formulários; `POST` envia uma operação que altera dados. Após um `POST` bem-sucedido, o servidor redireciona para uma página `GET` (padrão *Post/Redirect/Get*), evitando repetir a operação ao atualizar o browser.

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
| `POST /auth/login.php` | Email, palavra-passe e token CSRF | Verifica conta confirmada e palavra-passe. Se válido, regenera o ID da sessão e redireciona (`303`) para o painel; caso contrário, mostra uma mensagem de erro genérica. |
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

