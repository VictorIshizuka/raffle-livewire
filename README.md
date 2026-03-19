# 🎟️ Raffle Livewire - Sistema de Sorteios Reativo

O **Raffle Livewire** é uma aplicação de sorteios em tempo real desenvolvida para explorar o poder da reatividade no lado do servidor. O projeto abandona o fluxo tradicional de requisições HTTP síncronas para oferecer uma experiência de usuário fluida, utilizando componentes dinâmicos e validações instantâneas.

---

## 🏛️ Arquitetura e Novas Abordagens

Este projeto marca a evolução da arquitetura MVC tradicional para um modelo de  **Componentes Reativos** .

* **Livewire Subcomponents:** Organização da interface em pequenos componentes reutilizáveis, facilitando a manutenção e o estado da aplicação.
* **Alpine.js Integration:** Utilizado para manipular estados de interface que não exigem uma viagem ao servidor (como abrir/fechar modais e dropdowns), melhorando a performance.
* **Rate Limiter:** Implementação de controle de requisições para evitar abusos e ataques de força bruta em sorteios e logins.
* **Legacy ModelBinding:** Configuração específica para lidar com resoluções de modelos de forma personalizada em rotas legadas ou específicas.

---

## 🛠️ Tecnologias e Funcionalidades Aplicadas

### **Reatividade e Front-end**

* **Livewire v3:** Gerenciamento de estado do servidor diretamente no Blade.
* **Tailwind CSS:** Estilização utilitária para uma interface responsiva e moderna.
* **Componentização:** Divisão da lógica em subcomponentes Livewire para maior coesão.

### **Segurança e Qualidade**

* **Policies:** Camada de autorização para garantir que apenas criadores gerenciem seus sorteios.
* **Rate Limiting:** Proteção de rotas críticas contra excesso de tentativas.
* **Pest PHP:** Suíte de testes automatizados garantindo que a lógica de negócio (como a escolha do vencedor) esteja sempre correta.
* **Logout Seguro:** Implementação robusta do conceito de encerramento de sessão e invalidação de tokens.

---

## 🔧 Instalação e Configuração

### Pré-requisitos

* PHP 8.2.25+
* Composer
* Node.js & NPM

### Passo a Passo

1. **Clone o projeto:**
   **Bash**

   ```
   git clone https://github.com/VictorIshizuka/raffle-livewire.git
   cd raffle-livewire
   ```
2. **Instale as dependências:**
   **Bash**

   ```
   composer install
   npm install
   ```
3. **Ambiente e Banco de Dados:**
   **Bash**

   ```
   cp .env.example .env
   php artisan key:generate
   touch database/database.sqlite
   php artisan migrate --seed
   ```
4. **Rodar Testes (Pest):**
   **Bash**

   ```
   php artisan test
   ```
5. **Execução:**
   **Bash**

   ```
   php artisan serve
   npm run dev
   ```

---

## 💡 Práticas de Estudo

Este projeto foi desenvolvido para consolidar o conhecimento no  **TALL Stack** , aplicando padrões de segurança de alto nível e garantindo a qualidade do código através de testes unitários e de integração com  **Pest** .

---

**Desenvolvido por [Victor Ishizuka](https://github.com/VictorIshizuka)**
