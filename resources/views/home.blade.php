<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Sabor do Brasil')</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
<style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f6f6f6;
      color: #222;
    }
 
    .borda {
      width: 1100px;
      margin: 30px auto;
      background: #fff;
      border: 1px solid #c4c1c1ff;
    }
 
    .layout {
      display: flex;
    }
 
    .esquerdo, .centro, .direito {
      padding: 20px;
      box-sizing: border-box;
    }
 
    .esquerdo, .direito {
      width: 240px;
      background: #fafafa;
    }
 
    .centro {
      width: 620px;
    }
 
    .fotouser img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 10px;
      align: center;
    }
 
    .bordalike {
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 6px;
      padding: 10px;2
      text-align: center;
      margin-bottom: 10px;
    }
 
    .bordalike .num {
      font-size: 1.4rem;
      font-weight: bold; }
 
    .bordacard {
      border: 1px solid #ddd;
      border-radius: 6px;
      margin-bottom: 16px;
      overflow: hidden;
    }
 
    .pratoimg {
      width: 100%;
      height: 220px;
      object-fit: cover;
      background: #ddd;
      display: block;
    }
 
    .post-body {
      padding: 12px 14px;
    }
 
    .descri {
      font-weight: bold;
      margin-bottom: 6px;
    }
 
      .rodape {
      background-color: #ff772eff;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 40px;
      font-family: Arial, sans-serif;
      font-weight: bold;
    }
 
      .iconesrodape {
      display: flex;
      gap: 25px;
    }
 
      .iconesrodape img {
      width: 28px;
      height: 28px;
    }
 
 
    .entrar {
      width:100%;
      padding:10px;
      background:#ff772eff;
      border:none;
      color:#fff;
      border-radius:6px;
      cursor:pointer;
    }
 
    .modal {
      display: none;
      position: fixed;
      top:0;
      left:0;
      width:100%;
      height:100%;
      background: rgba(0,0,0,0.5);
      z-index: 1000;
    }
 
    .conteudo {
      background:#fff;
      width:300px;
      margin:10% auto;
      padding:20px;
      border-radius:8px;
      text-align:center;
    }
 
    .conteudo input {
      width: 100%;
      padding:8px;
      margin:6px 0;
      border:1px solid #ccc;
      border-radius:5px;
    }
 
    .botoes {
      display:flex;
      justify-content:space-between;
      margin-top:10px;
    }
 
    .botoes button {
      width:48%;
      padding:8px;
      border-radius:5px;
      cursor:pointer;
    }
 
    .cancelar {
      background: #fff;
      color: #ff772e;
      border: 1px solid #ff772e;
    }
 
    .modalentrar {
      background: #ff772e;
      color:#fff;
      border:none;
    }
    </style>

</head>
<body>

<div class="borda">
    <div class="layout">
      <aside class="esquerdo">
        <div class="fotouser">
          <img src="imagens/logo_sabor_do_brasil.png" alt="">
          <h5>Sabor do Brasil</h5>
        </div>

        <div class="bordalike">
          <div class="num">9</div>
          <small>Likes</small>
        </div>
        <div class="bordalike">
          <div class="num">12</div>
          <small>Dislikes</small>
        </div>
      </aside>
 
 
      <main class="centro">
        <h3>Publicações</h3>
        <div class="bordacard">
          <img src="imagens/publicacao01.png" alt="Prato 1" class="pratoimg">
          <div class="post-body">
            <div class="descri">Título do prato 01</div>
            <small>Local 01 • Maceió-AL</small>
          </div>
        </div>
 
        <div class="bordacard">
          <img src="imagens/publicacao02.png" alt="Prato 2" class="pratoimg">
          <div class="post-body">
            <div class="descri">Título do prato 02</div>
            <small>Local 01 • Maceió-AL</small>
          </div>
        </div>
 
        <div class="bordacard">
          <img src="imagens/publicacao03.png" alt="Prato 3" class="pratoimg">
          <div class="post-body">
            <div class="descri">Título do prato 03</div>
            <small>Local 01 • Maceió-AL</small>
          </div>
        </div>
      </main>
 
      <!-- <aside class="direito">
        <button style="width:100%; padding:10px; background:#ff772eff; border:none; color:#fff; border-radius:6px">
          Entrar
        </button>
      </aside>
    </div> -->
 
      <aside class="direito">
        @guest
          <button id="abrirModal" class="entrar">Entrar</button>
        @endguest
 
        @auth
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-sair">Sair</button>
          </form>
        @endauth
      </aside>
    </div>
 
 <footer class="rodape">
  <div class="rodapeitem">Sabor do Brasil</div>
 
  <div class="iconesrodape">
    <img src="imagens/Instagram.png" alt="Instagram">
    <img src="imagens/Twitter.png" alt="Twitter">
    <img src="imagens/Whatsapp.png" alt="Whatsapp">
    <img src="imagens/Globe.png" alt="Site">
  </div>
 
  <div class="rodapeitem">Copyright - 2024</div>
</footer>
 
  <!-- MODAL DE LOGIN -->
  @guest
  <div id="modalLogin" class="modal">
    <div class="conteudo">
      <h3>Login</h3>
      <form method="POST" action="{{ route('login') }}">
        @csrf
        <input type="text" name="email" id="email" placeholder="Digite seu email" required>
        <input type="password" name="password" id="password" placeholder="Digite sua senha" required>
        <div class="botoes">
          <button type="button" id="cancelarLogin" class="cancelar">Cancelar</button>
          <button type="submit" class="modalentrar">Entrar</button>
        </div>
      </form>
    </div>
  </div>
  @endguest
 
  <script>
    const modal = document.getElementById('modalLogin');
    const abrir = document.getElementById('abrirModal');
    const cancelar = document.getElementById('cancelarLogin');
 
    if(abrir) abrir.onclick = () => modal.style.display = 'block';
    if(cancelar) cancelar.onclick = () => modal.style.display = 'none';
    window.onclick = e => { if(e.target === modal) modal.style.display = 'none'; };
  </script>
 
</body>
</html>