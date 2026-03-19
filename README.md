# 🎟️ Raffle Livewire - Sistema de Sorteios Reativo

O **Raffle Livewire** é uma aplicação de sorteios em tempo real desenvolvida para explorar o poder da reatividade no lado do servidor. O projeto abandona o fluxo tradicional de requisições HTTP síncronas para oferecer uma experiência de usuário fluida, utilizando componentes dinâmicos e validações instantâneas.

---

## 🏛️ Arquitetura

Este projeto marca a evolução da arquitetura MVC tradicional para um modelo de  **Componentes Reativos** .

## Novas Abordagens e Reatividade (TALL Stack)

Nesta versão, o projeto evoluiu para o  **TALL Stack** , focando em uma experiência de usuário (UX) fluida e sem recarregamentos de página.

### **Reatividade Avançada com Livewire & Alpine.js**

* **Sincronização de Estados (Entangle):** Uso do `entangle` para manter o estado do front-end (Alpine) em perfeita harmonia com o back-end (Livewire), permitindo modais e animações instantâneas.
* **Subcomponentes Reativos:** A interface foi fragmentada em componentes menores, permitindo que apenas partes específicas da tela sejam atualizadas durante o sorteio.
* **Navegação Instantânea:** Implementação do conceito de SPA (Single Page Application) dentro do Laravel, eliminando o "refresh" entre as páginas de administração e visualização.

### **Segurança e Performance**

* **Controle de Requisições (Rate Limiting):** Proteção contra automação e spam nos sorteios, limitando a quantidade de ações que um usuário pode realizar em um intervalo de tempo.
* **Legacy ModelBinding:** Configuração refinada para garantir a compatibilidade e a resolução automática de modelos em rotas complexas.
* **Políticas de Acesso (Policies):** Camada de autorização robusta que impede que usuários não autorizados visualizem ou manipulem sorteios alheios.

### **Qualidade de Software**

* **Testes com Pest PHP:** Suíte de testes moderna e legível, cobrindo o frontend com Livewire.
* **Gerenciamento de Sessão:** Fluxo de logout aprimorado para garantir a limpeza completa dos estados reativos e tokens de sessão.

## 🛠️ Tecnologias e Funcionalidades Aplicadas

### **Reatividade e Front-end**

* **Livewire v3:** Gerenciamento de estado do servidor diretamente no Blade.
* **Tailwind CSS:** Estilização utilitária para uma interface responsiva e moderna.
* **Componentização:** Divisão da lógica em subcomponentes Livewire para maior coesão.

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
