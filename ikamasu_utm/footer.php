<?php if ($activePage == 'dashboard'): ?>
  </div>
<?php else: ?>
  </div>
<?php endif; ?>

<style>
  html, body {
    height: 100%;
    margin: 0;
  }

  body {
    display: flex;
    flex-direction: column;
    justify-content: space-between; /* dorong footer ke bawah */
    min-height: 100vh;
  }

  footer {
    background-color: #0b3d2e; /* hijau tua */
    color: #dcdcdc;
    font-size: 0.9rem;
    padding: 15px 0;
    width: 100%;
    text-align: center;
    box-shadow: 0 -2px 6px rgba(0, 0, 0, 0.1);
    display: flex;
    justify-content: center;
    align-items: center; /* ini bikin teks benar-benar di tengah */
  }

  footer strong {
    color: #fff;
  }

  @media (max-width: 576px) {
    footer {
      font-size: 0.85rem;
      padding: 12px 0;
    }
  }
</style>

<footer>
  <div>&copy; <?= date('Y'); ?> <strong>IKAMASU UTM</strong></div>
</footer>

</body>
</html>
