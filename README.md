# Edu Nível — plataforma de cursos online

> **Sobe de nível, aprende e certifica-te.**

Projeto web desenvolvido em **Laravel** para uma plataforma de formação em vídeo, com foco no mercado angolano (Cabinda / Angola). O sistema permite que alunos comprem cursos usando uma carteira digital, acompanhem o progresso das aulas e obtenham certificados com código verificável. Formadores gerem os seus próprios cursos e a administração gere candidaturas, categorias, utilizadores, relatórios e PDFs.

Esta versão do código está preservada na branch **`seguranca`**. O desenvolvimento continua na branch **`main`**.

---

## Funcionalidades

### Área pública
- Página inicial com apresentação da marca e cursos em destaque.
- Catálogo de cursos com filtro por categoria e página de detalhe.
- Verificação pública de certificados através do código (`/verificar/{codigo}`).
- Registo e login (e-mail ou telefone), com verificação de conta.

### Área do aluno
- Carteira digital (`Edu Nível Pay`) com carregamentos via **Multicaixa Express**.
- Compra de cursos com saldo da carteira e registo de movimentos.
- Sala de aula com lista de aulas (vídeos do YouTube), progressão sequencial e marcação de progresso.
- Emissão de certificado ao concluir pelo menos 80% das aulas, com download em PDF.
- Gestão de perfil e candidatura para se tornar formador.

### Área do formador
- Dashboard com resumo dos seus cursos e alunos.
- Criação, edição e eliminação de cursos (título, descrição, preço, capa, categoria).
- Gestão das aulas de cada curso.
- Acesso restrito: apenas os cursos pertencentes ao formador autenticado.

### Área de administração
- Dashboard com indicadores e gráficos de vendas/carregamentos.
- Aprovação ou rejeição de candidaturas de formadores (com emissão de código `FORM-XXXX`).
- Gestão de categorias, cursos, aulas e formadores.
- Gestão de alunos, incluindo ativar/suspender contas.
- Exportação de relatórios em **PDF** e **CSV**.
- Configuração do layout dos certificados (cores, textos, moldura, logótipo, código de verificação e assinaturas) em `/admin/configuracao/certificado`.

---

## Ferramentas e tecnologias usadas

### Back-end
| Ferramenta | Uso no projeto |
| --- | --- |
| **PHP 8.2+** | Linguagem principal da aplicação |
| **Laravel 12** | Framework MVC: rotas, controladores, modelos Eloquent, Blade, middleware, migrações, seeders, autenticação e Artisan |
| **Composer** | Gestão das dependências PHP |
| **Laravel Breeze** | Autenticação (login, registo, recuperação de palavra-passe e perfil) |
| **Eloquent ORM** | Modelos e relacionamentos: `User`, `Course`, `Lesson`, `Enrollment`, `LessonProgress`, `Transaction`, `Certificate`, `Category`, `InstructorApplication` |
| **SQLite** | Base de dados local (`database/database.sqlite`); pode-se trocar para MySQL/MariaDB no `.env` |
| **mPDF** | Geração dos certificados e relatórios em PDF (A4, retrato/paisagem) |
| **Laravel Pint** | Formatação automática do código PHP |
| **PHPUnit + Mockery** | Testes automatizados |
| **Laravel Pail** | Visualização dos logs em tempo real |
| **Laravel Tinker** | REPL para testar código no contexto da aplicação |
| **Laravel Sail** | Suporte opcional para executar o projeto em Docker |

### Front-end
| Ferramenta | Uso no projeto |
| --- | --- |
| **Node.js + npm** | Gestão das dependências JavaScript |
| **Vite 6** | Compilação dos assets (CSS/JS) |
| **Tailwind CSS 4** (`@tailwindcss/vite`, `@tailwindcss/forms`) | Estilos e formulários, com as cores da marca definidas em `config/brand.php` |
| **Alpine.js 3** | Interatividade leve nas views Blade |
| **Axios** | Requisições HTTP no lado do cliente |
| **PostCSS + Autoprefixer** | Processamento do CSS |
| **Blade** | Motor de templates do Laravel para as páginas e componentes de layout |

### Ambiente e ferramentas de apoio
- **XAMPP / Apache** — servidor local de desenvolvimento.
- **Git + GitHub** — controlo de versão; branch `seguranca` guarda esta versão do código.
- **VS Code** — editor de código.
- **Fonte Caviar Dreams** e logótipos — identidade visual em `public/assets/` e `public/assets/fonte/`.

