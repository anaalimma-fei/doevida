# 🩸 VivaSangue

### Plataforma Web de Informação e Apoio à Doação de Sangue

**Projeto de Trabalho de Conclusão de Curso (TCC)**  
**Curso:** Técnico em Desenvolvimento de Sistemas

---

## 1. Sobre o projeto

O **VivaSangue** é uma plataforma web desenvolvida com o objetivo de facilitar o acesso a informações relacionadas à doação de sangue, aproximando potenciais doadores de instituições, campanhas e locais oficiais de coleta.

A proposta do projeto é centralizar informações importantes em um único ambiente digital, oferecendo recursos que auxiliam os usuários a conhecer o processo de doação, localizar postos de coleta, acompanhar campanhas e organizar seus próprios lembretes de doação.

Além das funcionalidades informativas, o sistema conta com recursos educativos, como um quiz sobre doação de sangue, e um painel administrativo responsável pelo gerenciamento dos dados cadastrados na plataforma.

O VivaSangue busca contribuir para a conscientização da população sobre a importância da doação voluntária e incentivar a participação em campanhas de coleta.

## 2. Problema identificado

A divulgação de informações sobre doação de sangue pode estar distribuída entre diferentes instituições, páginas e canais de comunicação, dificultando a localização de dados importantes pelos interessados em doar.

Entre as principais dificuldades estão:

- Encontrar locais oficiais de coleta de sangue.
- Consultar endereços, telefones e horários de atendimento.
- Identificar campanhas de doação disponíveis.
- Ter acesso a informações confiáveis sobre o processo de doação.
- Organizar datas pessoais para realizar uma futura doação.
- Conhecer melhor os tipos sanguíneos e sua importância.

Diante desse cenário, surgiu a proposta de desenvolver uma plataforma que reúna essas informações e facilite a navegação dos usuários.

## 3. Objetivos do projeto

### 3.1 Objetivo geral

Desenvolver uma aplicação web que centralize informações sobre doação de sangue, campanhas e locais de coleta, proporcionando aos usuários uma experiência simples, acessível e organizada.

### 3.2 Objetivos específicos

- Disponibilizar informações educativas sobre doação de sangue.
- Facilitar a localização de postos oficiais de coleta.
- Apresentar campanhas cadastradas na plataforma.
- Permitir que usuários demonstrem interesse em campanhas.
- Disponibilizar um calendário para organização de lembretes pessoais.
- Desenvolver um quiz educativo para testar conhecimentos.
- Implementar autenticação e gerenciamento de contas.
- Criar um painel administrativo para controlar os cadastros.
- Armazenar informações de maneira estruturada em um banco de dados.
- Aplicar medidas de segurança e proteção dos dados pessoais.

## 4. Público-alvo

A plataforma é direcionada a pessoas interessadas em conhecer mais sobre a doação de sangue, potenciais doadores, doadores frequentes e usuários que desejam acompanhar campanhas e encontrar locais de coleta.

Também contempla administradores responsáveis pela atualização das informações e pelo gerenciamento da plataforma.

## 5. Tecnologias utilizadas

O desenvolvimento do VivaSangue utiliza tecnologias voltadas à construção de aplicações web dinâmicas, interativas e integradas a bancos de dados.

| Tecnologia | Aplicação no projeto |
|---|---|
| HTML5 | Estruturação das páginas e conteúdos. |
| CSS3 | Estilização, organização visual e responsividade. |
| JavaScript | Interatividade, validações e funcionalidades dinâmicas. |
| PHP 8+ | Processamento das informações e regras de negócio no servidor. |
| MySQL | Armazenamento e gerenciamento dos dados. |
| PDO | Comunicação segura entre PHP e banco de dados. |

### 5.1 HTML5

Utilizado para estruturar os elementos das páginas, como formulários, menus, seções informativas, tabelas e conteúdos apresentados aos usuários.

### 5.2 CSS3

Responsável pela identidade visual da plataforma, incluindo cores, tipografia, espaçamentos, organização dos componentes e adaptação das páginas a diferentes tamanhos de tela.

