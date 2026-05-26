======================================================================
         SISTEMA DE GERENCIAMENTO DE BIBLIOTECA - PHP & MySQL
======================================================================

Este documento contém o guia completo de configuração, execução e uso 
do sistema desenvolvido para o projeto final da disciplina da 
professora Ana Júlia[cite: 1].

A aplicação demonstra na prática conceitos de conexão segura (PDO), 
isolamento de credenciais (.env), tratamento de exceções com logs ocultos, 
otimização por índices e operações transacionais robustas (ACID)[cite: 1, 2].

----------------------------------------------------------------------
1. PRÉ-REQUISITOS (O QUE VOCÊ PRECISA TER INSTALADO)
----------------------------------------------------------------------
Para que o sistema funcione localmente no seu computador, é necessário:
* XAMPP instalado (incluindo o servidor Apache e o SGBD MySQL)[cite: 2].
* Um navegador de internet (Google Chrome, Edge, Firefox ou similar).

----------------------------------------------------------------------
2. ESTRUTURA E ORGANIZAÇÃO DOS ARQUIVOS
----------------------------------------------------------------------
Para o correto funcionamento, os arquivos do projeto devem estar salvos 
exatamente no seguinte diretório do seu XAMPP:
📁 C:\xampp\htdocs\biblioteca\

Verifique se os nomes dos arquivos estão idênticos aos listados abaixo:
 ├── .env                      <- Arquivo com as credenciais do banco[cite: 1]
 ├── biblioteca_db.sql         <- Script de importação do banco de dados[cite: 1]
 ├── Config.php                <- Classe de conexão PDO e geração de logs[cite: 1, 2]
 ├── BibliotecaManager.php     <- Classe com a lógica da transação[cite: 1, 2]
 ├── index.php                 <- Interface gráfica do sistema (Página inicial)[cite: 1]
 └── readme.txt                <- Este manual de instruções[cite: 1]

----------------------------------------------------------------------
3. COMO PREPARAR O AMBIENTE (ONDE LIGAR)
----------------------------------------------------------------------
Antes de acessar o sistema, ative os serviços locais através do painel:
1. Abra o aplicativo "XAMPP Control Panel".
2. Localize a linha "Apache" e clique no botão "Start".
3. Localize a linha "MySQL" e clique no botão "Start".
4. Certifique-se de que ambos fiquem destacados com o fundo VERDE.

----------------------------------------------------------------------
4. COMO CONFIGURAR E IMPORTAR O BANCO DE DADOS
----------------------------------------------------------------------
1. Com o XAMPP ativo, abra o seu navegador e acesse:
   http://localhost/phpmyadmin/
2. No menu lateral esquerdo, clique em "Novo".
3. No campo "Nome do banco de dados", digite exatamente: biblioteca_db
4. Clique no botão "Criar".
5. Selecione o banco "biblioteca_db" criado, vá até a aba "Importar" 
   no menu superior.
6. Clique em "Escolher arquivo", selecione o arquivo "biblioteca_db.sql" 
   e clique no botão "Executar" no final da página.

----------------------------------------------------------------------
5. COMO CHEGAR À TELA INICIAL (COMO EXECUTAR)
----------------------------------------------------------------------
1. Abra o seu navegador de internet.
2. Clique na barra de endereços (onde digita as URLs), digite o comando:
   http://localhost/biblioteca/
3. Pressione a tecla Enter.
4. A interface do Sistema de Gerenciamento de Biblioteca será carregada.

----------------------------------------------------------------------
6. NAVEGANDO E UTILIZANDO O SISTEMA (GUIA DO USUÁRIO)
----------------------------------------------------------------------
A interface web está dividida em duas partes principais:

A) CONSULTA DE LIVROS (OTIMIZADA VIA ÍNDICE)
* Na tabela inferior, você visualiza o acervo cadastrado (Título, Autor, 
  ISBN e Estoque).
* O catálogo utiliza um índice explícito (idx_livros_titulo) para realizar 
  as buscas de forma extremamente rápida e otimizada.

B) REALIZANDO UM EMPRÉSTIMO (FLUXO DE SUCESSO / TRANSAÇÃO REAL)
1. Na seção "Simular Novo Empréstimo", abra a listagem "Selecione o Usuário" 
   e escolha um leitor (Ex: João Silva).
2. Na listagem "Selecione o Livro", escolha uma obra com estoque positivo 
   (Ex: O Senhor dos Anéis, que inicia com 3 unidades).
3. Clique no botão verde "Confirmar Empréstimo".
4. O sistema efetuará uma transação real vinculando as tabelas 'emprestimos', 
   'detalhes_emprestimo' e reduzirá o estoque em -1 simultaneamente. 
   Uma mensagem verde de sucesso confirmará a operação.

C) TESTANDO O BLOQUEIO DE ESTOQUE (TRATAMENTO DE ERROS / ROLLBACK)
O sistema possui uma regra de negócio que impede empréstimos sem estoque:
1. Note que o livro "Dom Casmurro" possui apenas 1 unidade disponível.
2. Realize o empréstimo deste livro uma vez para que o estoque chegue a 0.
3. Tente realizar um novo empréstimo do livro "Dom Casmurro" (agora com 
   estoque zerado).
4. Clique em "Confirmar Empréstimo".
5. O sistema identificará a falta de estoque, abortará a gravação, 
   executará o comando de Rollback no banco de dados para evitar 
   inconsistências e exibirá um alerta em VERMELHO na tela informando 
   que a cópia está indisponível.

----------------------------------------------------------------------
7. COMO REINICIAR/ZERAR OS TESTES
----------------------------------------------------------------------
Caso queira restaurar os estoques originais e limpar o histórico de 
testes para realizar uma nova apresentação:
1. Acesse o http://localhost/phpmyadmin/ e clique em "biblioteca_db".
2. Vá até a aba "SQL" no topo da página.
3. Cole o seguinte código e clique em "Executar":

   TRUNCATE TABLE detalhes_emprestimo;
   SET FOREIGN_KEY_CHECKS = 0;
   TRUNCATE TABLE emprestimos;
   SET FOREIGN_KEY_CHECKS = 1;
   UPDATE livros SET quantidade_disponivel = 3 WHERE id = 1;
   UPDATE livros SET quantidade_disponivel = 1 WHERE id = 2;
   UPDATE livros SET quantidade_disponivel = 2 WHERE id = 3;

4. Atualize a página do sistema (F5) para ver os dados redefinidos.

----------------------------------------------------------------------
8. AUDITORIA TÉCNICA E LOGS OCULTOS
----------------------------------------------------------------------
Para fins de avaliação técnica:
* Falhas críticas de conexão ou exceções internas do banco de dados 
  nunca são exibidas explicitamente para o usuário por motivos de segurança.
* Caso queira inspecionar as exceções técnicas reais capturadas pelos 
  blocos try/catch do PHP, abra a pasta do projeto e verifique o arquivo 
  de log estruturado que é gerado dinamicamente em:
  📁 C:\xampp\htdocs\biblioteca\logs\app.log
======================================================================