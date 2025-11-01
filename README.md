SAC - Search Academy and Competitions

Projeto desenvolvido em Laravel 10, utilizando MVC, Repository Pattern e TailwindCSS. 

==================================================
REQUISITOS

- PHP 8+
- MySQL ou MariaDB
- WAMP/XAMPP ou outro servidor local ativo
- Composer

==================================================
INSTRUÇÕES PARA INICIAR

1. Baixe e extraia o arquivo 

2. Instale as dependências do Laravel:
   composer install

3. Configure o arquivo .env com os dados do seu banco de dados MySQL:
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sac
   DB_USERNAME=root
   DB_PASSWORD=

4. Rode as migrations para criar as tabelas no banco:
   php artisan migrate

5. Rode as seeder para criar registros nas tabelas:
   php artisan db:seed

6. Inicie o servidor de desenvolvimento:
   php artisan serve

O projeto estará disponível em http://127.0.0.1:8000

