#!/bin/bash

if [[ "$*" == *"--fresh"* ]]; then
    (cd sourcecode/hub && php artisan migrate:fresh)
    (cd sourcecode/apis/contentauthor && php artisan migrate:fresh)
fi

cd sourcecode/hub

php artisan edlib:create-admin-user admin@edlib.test

php artisan db:seed --class=ContentAuthorSeeder

cd ../apis/contentauthor

php artisan h5p:library-hub-cache

php artisan h5p:library-install \
    H5P.CoursePresentation