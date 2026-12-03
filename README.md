# Raiz Viva — site de demonstração para ONGs

> ⚠️ **Demonstração.** A "Raiz Viva — Associação para o Desenvolvimento Comunitário" é uma **organização fictícia**. Os textos, as imagens (ilustrações) e os documentos servem apenas de exemplo. Os números de impacto aparecem como marcadores (`[0 000]`) para serem preenchidos no painel.

Site completo para associações e ONGs, feito pela **[GebaTech](https://baldetech-gb.infinityfreeapp.com)** (Bissau, Guiné-Bissau) para mostrar a potenciais clientes o que podemos construir.

🌐 **Ver online:** https://raizviva-demo.wuaze.com

---

## O que o site inclui

**Site público** em três línguas: português (padrão), francês e inglês.

| Página | Conteúdo |
|---|---|
| Início | Apresentação, números de impacto, carrossel de projetos, últimas notícias, parceiros |
| Sobre nós | Missão, visão, valores, história e equipa (editável no painel) |
| Projetos | Lista com filtros por **área** e **estado**, página de detalhe de cada projeto |
| Notícias | Artigos com paginação |
| Galeria | Álbuns de fotografias com visualizador (lightbox) |
| Documentos | Relatórios em PDF organizados por categoria, com pesquisa |
| Contacto | Formulário com proteção anti-spam; as mensagens chegam ao painel |

Áreas de intervenção de exemplo: Educação, Saúde, Agricultura, Água e saneamento.
Regiões de exemplo: Bafatá, Cacheu, Oio, Gabú, Bolama.

**Painel de administração** (`/admin`), onde a organização gere sozinha todo o conteúdo, em cada língua: projetos, notícias, álbuns, documentos e categorias, áreas, regiões, números de impacto, página "Sobre nós" e mensagens de contacto.

## Tecnologia

- [Laravel 13](https://laravel.com) (PHP 8.3+)
- [Filament 5](https://filamentphp.com): painel de administração
- Bootstrap 5 + Vite
- MySQL / MariaDB

## Instalação local

Requisitos: PHP 8.3 ou mais recente (com as extensões `intl`, `zip`, `gd`, `pdo_mysql`), Composer, Node.js e MySQL (por exemplo com XAMPP).

```bash
git clone https://github.com/nanquna245/raiz-viva.git
cd raiz-viva

composer install
npm install
npm run build

cp .env.example .env        # no Windows: copy .env.example .env
php artisan key:generate
```

No ficheiro `.env`, configure a base de dados:

```env
APP_LOCALE=pt
APP_FALLBACK_LOCALE=en

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=raiz_viva
DB_USERNAME=root
DB_PASSWORD=
```

Crie a base de dados `raiz_viva` e depois:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan make:filament-user   # cria a sua conta de administrador
php artisan serve
```

Abra http://127.0.0.1:8000 (site) e http://127.0.0.1:8000/admin (painel).

### Conteúdo de exemplo (opcional)

O `--seed` cria as áreas, regiões, categorias de documentos, números de impacto e a página "Sobre nós". Para juntar notícias, álbuns e documentos de demonstração:

```bash
php artisan db:seed --class=DemoNewsSeeder
php artisan db:seed --class=DemoAlbumSeeder
php artisan db:seed --class=DemoDocumentSeeder
```

## Segurança

- Cabeçalhos de segurança HTTP no site e no painel.
- Conteúdo rico filtrado contra HTML perigoso; uploads de imagem limitados a JPEG, PNG e WebP.
- Formulário de contacto com honeypot e limite de envios.
- Conta de demonstração opcional (definida em `config/site.php`): pode ver e editar, mas não pode apagar nem ler as mensagens de contacto.

Nunca envie o ficheiro `.env` para o repositório: contém a chave da aplicação e as palavras-passe.

## Quer um site assim para a sua organização?

A **GebaTech** adapta este site às cores, conteúdos e línguas da sua associação ou ONG.

📱 WhatsApp: [+245 956 777 116](https://wa.me/245956777116)

---

© GebaTech — Bissau, Guiné-Bissau. Todas as organizações, pessoas e dados apresentados nesta demonstração são fictícios.
