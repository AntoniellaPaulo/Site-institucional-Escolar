# Escola Nova Esperança — Sistema de Gestão Escolar (CMS)

Plataforma web e painel administrativo desenvolvidos para a **Escola Nova Esperança** (Educação Pré-Escolar à 9.ª Classe), substituindo o site estático anterior por um fluxo dinâmico de matrículas, confirmações, comunicados, corpo docente, quadro de honra e controlo de acessos.

## Estado Atual do Projeto

- **Ambiente local (XAMPP / Apache + PHP 8 + MySQL):** Funcional para testes, demonstração e defesa académica.
- **Deploy público (produção):** **Pendente** — requer endurecimento de segurança, variáveis de ambiente (`.env`), HTTPS, limpeza de dados de teste e revisão de caminhos/estrutura.

## Funcionalidades Implementadas

### Área Pública

- **Página inicial (`frontend/index.php`):** Apresentação institucional, carrossel Swiper, níveis de ensino, comunicados recentes e **Quadro de Honra / Melhores Alunos** (exibido apenas quando divulgado pela gestão).
- **Matrículas e Confirmações (`frontend/matriculas.html`):**
  - **Nova Matrícula:** Solicita dados completos, classe pretendida e anexo opcional de documento.
  - **Confirmação:** Modo simplificado que oculta campos dispensáveis e consulta a última classe registada do aluno via `backend/buscar_historico_aluno.php`.
- **Comunicados e Estado dos Pedidos (`frontend/comunicados.php`):** Pesquisa/filtro de comunicados e consulta pública das listas de pedidos por estado (**Aceites**, **Rejeitados** e **Pendentes**).
- **Informações (`frontend/informacoes.html`):** Tabela de propinas, prazos e especificações do uniforme.

### Painel Administrativo (`frontend/gestao.php`)

- **Autenticação e perfis (`utilizadores`):** `admin` (Administrador) e `secretaria` (Semi-Gestor), com `password_hash()` / `password_verify()` e `session_regenerate_id(true)`.
- **Decisões com auditoria e trava hierárquica:**
  - Registo de `decidido_por`, `decidido_cargo` e `decidido_em` na tabela `matriculas`.
  - Após decisão final (`Aprovada` ou `Rejeitada`), os botões de decisão ficam desabilitados para semi-gestores; apenas o `admin` pode reabrir (`Pendente`) ou alterar decisões finais.
- **Gestão de anexos (`backend/ver_documento.php`):** Entrega de documentos condicionado a sessão autenticada e validação de nome/extensão.
- **CRUD operacional:** Professores (`professores`), Melhores Alunos (`melhores_alunos`) e Comunicados (`comunicados`).
- **Gestão de equipa (apenas `admin`):** Criação e remoção de contas de semi-gestor (`secretaria`).

## Estrutura do Projeto

```text
Site-institucional-Escolar/
├── backend/
│   ├── buscar_historico_aluno.php
│   ├── inserir_aluno.php
│   └── ver_documento.php
├── config/
│   └── conexao.php
├── frontend/
│   ├── css/
│   │   ├── style.css
│   │   └── swiper-bundle.min.css
│   ├── js/
│   │   ├── comunicados.php
│   │   ├── gestao.php
│   │   └── main.js
│   ├── comunicados.php
│   ├── gestao.php
│   ├── index.php
│   ├── informacoes.html
│   └── matriculas.html
├── uploads/                 # Criada/usada pelo backend (requer permissão de escrita do Apache)
└── README.md
```

## Base de Dados (MySQL)

Base utilizada localmente: `escola_nova_esperanca`.

- `utilizadores`: contas (`admin`, `secretaria`), estado `ativo`.
- `matriculas`: `tipo_pedido` (`Matrícula`, `Confirmação`), `estado` (`Pendente`, `Aprovada`, `Rejeitada`), `classe_anterior`, `documento`, `decidido_por`, `decidido_cargo`, `decidido_em`.
- `professores`: corpo docente, disciplinas, classes e contactos.
- `melhores_alunos`: destaques divulgados manualmente pela gestão.
- `comunicados`: avisos públicos por categoria.

> Nota de migração: caso a coluna `data_nascimento` ainda seja `NOT NULL` em instalações antigas, execute `ALTER TABLE matriculas MODIFY data_nascimento DATE NULL;` para suportar confirmações sem data de nascimento.

## Instalação Local (XAMPP no Linux)

1. Coloque o repositório em `htdocs/` (ex.: `/opt/lampp/htdocs/Site-institucional-Escolar`).
2. Inicie Apache e MySQL no XAMPP e crie/atualize a base `escola_nova_esperanca` no phpMyAdmin.
3. Configure a ligação PDO em `config/conexao.php`.
4. Garanta permissões de escrita na pasta `uploads/` para o utilizador do Apache:
   ```bash
   mkdir -p uploads
   sudo chown -R daemon:daemon uploads
   sudo chmod 775 uploads
   ```
5. Aceda a `http://localhost/Site-institucional-Escolar/frontend/index.php` e ao painel em `.../frontend/gestao.php`.

## Pendências Antes do Deploy em Produção

- **Segurança de ficheiros:** Mover `uploads/` para fora do _DocumentRoot_ (ou reforçar regras do servidor web), validar tipo MIME real e limitar tamanho de envio.
- **Configuração e erros:** Substituir credenciais locais por `.env`/variáveis de ambiente, usar utilizador MySQL dedicado e desativar `display_errors` em produção.
- **Proteções web:** Adicionar tokens CSRF, mover remoções via `GET` para `POST`, forçar HTTPS, endurecer cookies de sessão (`HttpOnly`, `Secure`, `SameSite`) e aplicar `noindex, nofollow` no painel.
- **Limpeza e histórico:** Remover dados de teste, rever contactos fictícios, validar ficheiros/caminhos pendentes no disco e limpar credenciais/commits antigos do histórico Git antes de publicar.
