<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$app_name}</title>
    <link rel="stylesheet" href="{$base_url}/assets/css/main.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header__content">
                <a href="{$base_url}/" class="header__logo">{$app_name}.</a>
            </div>
        </div>
    </header>

    <main class="main">
        <div class="container">
            {block name="content"}{/block}
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; {$smarty.now|date_format:"%Y"} {$app_name}. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>

