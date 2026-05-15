# Bitrix Integration

Эта папка показывает, как перенести лендинг в Bitrix.

## Структура

- `index.php` подключает стандартные `header.php` и `footer.php`.
- `local/templates/optisalt_landing/header.php` подключает стили шаблона.
- `local/templates/optisalt_landing/footer.php` подключает JavaScript.
- `local/templates/optisalt_landing/landing-content.php` — место для основного HTML-контента лендинга.

## Практический порядок интеграции

1. Создать шаблон `optisalt_landing` в `local/templates/`.
2. Перенести в шаблон `styles.css`, `script.js` и папку `assets/`.
3. Вставить HTML из основной страницы в `landing-content.php`.
4. Привязать шаблон к нужному разделу в административной панели Bitrix.
5. Проверить работу формы, меню, вкладок и аккордеона после подключения.
