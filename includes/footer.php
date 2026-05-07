<footer class="ns-footer">
  <div class="ns-shell">
    <div class="ns-footer__grid">
      <div class="ns-footer__brand">
        <a class="ns-brand" href="<?= ns_base() ?>index.php"><span class="ns-brand__dot"></span>NovusStore</a>
        <p>Marketplace moderno para compra e venda. Descobre produtos únicos de vendedores reais.</p>
      </div>
      <div>
        <h4>Loja</h4>
        <a href="<?= ns_base() ?>Home/products.php">Todos os produtos</a>
        <a href="<?= ns_base() ?>index.php#categorias">Categorias</a>
      </div>
      <div>
        <h4>Conta</h4>
        <?php if (isset($_SESSION['user'])): ?>
          <a href="<?= ns_base() ?>Home/profile.php">Perfil</a>
          <a href="<?= ns_base() ?>Home/my_products.php">Meus Produtos</a>
          <a href="<?= ns_base() ?>Home/withdraw.php">Saldo</a>
        <?php else: ?>
          <a href="<?= ns_base() ?>Authentication/login.php">Entrar</a>
          <a href="<?= ns_base() ?>Authentication/register.php">Registar</a>
        <?php endif; ?>
      </div>
      <div>
        <h4>Sobre</h4>
        <a href="#">Como funciona</a>
        <a href="#">Política de privacidade</a>
        <a href="#">Termos de serviço</a>
      </div>
    </div>
    <div class="ns-footer__bottom">
      <span>© <?= date('Y') ?> NovusStore. Todos os direitos reservados.</span>
      <span>Pagamento simulado via MBWay · Comissão de 2%</span>
    </div>
  </div>
</footer>
