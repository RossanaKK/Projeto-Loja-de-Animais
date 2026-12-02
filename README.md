# 🐾 Loja de Animais — Projeto Final (Laravel)

Aplicação web desenvolvida no âmbito da unidade curricular de **Aplicações Centradas em Redes** do **CTeSP em Tecnologias e Programação de Sistemas de Informação (TPSI)** da **Universidade da Madeira (UMa)**.

## 🚀 Sobre o Projeto
A **Loja de Animais** é uma plataforma de comércio eletrónico e gestão de animais de estimação que implementa o padrão **MVC (Model-View-Controller)** utilizando a framework **Laravel** e uma base de dados relacional **MySQL**. A aplicação conta com áreas distintas para visitantes, clientes autenticados e administradores, oferecendo catálogo com pesquisa, filtros por categoria, ordenação, paginação, encomendas e gestão de animais de estimação.

---

## 🛠️ Tecnologias e Ferramentas Utilizadas

- **Backend:** PHP (8.3 em ambiente de produção), Framework Laravel
- **Base de Dados:** MySQL (alojada na **Aiven.io**)
- **Armazenamento de Imagens:** **Cloudinary** (API para upload e gestão de imagens)
- **Autenticação:** Laravel Breeze (Registo, Login, Gestão de Sessões e Logout)
- **Frontend:** Blade Templates, JavaScript, Vite e CSS3 personalizado com design responsivo (*mobile* e *desktop*) e superfícies translúcidas (*backdrop-filter*)
- **Deploy e Controlo de Versões:** Git, GitHub e **Render** (via **Docker**)

---

## ✨ Funcionalidades Principais

### 🌐 Área Pública (Guest)
- **Catálogo e Detalhes:** Listagem de produtos com visualização de detalhes, ordenação dinâmica e paginação
- **Pesquisa e Filtros:** Pesquisa de produtos, filtragem por categoria e acesso direto à listagem filtrada a partir da contagem de produtos de cada categoria
- **Página de Contactos e Layout Comum:** Informações de contacto e layout partilhado com barra de navegação adaptada ao estado de sessão e rodapé global

### 👤 Área Reservada (Clientes Autenticados)
- **Autenticação:** Registo e início de sessão através do Laravel Breeze
- **Painel e Compras:** Acesso às funcionalidades de cliente para efetuar compras e consultar o histórico de encomendas
- **Gestão de Animais de Estimação:** Secção dedicada para registar e gerir os animais associados ao utilizador

### 🛠️ Painel de Administração (Admin)
- **Gestão CRUD Completa:** Criação, consulta, edição e eliminação de **Produtos** e **Categorias**
- **Consulta de Encomendas:** Visualização das encomendas registadas, sem realização de compras pessoais como cliente
- **Validação de Dados:** Validação de campos obrigatórios, comprimentos mínimos e tipo/tamanho de ficheiros de imagem com mensagens de erro personalizadas
- **Controlo de Permissões:** Separação clara entre *Guest*, *Auth* e *Admin*

---

## 🔑 Credenciais de Teste
Para facilitar a avaliação e teste das diferentes permissões da aplicação, podes utilizar as seguintes contas configuradas:

| Perfil / Papel | Email | Password | Permissões e Acessos |
| :--- | :--- | :--- | :--- |
| **Administrador** | `admin@loja.pt` | `password123` | Acesso ao painel de administração, CRUD de produtos e categorias e consulta de encomendas dos clientes |
| **Cliente** | `cliente@loja.pt` | `password123` | Compra de produtos, consulta das suas encomendas e gestão de animais de estimação |

---

## 📂 Estrutura de Relações (Base de Dados)
O projeto implementa relações do tipo **1 para Muitos (1:N)** entre as entidades da base de dados (incluindo `users`, `categories`, `products`, `orders` e `pets`):
1. **`categories` (1) ➔ `products` (N):** Uma categoria pode agrupar vários produtos (`hasMany` / `belongsTo`) através da chave estrangeira `category_id` (`categoria_id`)
2. **`users` (1) ➔ `orders` (N):** Um utilizador pode efetuar várias encomendas (`user_id`)
3. **`users` (1) ➔ `pets` (N):** Um utilizador pode ter vários animais registados (`user_id`)
4. **`products` (1) ➔ `orders` (N):** Um produto pode constar em várias encomendas (`product_id` / `products_id` / `produto_id`)

---

## ⚙️ Instalação e Execução Local

Se pretenderes executar o projeto localmente (por exemplo, com **Laragon**):

1. **Clonar o repositório:**
   ```bash
   git clone [https://github.com/RossanaKK/Projeto-Loja-de-Animais.git](https://github.com/RossanaKK/Projeto-Loja-de-Animais.git)
   cd Projeto-Loja-de-Animais
