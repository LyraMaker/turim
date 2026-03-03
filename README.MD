# 🚀 Entrevista Técnica: Turim

Um projeto desenvolvido em **PHP Puro**, focado em teste de leitura e criação de estruturas JSON dinâmicas.

## 🛠️ Tech Stack

* **Linguagem:** PHP e JS (Vanilla)
* **CSS Framework:** [Bulma.io](https://bulma.io/)
* **Gerenciador de Dependências:** Composer
* **Arquitetura:** MVC Simples

---

## 📋 Pré-requisitos

Antes de começar, você precisará ter instalado em sua máquina:

* **PHP 8.0+**
* **Composer**
* **Um servidor de banco de dados** (MySQL/MariaDB)

---

## ⚙️ Configuração do Ambiente

1.  **Clone o repositório:**
    ```bash
    git clone [https://github.com/LyraMaker/turim.git](https://github.com/LyraMaker/turim.git)
    cd turim
    ```

2.  **Instale as dependências:**
    ```bash
    composer install
    ```

3.  **Configuração das Variáveis de Ambiente:**
    Copie o arquivo de exemplo e preencha com suas credenciais locais:
    ```bash
    cp .env.example .env
    ```

4.  **Edite o arquivo `.env`:**
    ```ini
    DB_DRIVER=mysql
    DB_HOST=localhost
    DB_PORT=3306
    DB_DATABASE=nome_do_banco
    DB_USER=root
    DB_PASS=sua_senha
    ```

---

## 🚀 Executando o Projeto

Para iniciar o servidor embutido do PHP apontando para a pasta pública, execute:

```bash
php -S localhost:8000 -t public