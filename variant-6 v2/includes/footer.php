<?php
declare(strict_types=1);

$siteTitle = $siteTitle ?? 'Художественная библиотека';
?>
  </main>
  <footer>
    <p><?= htmlspecialchars($siteTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?> · Учебный проект, 2026</p>
  </footer>
</body>
</html>