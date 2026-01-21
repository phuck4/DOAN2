php artisan serve --port=1111















.htaccess
<IfModule mod_rewrite.c>
    RewriteEngine On
    
    # Dòng này chặn vòng lặp: Nếu đường dẫn ĐÃ chứa chữ "ngoaingutructuyen-laravel" thì KHÔNG chuyển hướng nữa
    RewriteCond %{REQUEST_URI} !^/ngoaingutructuyen-laravel/public/
    
    # Chuyển tất cả các truy cập khác vào thư mục public
    RewriteRule ^(.*)$ ngoaingutructuyen-laravel/public/$1 [L,QSA]
</IfModule>
