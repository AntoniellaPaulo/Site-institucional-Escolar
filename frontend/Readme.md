# Sistema Web Escolar (Pré-Escolar à 9.ª Classe)

Projeto desenvolvido no âmbito do estágio curricular com o objetivo de criar uma plataforma web institucional e funcional para uma instituição de ensino que abrange desde a **Educação Pré-Escolar até à 9.ª Classe**.

---

## 🎯 Objetivos do Projeto

- Disponibilizar um canal digital acessível e responsivo para encarregados de educação, candidatos e comunidade escolar.
- Facilitar o processo de candidatura e matrícula online.
- Centralizar comunicados, informações de propinas, regras do uniforme escolar e o histórico de mérito académico.

---

## ✨ Funcionalidades Principais

1. **Histórico do Melhor Aluno (Página Inicial):** Apresentação do percurso e histórico dos alunos que mais se destacaram ao longo dos anos letivos.
2. **Matrículas Online:** Formulário completo para preenchimento de dados pessoais e escolares do candidato (da Pré-Escolar à 9.ª Classe) pelo encarregado de educação ou aluno.
3. **Publicação de Comunicados:** Área dedicada à divulgação de avisos, circulares e informações importantes da escola.
4. **Consulta de Propinas:** Tabela de valores das propinas por nível de ensino e informações sobre prazos e modalidades de pagamento.
5. **Informações sobre o Uniforme:** Apresentação do modelo, peças obrigatórias e orientações referentes ao uniforme escolar.
6. **Design Responsivo:** Interface adaptável a computadores, tablets e telemóveis.

---

## 🛠️ Tecnologias Utilizadas

- **Frontend:** HTML5, CSS3 (Design Responsivo) e JavaScript (Fetch API)
- **Backend:** Node.js com Express
- **Base de Dados:** SQLite (relacional)
- **Controlo de Versões:** Git & GitHub

---

## 🗂️ Estrutura do Projeto

```text
site-escolar/
├── backend/
│   ├── server.js          # Servidor Express e rotas da API
│   ├── database.js        # Configuração da base de dados e tabelas
│   └── escola.db          # Ficheiro da base de dados SQLite
├── frontend/
│   ├── index.html         # Página inicial (Apresentação, Comunicados, Melhor Aluno)
│   ├── matriculas.html    # Formulário de matrícula online
│   ├── informacoes.html   # Consulta de propinas e uniforme escolar
│   ├── admin.html         # Gestão de comunicados e consulta de matrículas
│   ├── css/
│   │   └── style.css      # Estilos e regras de responsividade
│   ├── js/
│   │   └── main.js        # Lógica de consumo da API e interatividade
│   └── img/               # Imagens do projeto (escola, uniforme, alunos)
├── package.json
└── README.md
```

---

## 🗄️ Arquitetura da Base de Dados (Mínimo: 2 Tabelas)

1. **`matriculas`**
   - Armazena os pedidos de matrícula e candidatura (`id`, `nome_candidato`, `data_nascimento`, `classe_pretendida`, `escola_anterior`, `nome_encarregado`, `telefone`, `email`, `estado`, `criado_em`).
2. **`publicacoes_escola`**
   - Armazena comunicados, informações de propinas, detalhes do uniforme e registos do histórico do melhor aluno (`id`, `categoria`, `titulo`, `subtitulo`, `conteudo`, `destaque`, `publicado_em`).

---

## 🔌 Rotas da API (Mínimo: 4 Rotas)

| Método | Rota | Descrição |
| :--- | :--- | :--- |
| `GET` | `/api/publicacoes` | Lista comunicados, propinas, uniforme e histórico do melhor aluno (suporta filtro `?categoria=`). |
| `POST` | `/api/publicacoes` | Regista um novo comunicado ou publicação institucional na base de dados. |
| `GET` | `/api/matriculas` | Lista todas as matrículas submetidas através do site. |
| `POST` | `/api/matriculas` | Recebe e valida os dados do formulário de matrícula online. |

---

## 🚀 Como Executar o Projeto Localmente

1. **Clonar o repositório:**
   ```bash
   git clone <URL_DO_REPOSITORIO_GITHUB>
   cd site-escolar
   ```

2. **Instalar as dependências:**
   ```bash
   npm install
   ```

3. **Iniciar o servidor:**
   ```bash
   npm start
   ```

4. **Aceder no navegador:**
   - Abrir `http://localhost:3000`

---

## 👥 Equipa e Fluxo de Trabalho (GitHub)

- **Líder (Guardião do Projeto):** Criação e gestão do repositório, acompanhamento de commits/pull requests e validação das entregas.
- **Frontend:** Desenvolvimento das páginas responsivas, identidade visual e integração com as APIs.
- **Backend:** Modelação da base de dados, implementação das rotas da API e ligação ao frontend.

> **Nota de colaboração:** Todas as alterações devem ser comunicadas e encaminhadas através do repositório central no GitHub para acompanhamento do líder e do professor orientador.