### 5.3 JavaScript

Utilizado para implementar interações na interface, facilitar a utilização dos recursos e tornar a navegação mais dinâmica.

### 5.4 PHP

Responsável pelo processamento das solicitações, autenticação dos usuários, comunicação com o banco de dados e execução das funcionalidades do sistema.

### 5.5 MySQL e PDO

O MySQL armazena as informações utilizadas pela aplicação, enquanto o PDO permite que o PHP execute operações no banco de dados por meio de consultas parametrizadas.

---

## 6. Funcionalidades do sistema

O VivaSangue possui módulos organizados para atender às necessidades dos usuários e dos administradores.

### 6.1 Página inicial — `index.php`

A página inicial é a principal porta de entrada da plataforma.

Sua finalidade é apresentar o VivaSangue e direcionar os visitantes às principais funcionalidades.

Entre seus recursos estão:

- Apresentação da proposta do projeto.
- Navegação para as demais páginas.
- Exibição de campanhas em destaque.
- Acesso às informações sobre doação.
- Direcionamento para os locais de coleta.
- Acesso às opções de cadastro e login.

As campanhas em destaque são carregadas diretamente do banco de dados.

### 6.2 Onde doar — `onde-doar.php`

Essa página permite que os usuários encontrem locais de coleta de sangue cadastrados na plataforma.

As informações disponibilizadas incluem:

- Nome do local de coleta.
- Instituição responsável.
- Endereço completo.
- Cidade.
- Telefone de contato.
- Horários de funcionamento.
- Link para localização no Google Maps.

A página também possui filtros para facilitar a pesquisa dos locais disponíveis.

Os postos iniciais cadastrados pertencem à rede COLSAN, utilizando como referência as informações públicas disponibilizadas pela instituição.

### 6.3 Campanhas — `campanhas.php`

O módulo de campanhas permite consultar as ações de doação cadastradas no sistema.

Cada campanha pode apresentar informações como:

- Nome da campanha.
- Instituição responsável.
- Local de realização.
- Data e período da campanha.
- Descrição.
- Informações adicionais.

A página possui filtros para facilitar a localização das campanhas.

Também disponibiliza a funcionalidade **Tenho interesse**, permitindo que usuários autenticados demonstrem interesse em participar de determinada campanha.

Os registros de interesse são processados pelo endpoint `api/interesse.php` e podem ser consultados pelo administrador.

### 6.4 Calendário de doação — `calendario.php`

O calendário foi desenvolvido para ajudar os usuários a organizar seus compromissos pessoais relacionados à doação de sangue.

O acesso a essa funcionalidade exige autenticação.

O usuário pode:

- Visualizar o calendário mensal.
- Navegar entre os meses.
- Selecionar um local de coleta cadastrado.
- Escolher a data desejada para sua doação.
- Informar o horário pretendido.
- Consultar automaticamente o dia da semana correspondente.
- Registrar observações pessoais.
- Salvar seus lembretes.
- Visualizar os lembretes cadastrados.
- Excluir compromissos que não deseja mais manter.

**Privacidade:** os lembretes são individuais e ficam associados à conta do usuário. Cada pessoa visualiza seus próprios registros.

**Importante:** o calendário funciona como uma ferramenta de organização pessoal. O registro de uma data não representa agendamento, reserva de horário ou confirmação de atendimento pelo posto de coleta.

### 6.5 Quiz educativo — `quiz.php`

O quiz tem como finalidade promover o aprendizado sobre doação de sangue de maneira interativa.

A funcionalidade apresenta perguntas relacionadas ao tema, permitindo que os usuários testem seus conhecimentos.

Características:

- Perguntas armazenadas no banco de dados.
- Apresentação de alternativas.
- Envio das respostas ao servidor.
- Correção realizada no PHP.
- Registro dos resultados para consulta administrativa.

O recurso busca tornar o aprendizado mais acessível e estimular o interesse dos usuários pelo tema.

### 6.6 Autenticação de usuários

O sistema possui funcionalidades para gerenciamento de acesso.

Arquivos envolvidos:

