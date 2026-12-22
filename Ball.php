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
    #painel input[type="checkbox"] {
      width: auto;
      display: inline;
      vertical-align: middle;
      margin: 0 6px 0 0;
    }
    #painel small { color: #999; }
    #painel button {
      margin-top: 12px; padding: 6px 12px;
      border: 0; border-radius: 6px;
      background: #2f81f7; color: white; cursor: pointer;
    }
  </style>
</head>
<body>
  <canvas id="tela"></canvas>

<div id="painel">
    <label><input type="checkbox" id="lauch" checked> Lançar bolas</label>
    <label><input type="checkbox" id="create" checked> Criar bolas</label>
    <label><input type="checkbox" id="colision" checked> colisão entre bolas</label>
    <small>Clique na tela para criar uma bola ou/e lançar uma bola</small>
    <small>Bolas: <span id="contador">0</span></small>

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

    <button id="limpar">Remover todas</button>
  </div>

  <script>
    const canvas = document.getElementById('tela');
    const ctx = canvas.getContext('2d');
    let lauch = true;
    let create = true;
    let colision = true;

    function atualizarContador() {
      document.getElementById('contador').textContent = bolas.length;
    }

    function ajustarTamanho() {
      canvas.width = window.innerWidth;
      canvas.height = window.innerHeight;
    }
    ajustarTamanho();
    window.addEventListener('resize', ajustarTamanho);

    // Estado da bola
    function criarBola(x, y) {
      const raio = 10 + Math.random() * 25;
      const bola = {
        x: x,
        y: y,
        raio: raio,
        vx: (Math.random() - 0.5) * 600,
        vy: (Math.random() - 0.5) * 600,
        cor: 'hsl(' + Math.floor(Math.random() * 360) + ', 80%, 60%)',
        massa: raio * raio
      };
      bolas.push(bola);
      atualizarContador();
    }
    
    const bolas = []

    const fisica = {
      gravidade: 900,
      elasticidade: 0.85,
      atrito: 0.001
    };

    let ultimoTempo = performance.now();

    function atualizar(dt) {
      for (const bola of bolas) {
        // Gravidade puxa para baixo
        bola.vy += fisica.gravidade * dt;

        // Move a bola
        bola.x += bola.vx * dt;
        bola.y += bola.vy * dt;

        bola.vx *= (1-fisica.atrito);
      }
      for (const bola of bolas) {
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
      if(colision){
        for (let i = 0; i < bolas.length; i++) {
          for (let j = i + 1; j < bolas.length; j++) {
            let SelfColisionX = bolas[j].x - bolas[i].x;       
            let SelfColisionY = bolas[j].y - bolas[i].y;
            let distancia = Math.sqrt(SelfColisionX * SelfColisionX + SelfColisionY * SelfColisionY);

            const SomaRaios = bolas[i].raio + bolas[j].raio;
            if (distancia >= SomaRaios) continue;
            
            const sobreposicao = SomaRaios - distancia;
            const massaTotal = bolas[i].massa + bolas[j].massa;
            
            const nx = SelfColisionX / distancia;
            const ny = SelfColisionY / distancia;

            bolas[i].x -= nx * sobreposicao * (bolas[j].massa / massaTotal);
            bolas[i].y -= ny * sobreposicao * (bolas[j].massa / massaTotal);
            bolas[j].x += nx * sobreposicao * (bolas[i].massa / massaTotal);
            bolas[j].y += ny * sobreposicao * (bolas[i].massa / massaTotal);

            const velRelativa = (bolas[j].vx - bolas[i].vx) * nx + (bolas[j].vy - bolas[i].vy) * ny;
            if (velRelativa > 0) return;
            
            const impulso = -(1 + fisica.elasticidade) * velRelativa / (1 / bolas[i].massa + 1 / bolas[j].massa);
            bolas[i].vx -= (impulso / bolas[i].massa) * nx;
            bolas[j].vx += (impulso / bolas[j].massa) * nx;
            bolas[i].vy -= (impulso / bolas[i].massa) * ny;
            bolas[j].vy += (impulso / bolas[j].massa) * ny;
          }
        }
      }
    }

    function desenhar() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      for (const bola of bolas) {
        ctx.beginPath();
        ctx.arc(bola.x, bola.y, bola.raio, 0, Math.PI * 2);
        ctx.fillStyle = bola.cor;
        ctx.fill();
      }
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
      if(lauch){
        for (const bola of bolas) {
          bola.vx = (e.clientX - bola.x) * 3;
          bola.vy = (e.clientY - bola.y) * 3;
        }
      }
    });

    canvas.addEventListener('click', (e) => {
      if (create){
        criarBola(e.clientX, e.clientY);
      }
    });

    document.getElementById('limpar').addEventListener('click', () => {
      bolas.length = 0;
      atualizarContador();
    });

    document.getElementById('lauch').addEventListener('change', (e) => {
      lauch = e.target.checked;
    });

    document.getElementById('create').addEventListener('change', (e) => {
      create = e.target.checked;
    });

    document.getElementById('colision').addEventListener('change', (e) => {
      colision = e.target.checked;
    });
  </script>
</body>
</html>
