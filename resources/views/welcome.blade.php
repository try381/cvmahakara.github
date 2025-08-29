<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ELEVAT - Zenith Speaker</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: #e0f0ff;
      font-family: 'Arial', sans-serif;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    .container {
      background: #0e0e0e;
      width: 100%;
      max-width: 1100px;
      border-radius: 20px;
      padding: 20px;
      color: white;
      overflow: hidden;
    }

    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }

    .top-bar h1 {
      font-size: 28px;
      font-weight: bold;
      letter-spacing: 2px;
    }

    .preorder-btn {
      background: none;
      border: 1px solid #aaa;
      padding: 8px 16px;
      border-radius: 20px;
      color: white;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .preorder-btn:hover {
      background: #00ffff22;
      border-color: cyan;
    }

    .content {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      margin-top: 30px;
      gap: 20px;
    }

    .product {
      position: relative;
      flex: 1 1 300px;
      max-width: 350px;
      height: 350px;
      margin: auto;
    }

    .ball {
      width: 100%;
      height: 100%;
      background: radial-gradient(circle, #222, #111);
      border-radius: 50%;
      position: relative;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .ball::before {
      content: '';
      position: absolute;
      width: 80%;
      height: 4px;
      background: cyan;
      box-shadow: 0 0 20px cyan;
    }

    .play {
      position: absolute;
      font-size: 60px;
      color: rgba(255,255,255,0.5);
      cursor: pointer;
    }

    .rock {
      position: absolute;
      width: 60px;
      height: 40px;
      background: gray;
      border-radius: 10px;
      filter: brightness(0.7);
      transform: rotate(20deg);
    }

    .info {
      flex: 1 1 300px;
      max-width: 500px;
    }

    .info h3 {
      font-size: 15px;
      margin-top: 20px;
      text-transform: uppercase;
      color: #aaa;
    }

    .info p {
      font-size: 14px;
      margin-top: 6px;
      color: #ccc;
      line-height: 1.5;
    }

    .footer {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      margin-top: 30px;
      gap: 10px;
    }

    .footer .left {
      font-size: 14px;
      color: #aaa;
    }

    .footer .right {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    .footer .right button {
      background: none;
      border: 1px solid #444;
      padding: 6px 12px;
      border-radius: 10px;
      color: white;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .footer .right button:hover {
      background-color: #00ffff22;
      border-color: cyan;
    }

    /* Responsive tweaks */
    @media (max-width: 768px) {
      .top-bar {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }

      .content {
        flex-direction: column;
        align-items: center;
      }

      .info {
        max-width: 100%;
      }

      .product {
        max-width: 100%;
        height: auto;
        aspect-ratio: 1 / 1;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <div class="top-bar">
    <h1><span style="color: #fff">ELE</span><span style="color: #aaa">VAT</span></h1>
    <button class="preorder-btn">PRE-ORDER ⚙</button>
  </div>

  <div class="content">
    <div class="product">
      <div class="ball">
        <div class="play">▶</div>
      </div>
      <div class="rock" style="top: -30px; left: -40px;" id="rock1"></div>
      <div class="rock" style="top: 20px; right: -30px;" id="rock2"></div>
      <div class="rock" style="bottom: -30px; left: 10px;" id="rock3"></div>
      <div class="rock" style="bottom: -40px; right: 20px;" id="rock4"></div>
    </div>

    <div class="info">
      <h3>Advanced Technology</h3>
      <p>Leverage the latest in audio technology with our state-of-the-art features and functionalities.</p>

      <h3>Futuristic Design</h3>
      <p>Step into the future with our sleek, minimalist design that fits seamlessly into any environment.</p>
    </div>
  </div>

  <div class="footer">
    <div class="left">UNMATCHED SOUND QUALITY</div>
    <div class="right">
      <button>Home</button>
      <button>About</button>
      <button>Shop</button>
      <button>FAQ</button>
    </div>
  </div>
</div>

<script>
  function animateRock(id) {
    const rock = document.getElementById(id);
    let angle = Math.random() * Math.PI * 2;
    setInterval(() => {
      const x = Math.sin(angle) * 10;
      const y = Math.cos(angle) * 10;
      rock.style.transform = translate(${x}px, ${y}px) rotate(20deg);
      angle += 0.03 + Math.random() * 0.02;
    }, 30);
  }

  ["rock1", "rock2", "rock3", "rock4"].forEach(animateRock);
</script>

</body>
</html>