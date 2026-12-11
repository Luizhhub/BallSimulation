<?php
// Simulação simples de física: uma bola que quica nas bordas da janela.
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bola quicando</title>
  <style>
    html, body { margin: 0; height: 100%; overflow: hidden; background: #111; }
    canvas { display: block; }

    #painel {
      position: fixed; top: 10px; left: 10px;
      background: rgba(255, 255, 255, 0.08);
      padding: 12px 16px;
      border-radius: 8px;
      color: #ddd;
      font: 14px sans-serif;
    }
    #painel label { display: block; margin-top: 8px; }
    #painel input { width: 200px; display: block; }
    #painel small { color: #999; }
  </style>
</head>
<body>
  <canvas id="tela"></canvas>

<div id="painel">
    <small>Clique na tela para lançar a bola</small>

    <label>
      Gravidade: <span id="valorGravidade">900</span>
      <input type="range" id="gravidade" min="0" max="2000" step="10" value="900">
    </label>

    <label>
      Elasticidade: <span id="valorElasticidade">0.85</span>
      <input type="range" id="elasticidade" min="0" max="1" step="0.01" value="0.85">
    </label>

    <label>
      Atrito do ar: <span id="valorAtrito">0.001</span>
      <input type="range" id="atrito" min="0" max="0.05" step="0.001" value="0.001">
    </label>
  </div>

  <script>
    const canvas = document.getElementById('tela');
    const ctx = canvas.getContext('2d');

    function ajustarTamanho() {
      canvas.width = window.innerWidth;
      canvas.height = window.innerHeight;
    }
    ajustarTamanho();
    window.addEventListener('resize', ajustarTamanho);

    // Estado da bola
    const bola = {
      x: 200,
      y: 100,
      raio: 25,
      vx: 300,   // velocidade horizontal (pixels por segundo)
      vy: 0      // velocidade vertical (pixels por segundo)
    };

    const fisica = {
      gravidade: 900,
      elasticidade: 0.85,
      atrito: 0.001
    };

    let ultimoTempo = performance.now();

    function atualizar(dt) {
      // Gravidade puxa para baixo
      bola.vy += fisica.gravidade * dt;

      // Move a bola
      bola.x += bola.vx * dt;
      bola.y += bola.vy * dt;

      bola.vx *= (1-fisica.atrito);

      // Colisão com as bordas
      if (bola.x - bola.raio < 0) {
        bola.x = bola.raio;
        bola.vx = -bola.vx * fisica.elasticidade;
      }
      if (bola.x + bola.raio > canvas.width) {
        bola.x = canvas.width - bola.raio;
        bola.vx = -bola.vx * fisica.elasticidade;
      }
      if (bola.y - bola.raio < 0) {
        bola.y = bola.raio;
        bola.vy = -bola.vy * fisica.elasticidade;
      }
      if (bola.y + bola.raio > canvas.height) {
        bola.y = canvas.height - bola.raio;
        bola.vy = -bola.vy * fisica.elasticidade;
        // Atrito com o chão para a bola parar de rolar para sempre
        bola.vx *= 0.99;
      }
    }

    function desenhar() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      ctx.beginPath();
      ctx.arc(bola.x, bola.y, bola.raio, 0, Math.PI * 2);
      ctx.fillStyle = '#ff5533';
      ctx.fill();
    }

    function ligarSlider(idSlider, idTexto, propriedade) {
      const slider = document.getElementById(idSlider);
      const texto = document.getElementById(idTexto);
      slider.addEventListener('input', () => {
        const valor = parseFloat(slider.value);
        fisica[propriedade] = valor;
        texto.textContent = valor;
      });
    }
    ligarSlider('gravidade', 'valorGravidade', 'gravidade');
    ligarSlider('elasticidade', 'valorElasticidade', 'elasticidade');
    ligarSlider('atrito', 'valorAtrito', 'atrito');

    function loop(agora) {
      // dt = tempo desde o último quadro, em segundos (limitado para evitar saltos)
      const dt = Math.min((agora - ultimoTempo) / 1000, 0.03);
      ultimoTempo = agora;

      atualizar(dt);
      desenhar();
      requestAnimationFrame(loop);
    }
    requestAnimationFrame(loop);
    

    // Clique: lança a bola na direção do clique
    canvas.addEventListener('click', (e) => {
      bola.vx = (e.clientX - bola.x) * 3;
      bola.vy = (e.clientY - bola.y) * 3;
    });
  </script>
</body>
</html>