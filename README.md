# Sistema CRUD de Usuários - Saint-Gobain

Sistema completo de gerenciamento de usuários desenvolvido em PHP com integração ao banco de dados MySQL, utilizando as cores corporativas da Saint-Gobain.

## 🚀 Funcionalidades

- ✅ **Create (Criar)**: Cadastro de novos usuários
- ✅ **Read (Ler)**: Listagem e busca de usuários
- ✅ **Update (Atualizar)**: Edição de dados dos usuários
- ✅ **Delete (Excluir)**: Remoção de usuários
- 🔍 Busca por nome, email, telefone ou cargo
- 📱 Design responsivo
- 🎨 Interface com cores da Saint-Gobain

## 📋 Requisitos

- PHP 7.4 ou superior
- MySQL 5.7 ou superior (ou MariaDB)
- Servidor web (Apache/Nginx) ou XAMPP/WAMP

## 🛠️ Instalação

### 1. Configurar o Banco de Dados

1. Abra o arquivo `config.php` e ajuste as credenciais do banco de dados:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sistema_usuarios');
```

2. Execute o script SQL no seu banco de dados:
   - Abra o phpMyAdmin ou seu cliente MySQL
   - Execute o conteúdo do arquivo `database.sql`

### 2. Configurar o Servidor

**Opção 1: XAMPP/WAMP**
- Coloque os arquivos na pasta `htdocs` (XAMPP) ou `www` (WAMP)
- Acesse: `http://localhost/Estudo_PHP/`

**Opção 2: Servidor PHP Built-in**
```bash
php -S localhost:8000
```
- Acesse: `http://localhost:8000/`

## 📁 Estrutura de Arquivos

```
Estudo_PHP/
├── config.php          # Configuração do banco de dados
├── database.sql        # Script SQL para criar a tabela
├── index.php          # Página principal (listagem)
├── create.php         # Página de cadastro
├── edit.php           # Página de edição
├── style.css          # Estilos com cores Saint-Gobain
└── README.md          # Este arquivo
```

## 🎨 Cores Saint-Gobain

O sistema utiliza as seguintes cores corporativas:
- **Azul Principal**: #003366
- **Azul Claro**: #004d99
- **Laranja**: #FF6600 (cor de destaque)
- **Branco**: #FFFFFF
- **Cinza**: #F5F5F5

## 📝 Estrutura da Tabela

A tabela `usuarios` possui os seguintes campos:
- `id` - Chave primária (auto-incremento)
- `nome` - Nome completo (obrigatório)
- `email` - Email (obrigatório, único)
- `telefone` - Telefone (opcional)
- `cargo` - Cargo (opcional)
- `data_cadastro` - Data de cadastro (automático)
- `data_atualizacao` - Data de atualização (automático)

## 🔒 Segurança

- Uso de PDO com prepared statements (proteção contra SQL Injection)
- Sanitização de dados de entrada
- Validação de email
- Verificação de email duplicado
- Confirmação antes de excluir

## 📱 Responsividade

O sistema é totalmente responsivo e funciona em:
- 💻 Desktops
- 📱 Tablets
- 📱 Smartphones

## 🐛 Solução de Problemas

### Erro de conexão com o banco
- Verifique as credenciais em `config.php`
- Certifique-se de que o MySQL está rodando
- Verifique se o banco de dados foi criado

### Página em branco
- Verifique os logs de erro do PHP
- Certifique-se de que todas as extensões PHP necessárias estão instaladas
- Verifique as permissões dos arquivos

## 📄 Licença

Este projeto foi desenvolvido para fins educacionais.

## 👨‍💻 Desenvolvido com

- PHP 8.x
- MySQL
- HTML5
- CSS3
- JavaScript (Vanilla)

---

**Saint-Gobain** - Construindo o futuro com inovação e qualidade.