- `login.php`: autenticação dos usuários.
- `cadastro.php`: criação de novas contas.
- `logout.php`: encerramento da sessão.
- `config/auth.php`: funções relacionadas à autenticação e ao controle de acesso.

O cadastro permite registrar informações pessoais necessárias à utilização dos recursos da plataforma, mediante consentimento explícito.

### 6.7 Conteúdo educativo

O VivaSangue também disponibiliza páginas informativas para orientar os usuários.

**Como doar — `como-doar.php`**

Apresenta orientações gerais sobre o processo de doação de sangue.

**Tipos sanguíneos — `tipos-sanguineos.php`**

Disponibiliza informações educativas sobre os tipos sanguíneos e sua importância.

**Perguntas frequentes — `faq.php`**

Reúne dúvidas frequentes relacionadas à doação de sangue e à utilização da plataforma.

---

## 7. Painel administrativo

O painel administrativo foi desenvolvido para centralizar o gerenciamento das informações da plataforma.

Seu acesso é restrito a usuários com permissões administrativas.

### 7.1 Dashboard

O dashboard funciona como a página principal da administração, reunindo informações gerais sobre o sistema.

### 7.2 Gerenciamento de usuários

Permite consultar os dados dos usuários cadastrados.

As informações disponíveis incluem:

- Nome completo.
- E-mail.
- Telefone.
- Cidade.
- Tipo sanguíneo informado.
- Data de cadastro.
- Data do último acesso.
- Histórico de acessos.
- Interesses registrados em campanhas.
- Resultados do quiz.

O administrador também pode excluir usuários e seus respectivos dados, conforme os recursos implementados no sistema.

As senhas não são exibidas, pois são armazenadas em formato de hash.

### 7.3 Gerenciamento de instituições

Permite cadastrar e administrar as instituições responsáveis pelos locais de coleta e pelas campanhas.

O cadastro de instituições organiza a relação entre as entidades e os demais registros da plataforma.

### 7.4 Gerenciamento de locais

Permite administrar os postos e locais de coleta cadastrados.

O administrador pode:

- Cadastrar novos locais.
- Informar o nome do estabelecimento.
- Vincular uma instituição.
- Inserir endereço e cidade.
- Cadastrar telefone individual.
- Informar horários de funcionamento.
- Editar informações existentes.
- Excluir registros.

### 7.5 Gerenciamento de campanhas

Permite cadastrar e administrar campanhas de doação de sangue.

As informações cadastradas são utilizadas na página pública de campanhas e na exibição de destaques da página inicial.

### 7.6 Gerenciamento de interessados

Disponibiliza a consulta dos usuários que demonstraram interesse nas campanhas cadastradas.

Esse recurso auxilia o acompanhamento administrativo das manifestações de interesse.

---

## 8. Estrutura de diretórios

A aplicação possui uma estrutura organizada para separar as páginas públicas, os arquivos administrativos, as configurações e os recursos utilizados pelo sistema.

```text
VivaSangue/
│
├── index.php
├── onde-doar.php
├── campanhas.php
├── calendario.php
├── quiz.php
│
├── login.php
├── cadastro.php
├── logout.php
│
├── como-doar.php
├── tipos-sanguineos.php
├── faq.php
│
├── admin/
│   ├── dashboard.php
│   ├── usuarios.php
│   ├── campanhas.php
│   ├── locais.php
│   ├── instituicoes.php
│   └── interessados.php
│
├── api/
│   └── interesse.php
│
├── config/
│   ├── database.php
│   └── auth.php
│
├── database/
│   └── vivasangue.sql
│
└── assets/
    └── img/
        └── logo.svg
```

### Organização dos diretórios

- `admin/`: contém as páginas de gerenciamento administrativo.
- `api/`: reúne endpoints responsáveis pelo processamento de determinadas solicitações.
- `config/`: concentra configurações de conexão e autenticação.
- `database/`: contém o arquivo SQL de referência da estrutura do banco.
- `assets/`: armazena recursos visuais utilizados na aplicação.

---

## 9. Banco de dados

