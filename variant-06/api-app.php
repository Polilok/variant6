<?php require 'config.php';require 'includes/header.php'; ?>
<form id="f" data-csrf="<?=csrf()?>"><input name="title" placeholder="Название"><textarea name="content" placeholder="Описание"></textarea><select name="genre"><?php foreach(CATS as $c) echo '<option>'.$c.'</option>'; ?></select><button>Добавить</button></form><p id="status"></p><ul id="list"></ul><script src="api-app.js"></script>
<?php require 'includes/footer.php';
