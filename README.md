# edunivel — plataforma de cursos (Laravel)

Versão server-side do template em `../site/` (que se mantém intacto como referência de design).
Aqui a autenticação é feita por **telefone + palavra-passe**, os dados ficam em MySQL e o painel
de administração, os relatórios e os certificados são gerados no servidor.

## Requisitos

- PHP 8.2+ com as extensões habituais do Laravel (e `gd`/`mbstring` para o mPDF)
- Composer
- MySQL (XAMPP) — base de dados `edunivel`

## Instalação

```bash
composer install
copy .env.example .env      # se ainda não existir .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

O `.env` de desenvolvimento aponta para:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=edunivel
DB_USERNAME=root
DB_PASSWORD=
```

## Contas de demonstração

| Perfil | Telefone | Palavra-passe |
| --- | --- | --- |
| Administrador | `900000000` | `password` |
| Aluna (Maria) | `923000111` | `password` |
| Aluno (João) | `924000222` | `password` |

O seeder imprime também o código do certificado de exemplo (muda a cada `migrate:fresh --seed`).

## O que está implementado

- **Site público**: início, catálogo com pesquisa/filtros, página de curso e verificação de certificados.
- **Aluno**: registo/login por telefone, perfil, carteira com carregamento simulado,
  compra de cursos com saldo, sala de aula com progresso, emissão de certificado e download em PDF.
- **Administração**: dashboard com indicadores, listas filtráveis de alunos/movimentos/matrículas/certificados,
  exportação CSV, relatórios PDF, suspensão/reativação de alunos e CRUD de cursos e aulas.
- **Certificados**: gerados a pedido com mPDF e QR code que aponta para `/verificar/{codigo}`.
  A verificação pública consulta sempre a base de dados.

## Base de dados

As tabelas de negócio usam nomes em português. A tabela `users` mantém o nome padrão do Laravel (autenticação).

| Tabela | Conteúdo |
| --- | --- |
| `users` | Contas de alunos e administradores |
| `cursos` | Catálogo de cursos |
| `aulas` | Aulas de cada curso |
| `matriculas` | Matrículas/compra de cursos |
| `progresso_aulas` | Aulas concluídas por aluno |
| `movimentos` | Entradas e saídas da carteira |
| `certificados` | Certificados emitidos |

## Estrutura útil

- `config/brand.php` — marca, cores, textos, moeda, províncias.
- `app/Helpers/helpers.php` — `brand()`, `kz()` e `pt_date()`.
- `app/Services/PdfService.php` — configuração do mPDF, certificados e relatórios.
- `routes/web.php` — rotas públicas, do aluno e do painel.
- `public/css/style.css` — tema original; `public/css/app.css` e `public/css/admin.css` — complementos.
- `database/seeders/DatabaseSeeder.php` — dados de demonstração.

## Testes

```bash
php artisan test
```

Os testes usam SQLite em memória (`phpunit.xml`), pelo que não alteram a base de dados de desenvolvimento.

## Antes de publicar

- Atualizar `APP_URL` no `.env` para o domínio real — é esse valor que aparece nos QR codes dos certificados.
- Definir `APP_ENV=production` e `APP_DEBUG=false`.
- Trocar as palavras-passe das contas de demonstração ou removê-las.
- Configurar um serviço real de pagamentos no lugar da simulação da carteira.
