<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Atendimento ao Cliente</title>
  <link rel="icon" href="{{ asset('IMAGE/sereia.ico') }}">
</head>
<body>
  <header>
    <div class="logo">
      <img src="{{ asset('IMAGE/sereia.ico') }}" alt="Yapure">
      <h1>Yapure</h1>
    </div>
  </header>

  <main>
    <section class="form-section">
      <h2>SAC - Atendimento ao Cliente</h2>
      <p>Queremos ouvir você!</p>

      {{-- Exibir mensagens de sucesso/erro --}}
      @if (session('success'))
          <div class="alert success">{{ session('success') }}</div>
      @endif
      @if ($errors->any())
          <div class="alert error">
              <ul>
                  @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                  @endforeach
              </ul>
          </div>
      @endif

     <form action="{{ route('reclame.enviar') }}" method="POST">
  @csrf

  <label for="mensagem">Mensagem</label>
  <textarea id="mensagem" name="mensagem" rows="6" placeholder="Digite aqui..." required></textarea>


  <button type="submit">Enviar</button>
</form>

    </section>
  </main>
  <!-- ====== FOOTER MODERNO YAPURE ====== -->
<footer class="footer">
    <div class="footer-container">

        <div class="footer-col brand">
            <div class="footer-icon">
                <a href="{{ route('produtos.index') }}">
                    <img src="{{ asset('IMAGE/sereia.ico') }}" alt="Página Inicial">
                </a>
            </div>
            <p>Sua loja de suplementos premium. Qualidade, confiança e performance em cada produto.</p>
            <div class="social-icons">
                <a href='https://www.instagram.com/yalitsaudeebeleza?igsh=MWJuM3l4dzRxeWk1ag=='><i class="fab fa-instagram"></i></a>
               <!-- <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-tiktok"></i></a> -->
                <a href="https://wa.me/5513991025834?text=Olá!."><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>

        <div class="footer-col">
            <h3>Institucional</h3>
            <ul>

                <li><a href="#">Nossos Produtos</a></li>
              
            </ul>
        </div>

        <div class="footer-col">
            <h3>Atendimento</h3>
            <ul>
                <li><a href="{{ route('perfil') }}">Central de Ajuda</a></li>
                <li><a href="{{ route('reclame') }}">Fale Conosco</a></li>
            </ul>
        </div>

    </div>

    <div class="footer-bottom">
        <p>&copy; 2025 Yapure. Todos os direitos reservados.</p>
    </div>
</footer>
</body>
</html>

<style>
    /* === BASE === */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: "Poppins", sans-serif;
  background: linear-gradient(135deg, #8ee3e2, #d8f7f4);
  color: #333;
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}

/* === HEADER === */
header {
  background-color: #006d77;
  color: #fff;
  text-align: center;
  padding: 25px 10px;
  border-bottom: 3px solid #00b4a2;
}

header .logo {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 12px;
}

header img {
  width: 40px;
  height: 40px;
  border-radius: 50%;
}

/* === FORM === */
main {
  flex: 1;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 60px 20px;
}

.form-section {
  background-color: #fff;
  border-radius: 20px;
  padding: 40px 50px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
  max-width: 600px;
  width: 100%;
  text-align: center;
}

.form-section h2 {
  color: #006d77;
  margin-bottom: 10px;
}

.form-section p {
  color: #666;
  margin-bottom: 25px;
  font-size: 0.95rem;
}

label {
  display: block;
  text-align: left;
  margin-bottom: 6px;
  font-weight: 600;
  color: #444;
}

input,
textarea {
  width: 100%;
  padding: 12px 14px;
  margin-bottom: 18px;
  border: 2px solid #cde9e7;
  border-radius: 12px;
  font-size: 1rem;
  outline: none;
  transition: 0.3s ease;
}

input:focus,
textarea:focus {
  border-color: #00b4a2;
  box-shadow: 0 0 0 3px rgba(0, 180, 162, 0.2);
}

button {
  background: linear-gradient(135deg, #00b4a2, #00958a);
  color: #fff;
  border: none;
  padding: 14px 30px;
  border-radius: 14px;
  font-size: 1rem;
  font-weight: 600;
  letter-spacing: 0.5px;
  cursor: pointer;
  transition: all 0.3s ease;
}

button:hover {
  transform: translateY(-2px);
  background: linear-gradient(135deg, #00958a, #00786f);
  box-shadow: 0 6px 16px rgba(0, 180, 162, 0.45);
}

/* === ALERTAS === */
.alert {
  margin-bottom: 20px;
  padding: 15px;
  border-radius: 10px;
  font-weight: 500;
}

.alert.success {
  background-color: #d1fae5;
  color: #065f46;
  border: 1px solid #10b981;
}

.alert.error {
  background-color: #fee2e2;
  color: #991b1b;
  border: 1px solid #ef4444;
}


/* ====== FOOTER ====== */
.footer {
    background: #037c7c;
    color: #ccc;
    padding: 60px 20px 30px;
    font-family: 'Poppins', sans-serif;
    position: relative;
}

.footer-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 40px;
    max-width: 1200px;
    margin: 0 auto;
}

.footer-col h3 {
    color: #fff;
    margin-bottom: 15px;
    font-weight: 600;
    font-size: 1.1em;
}

.footer-icon {
    display: flex;
    justify-content: center;
    align-items: center;
    width: auto;
    height: auto;
}

.footer-icon img {
    width: 40px;
    height: 32px;
    object-fit: contain;
    transition: transform 0.3s ease, opacity 0.3s ease;
}

.footer-icon img:hover {
    transform: scale(1.1);
    opacity: 0.85;
}

.footer p {
    line-height: 1.6;
    color: #aaa;
    font-size: 0.95em;
}

.footer-col ul {
    list-style: none;
    padding: 0;
}

.footer-col ul li {
    margin: 8px 0;
}

.footer-col ul li a {
    color: #bbb;
    text-decoration: none;
    transition: color 0.3s;
}

.footer-col ul li a:hover {
    color: #e91e63;
}
</style>