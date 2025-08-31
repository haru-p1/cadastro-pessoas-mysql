Cadastro de Pessoas - PHP + MySQL
===================================

Conteúdo da pasta:
 - config.php  (conexão PDO; ajuste as constantes DB_* com suas credenciais)
 - init.sql    (cria banco `cadastro_db` e tabela `pessoas`)
 - index.php   (página inicial com links)
 - register.php (formulário para cadastrar pessoa)
 - list.php    (lista pessoas e permite remover)
 - style.css   (estilos simples)

Como usar (passo a passo):
1. Instale um servidor com PHP e MySQL (XAMPP, Laragon, WAMP, etc.).
2. Importe o arquivo `init.sql` no seu MySQL (via phpMyAdmin ou linha de comando):
   - exemplo: mysql -u root -p < init.sql
3. Edite `config.php` com host, database, usuário e senha do MySQL.
4. Coloque esta pasta no diretório público do servidor (htdocs/www).
5. Acesse no navegador: http://localhost/nome-da-pasta/

Segurança:
 - Este projeto é um exemplo educativo. Em produção, proteja contra CSRF, valide entradas no servidor mais a fundo e use filtros adicionais.
