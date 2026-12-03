<?php /** @var string $base vem do header.php */ ?>

</div> <!-- fecha .conteudo -->

<footer class="footer">
</footer>

</div> <!-- fecha .central -->
</div> <!-- fecha .wrapper -->

<!-- ?v= muda sempre que o script.js é salvo, assim o navegador não usa uma cópia antiga -->
<script src = "<?= $base ?>/recursos/script.js?v=<?= filemtime(__DIR__ . '/recursos/script.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>