O VivaSangue utiliza o MySQL para armazenar e organizar os dados necessários ao funcionamento da plataforma.

O banco de dados utilizado possui o nome `vivasangue`.

As informações são organizadas em tabelas responsáveis por armazenar os registros utilizados pelos diferentes módulos do sistema.

Entre os dados gerenciados estão:

- Usuários cadastrados.
- Instituições.
- Locais de coleta.
- Campanhas.
- Interesses em campanhas.
- Lembretes pessoais de doação.
- Perguntas e alternativas do quiz.
- Resultados do quiz.
- Histórico de acessos.

A comunicação entre a aplicação PHP e o MySQL é realizada utilizando PDO.

### Inicialização automática

O sistema foi preparado para criar e atualizar automaticamente o banco de dados e suas tabelas durante a execução, inclusive em instalações que já possuem uma versão anterior.

O arquivo `database/vivasangue.sql` permanece disponível como referência da estrutura do banco.

---

## 10. Segurança da informação e LGPD

A proteção das informações dos usuários é um dos aspectos considerados durante o desenvolvimento do VivaSangue.

O sistema utiliza mecanismos para reduzir riscos relacionados ao acesso indevido e ao tratamento inadequado dos dados.

### Medidas de segurança implementadas

**Proteção de senhas**

As senhas são armazenadas utilizando `password_hash`, evitando o armazenamento em texto puro.

**Consultas preparadas**

O PDO utiliza prepared statements para executar consultas parametrizadas, ajudando a prevenir ataques de SQL Injection.

**Escape de saída**

As informações apresentadas nas páginas passam por mecanismos de escape para reduzir riscos de XSS.

**Proteção CSRF**

Os formulários utilizam tokens CSRF para ajudar a impedir solicitações não autorizadas.

**Proteção de sessão**

Os cookies de sessão utilizam as configurações `HttpOnly` e `SameSite`.

**Controle de acesso**

O sistema possui autenticação e restrição de acesso às funcionalidades administrativas.

**Consentimento**

O cadastro exige consentimento explícito, apresentando os dados tratados pela plataforma.

**Exclusão de dados**

O administrador pode excluir usuários e seus respectivos dados, conforme as funcionalidades implementadas.

### Recomendações para produção

Antes de disponibilizar o sistema publicamente, recomenda-se:

- Configurar HTTPS.
- Utilizar um usuário específico do MySQL, evitando o usuário padrão `root`.
- Restringir o acesso às páginas administrativas.
- Proteger arquivos de configuração.
- Realizar backups periódicos.
- Manter PHP, MySQL e demais componentes atualizados.
- Revisar as políticas de privacidade e os procedimentos de tratamento de dados.

---

## 11. Como executar o projeto

### Requisitos

Para executar o VivaSangue localmente, é necessário possuir:

- Windows, Linux ou outro sistema compatível.
- XAMPP ou WAMP.
- Apache.
- PHP 8 ou superior.
- MySQL.
- Navegador atualizado.

### Passo 1 — Instalação do XAMPP

Instale o XAMPP para disponibilizar o servidor Apache e o banco de dados MySQL.

### Passo 2 — Inserção do projeto

Copie a pasta `VivaSangue` para o diretório:

```text
C:\xampp\htdocs\
```

### Passo 3 — Inicialização dos serviços

Abra o painel do XAMPP e inicie:

- Apache.
- MySQL.

### Passo 4 — Configuração da conexão

Verifique o arquivo:

```text
config/database.php
```

Caso seu MySQL utilize uma senha ou configurações diferentes das padrões, atualize as credenciais de conexão.

### Passo 5 — Inicialização do banco

Acesse o sistema pelo navegador.

O banco de dados `vivasangue` e suas tabelas são criados ou atualizados automaticamente durante a inicialização.

Não é necessário importar manualmente o arquivo SQL em uma instalação compatível com esse mecanismo.

### Passo 6 — Criação do administrador

Acesse:

```text
http://localhost/VivaSangue/login.php
```

Clique na opção **Criar o administrador**.

Essa opção é disponibilizada somente enquanto ainda não existe uma conta administrativa.