---

## Estrutura principal do projeto

```
app/
├── Http/
│   ├── Controllers/        # Admin, Instructor, Student, Auth e controladores públicos
│   ├── Middleware/         # admin, formador, active (controlo de acesso)
│   └── Requests/           # Validações de formulários
├── Models/                 # Modelos Eloquent
├── Services/PdfService.php # Geração de certificados e relatórios PDF
├── Support/helpers.php     # Funções auxiliares globais
└── View/Components/        # Layouts reutilizáveis (AppLayout, GuestLayout)
config/brand.php            # Nome, cores, moeda, contactos e textos da marca
database/
├── migrations/             # Estrutura das tabelas (nomes em português)
└── seeders/DatabaseSeeder.php # Dados de demonstração
resources/views/            # Views Blade (admin, instructor, student, courses, pdf, auth)
routes/web.php              # Rotas públicas e áreas autenticadas
public/assets/              # Imagens, logótipos e fontes
```

---

## Como executar o projeto

```bash
# 1. Instalar dependências PHP e JavaScript
composer install
npm install

# 2. Configurar o ambiente
cp .env.example .env
php artisan key:generate

# 3. Preparar a base de dados (SQLite já incluído em database/)
php artisan migrate --seed

# 4. Compilar os assets e iniciar o servidor (em terminais separados)
npm run dev
php artisan serve
```

Alternativamente, `composer dev` inicia em simultâneo o servidor, a fila, os logs (Pail) e o Vite.

### Contas de demonstração (criadas pelo seeder)

| Perfil | Telefone | Palavra-passe |
| --- | --- | --- |
| Administrador | `900000000` | `password` |
| Aluna | `923000111` | `password` |
| Aluno | `924000222` | `password` |

> Estas credenciais são apenas para desenvolvimento. Altera-as antes de colocar a aplicação em produção, assim como o `APP_DEBUG`, a `APP_KEY` e os dados de pagamento.

---

## Certificados

O layout dos certificados é configurado no painel de administração, em **`/admin/configuracao/certificado`** (menu lateral *Layout do certificado*). Aí podes alterar:

- orientação do PDF (horizontal ou vertical), moldura, cor principal e cor de destaque;
- título, subtítulo, introdução, texto principal, identificação digital e rodapé;
- tamanho do título e do nome do aluno;
- logótipo, descrição da formação, carga horária, código de verificação e assinatura do participante (mostrar ou ocultar).

O certificado inclui: logótipo da instituição, nome do participante, descrição da formação, carga horária (quando existe), data de emissão, código único de validação e o nome digital do aluno com espaço para assinar. A direção e o formador aparecem apenas como identificação digital ("Emitido digitalmente por..."), sem linha de assinatura.

Os textos aceitam variáveis que são preenchidas com os dados de cada aluno: `{aluno}`, `{curso}`, `{descricao}`, `{horas}`, `{formador}`, `{codigo}`, `{data}` e `{cidade}`.

As definições ficam guardadas na tabela `configuracoes_certificado` (uma única linha). Os valores iniciais estão em `config/certificate.php` e só são usados na primeira criação. Depois de alterar o layout, basta executar `php artisan migrate` se a tabela ainda não existir.

### Download pelo aluno

Na página do certificado (`/certificado/{curso}`), o aluno tem dois botões:

- **Descarregar PDF** → `/certificado/{curso}/descarregar`: o navegador guarda o ficheiro (`Content-Disposition: attachment`);
- **Abrir PDF** → `/certificado/{curso}/pdf`: abre o PDF no navegador (`inline`).

Ambos os PDFs são gerados com o layout atual e só ficam disponíveis depois de concluído pelo menos 80% das aulas do curso.

---

## Notas

- As tabelas de negócio usam nomes em português: `cursos`, `aulas`, `matriculas`, `progresso_aulas`, `movimentos`, `certificados`, `candidaturas_formador`, `categorias`.
- A identidade visual (nome, slogan, cores, moeda `Kz`, contactos, províncias) está centralizada em `config/brand.php`.
- Certificados e relatórios são gerados em PDF pelo `App\Services\PdfService`, usando views Blade em `resources/views/pdf/`.
