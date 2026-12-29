ЛОМБАРД — учебный проект для Open Server Panel 6
================================================

Установка:
1. Распакуйте папку lombard в:
   C:\OSPanel\home\

   Должно получиться:
   C:\OSPanel\home\lombard\
       .osp\project.ini
       index.php
       ...

2. Полностью перезапустите Open Server Panel.

3. В меню OSP убедитесь, что у проекта lombard включены:
   - HTTP: Apache
   - PHP: 8.2

4. Включите модуль MySQL-8.0 (если ещё не включён).

5. Откройте phpMyAdmin или Adminer и импортируйте файл:
   database/lombard.sql
   (создастся база lombard)

6. Откройте сайт:
   http://lombard/

7. Зарегистрируйте пользователя.

8. Чтобы сделать пользователя администратором, выполните в SQL:
   UPDATE users SET role='admin' WHERE email='ВАШ_EMAIL';

Примечание:
В config/database.php уже прописан хост MySQL-8.0 (как требуется в OSP 6).

Архитектура проекта
Общая диаграмма исходной версии (до рефакторинга)
docs/architecture/lombard-before-refactoring.svg
Копия PNG: docs/architecture/lombard-before-refactoring.png