### Passo 7 — Cadastro inicial

Após entrar no painel administrativo, realize os cadastros na seguinte ordem:

1. Instituição.
2. Local de coleta.
3. Campanha.

Essa sequência permite estabelecer os vínculos entre os registros.

### Passo 8 — Acesso à plataforma

Para acessar a página inicial:

```text
http://localhost/VivaSangue/
```

Para acessar a área administrativa:

```text
http://localhost/VivaSangue/admin/
```

---

## 12. Fluxo de utilização

O funcionamento da plataforma pode ser compreendido por meio de dois fluxos principais.

### Fluxo do usuário

1. O visitante acessa a página inicial.
2. Conhece a proposta do VivaSangue.
3. Consulta informações educativas.
4. Pesquisa locais de coleta.
5. Visualiza campanhas disponíveis.
6. Realiza seu cadastro ou login.
7. Demonstra interesse em campanhas.
8. Acessa o calendário pessoal.
9. Registra lembretes de possíveis datas de doação.
10. Consulta ou remove seus lembretes.

### Fluxo do administrador

1. Realiza o primeiro acesso administrativo.
2. Entra no painel de administração.
3. Cadastra instituições.
4. Cadastra locais de coleta.
5. Registra campanhas.
6. Atualiza ou exclui informações quando necessário.
7. Consulta usuários cadastrados.
8. Acompanha os interessados nas campanhas.
9. Consulta os resultados do quiz.

---

## 13. Fontes de informações

Os locais iniciais de coleta foram cadastrados utilizando como referência as informações públicas disponibilizadas pela COLSAN.

**COLSAN — Associação Beneficente de Coleta de Sangue**

https://colsan.org.br/doador/locais-para-doacao-de-sangue/

Recomenda-se consultar diretamente a instituição antes de comparecer a qualquer unidade, pois endereços, telefones e horários podem sofrer alterações.

---

## 14. Limitações do sistema

O VivaSangue possui finalidade informativa e educativa.

Algumas limitações importantes devem ser consideradas:

- O registro de interesse em uma campanha não garante participação.
- O calendário não realiza reservas ou agendamentos oficiais.
- Os lembretes não representam confirmação de atendimento.
- As informações dos locais dependem de atualização administrativa e das instituições responsáveis.
- O sistema não realiza avaliação clínica dos usuários.
- O tipo sanguíneo informado no cadastro não representa uma comprovação médica.
- A aptidão para doar sangue é determinada exclusivamente pela equipe de saúde do local de coleta.

---

## 15. Possibilidades de melhorias futuras

Como possibilidades de evolução do projeto, podem ser considerados:

- Integração com APIs de mapas para visualização dos postos em um mapa interativo.
- Sistema de notificações para lembrar os usuários de suas datas pessoais.
- Filtros mais avançados para pesquisa de campanhas.
- Integração com sistemas oficiais de agendamento, caso exista autorização e disponibilidade técnica.
- Ampliação da quantidade de instituições cadastradas.
- Painel com indicadores e estatísticas administrativas.
- Melhorias de acessibilidade e experiência do usuário.
- Ampliação dos conteúdos educativos.

Essas funcionalidades representam possibilidades futuras e não necessariamente recursos já implementados.

---

## 16. Considerações finais

O VivaSangue foi desenvolvido como uma proposta de solução tecnológica para facilitar o acesso a informações sobre doação de sangue.

Por meio da integração entre páginas informativas, campanhas, locais de coleta, calendário pessoal e recursos educativos, a plataforma busca tornar a experiência dos usuários mais simples e organizada.

O projeto também permite aplicar conhecimentos adquiridos durante o curso Técnico em Desenvolvimento de Sistemas, envolvendo desenvolvimento web, programação em PHP, manipulação de banco de dados, autenticação, segurança da informação e organização de aplicações.

Além do aprendizado técnico, o VivaSangue possui uma proposta de contribuição social, utilizando a tecnologia como ferramenta de conscientização e incentivo à doação voluntária de sangue.

---

**VivaSangue — Uma iniciativa tecnológica em prol da vida.**
