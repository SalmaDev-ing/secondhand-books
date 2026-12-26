# SecondHand Books
Prérequis : PHP 8.2+, Composer, Symfony CLI, extension pdo_sqlite.
Ce dépôt contient le code applicatif, à copier sur un squelette Symfony.

    symfony new livres --version="7.4.*" --webapp
    cp -r secondhand-books/. livres/
    cd livres
    echo 'DATABASE_URL="sqlite:///%kernel.project_dir%/var/data.db"' > .env.local
    php bin/console make:migration
    php bin/console doctrine:migrations:migrate
    php bin/console app:init admin@example.com "ChangezMoi123"
    symfony serve

Publication GitHub (depuis `livres`, après création d’un dépôt vide) :

    git add . && git commit -m "SecondHand Books"
    git remote add origin URL_DU_DEPOT && git push -u origin HEAD
