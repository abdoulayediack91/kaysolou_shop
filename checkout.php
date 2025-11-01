<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Validation de la commande - KAYSOLU</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="header-simple">
    <div class="container header-content">
  <div class="logo"><a href="index.php"><img src="image/logo.png" alt="Logo"></a></div>
  <div><a href="index.php" class="btn">Retour à la boutique</a></div>
    </div>
  </header>

  <main class="container checkout">
    <h1>Validation de la commande</h1>

    <section class="checkout-items" id="checkout-items">
      <!-- Les articles seront rendus ici -->
    </section>

    <div class="checkout-summary">
      <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
        <div class="checkout-total">Total : <span id="checkout-total">0</span> CFA</div>
        <button id="clear-cart-btn" class="btn">Vider le panier</button>
      </div>
    </div>

    <section class="checkout-form">
      <h2>Informations client</h2>
      <form id="order-form">
        <input type="text" id="client-name" placeholder="Votre nom complet" required>
        <input type="tel" id="client-phone" placeholder="Téléphone" required>
        <input type="text" id="client-address" placeholder="Adresse de livraison" required>
        <button type="submit" class="btn-primary">Confirmer la commande</button>
      </form>
    </section>
  </main>

  <!-- Modal / overlay de confirmation de commande -->
  <div id="order-confirm" class="order-confirm" aria-hidden="true">
    <div class="order-confirm-box">
      <h2>Commande soumise ✅</h2>
      <p>Merci — votre commande a bien été envoyée. Voici le récapitulatif :</p>
      <pre id="order-confirm-msg" class="order-confirm-msg" style="white-space: pre-wrap;">Résumé...</pre>
      <div class="order-confirm-actions">
        <button id="confirm-back" class="btn">Retour à la boutique</button>
      </div>
    </div>
  </div>

  <script>
    // Rendu et logique de la page de validation
    document.addEventListener('DOMContentLoaded', () => {
      const STORAGE_KEY = 'kaysolou_cart';
      // parsePrice: convert formatted strings like "15.000" or "1.234,56" into numbers
      function parsePrice(priceRaw){
        if (priceRaw === null || priceRaw === undefined) return 0;
        if (typeof priceRaw === 'number') return priceRaw;
        let s = String(priceRaw || '').trim();
        s = s.replace(/[^0-9.,-]/g, '');
        if (!s) return 0;
        if (s.indexOf('.') > -1 && s.indexOf(',') > -1) {
          if (s.lastIndexOf(',') > s.lastIndexOf('.')) {
            s = s.replace(/\./g, '').replace(',', '.');
          } else {
            s = s.replace(/,/g, '');
          }
        } else if (s.indexOf('.') > -1) {
          const parts = s.split('.');
          if (parts.length > 2) s = s.replace(/\./g, '');
          else if (parts[1].length === 3) s = parts.join('');
        } else if (s.indexOf(',') > -1) {
          const parts = s.split(',');
          if (parts.length > 2) s = s.replace(/,/g, '');
          else if (parts[1].length === 3) s = parts.join('');
          else s = s.replace(',', '.');
        }
        const n = Number(s);
        return isNaN(n) ? 0 : n;
      }

      function formatPrice(value){
        try {
          return new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 0 }).format(Number(value || 0));
        } catch(e){
          return String(Math.round(Number(value || 0)));
        }
      }

      function loadCart() {
        try {
          const raw = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
          if (!Array.isArray(raw)) return [];
          // Normalize stored items: ensure numeric price and quantity
          return raw.map(item => ({
            ...item,
            price: parsePrice(item.price),
            quantity: Number(item.quantity || 0)
          }));
        } catch (e) { return []; }
      }
      function saveCart(cart) { localStorage.setItem(STORAGE_KEY, JSON.stringify(cart)); }

      let cart = loadCart();

      const container = document.getElementById('checkout-items');
      const totalEl = document.getElementById('checkout-total');

      function render() {
        container.innerHTML = '';
        if (!cart || cart.length === 0) {
          container.innerHTML = '<p>Votre panier est vide. <a href="index.php">Retour à la boutique</a></p>';
          totalEl.textContent = '0';
          return;
        }
        let total = 0;
        cart.forEach((item, idx) => {
          const itemPrice = parsePrice(item.price);
          const qty = Number(item.quantity || 0);
          total += (itemPrice) * (qty);
          const el = document.createElement('div');
          el.className = 'checkout-item';
          el.innerHTML = `
            <img src="${item.image || ''}" alt="${item.name}" />
            <div class="checkout-item-info">
              <div class="checkout-item-name">${item.name}</div>
              <div class="checkout-item-price">${formatPrice(itemPrice)} CFA</div>
              <div class="checkout-item-qty">Quantité: 
                <button class="qty-btn" data-idx="${idx}" data-op="-">-</button>
                <span class="qty-val">${qty}</span>
                <button class="qty-btn" data-idx="${idx}" data-op="+">+</button>
              </div>
            </div>
            <div class="checkout-item-subtotal">${formatPrice(itemPrice * qty)} CFA</div>
          `;
          container.appendChild(el);
        });
        totalEl.textContent = formatPrice(total);
      }

      container.addEventListener('click', (e) => {
        const btn = e.target.closest('.qty-btn');
        if (!btn) return;
        const idx = +btn.dataset.idx;
        const op = btn.dataset.op;
        if (op === '+') cart[idx].quantity = (cart[idx].quantity || 0) + 1;
        else if (op === '-') {
          if (cart[idx].quantity > 1) cart[idx].quantity -= 1;
          else cart.splice(idx,1);
        }
        saveCart(cart);
        render();
      });

      // Form submit -> envoi au serveur (submit_order.php) puis affichage confirmation
      document.getElementById('order-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!cart || cart.length === 0) { alert('Votre panier est vide.'); return; }
        const name = document.getElementById('client-name').value.trim();
        const phone = document.getElementById('client-phone').value.trim();
        const address = document.getElementById('client-address').value.trim();
        if (!name || !phone || !address) { alert('Veuillez remplir tous les champs.'); return; }

        const payload = {
          name,
          phone,
          address,
          cart
        };

        // Indicateur minimal de chargement
        const submitBtn = document.querySelector('#order-form button[type="submit"]');
        const origText = submitBtn ? submitBtn.textContent : null;
        if (submitBtn) submitBtn.textContent = 'Envoi en cours...';

        try {
          const resp = await fetch('submit_order.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify(payload)
          });
          const json = await resp.json();
          if (!resp.ok || !json.success) {
            alert(json && json.message ? json.message : 'Erreur lors de l\'enregistrement de la commande.');
            if (submitBtn && origText) submitBtn.textContent = origText;
            return;
          }

          // Résumé côté client
          let summary = `Commande #${json.order_id} pour ${name}\nTéléphone: ${phone}\nAdresse: ${address}\n\nArticles:\n`;
          cart.forEach(i => summary += `${i.quantity} x ${i.name} — ${i.price} CFA\n`);
          summary += `\nTotal: ${cart.reduce((s,i)=>s + (i.price*i.quantity),0)} CFA`;

          const confirmOverlay = document.getElementById('order-confirm');
          const confirmMsgPre = document.getElementById('order-confirm-msg');
          if (confirmMsgPre && confirmOverlay) {
            confirmMsgPre.textContent = summary;
            confirmOverlay.classList.add('active');
            confirmOverlay.setAttribute('aria-hidden', 'false');
          } else {
            alert(summary);
          }

          // Effacer le panier seulement après confirmation serveur
          cart = [];
          saveCart(cart);

          const backBtn = document.getElementById('confirm-back');
          if (backBtn) {
            backBtn.addEventListener('click', () => {
              window.location.href = 'index.php';
            });
          }

        } catch (err) {
          alert('Erreur réseau ou serveur. Réessayez plus tard.');
          console.error(err);
        } finally {
          if (submitBtn && origText) submitBtn.textContent = origText;
        }
      });

      // Clear cart button (empty cart without submitting)
      const clearCartBtn = document.getElementById('clear-cart-btn');
      if (clearCartBtn) {
        clearCartBtn.addEventListener('click', () => {
          if (!cart || cart.length === 0) return; // nothing to do
          if (!confirm('Voulez-vous vraiment vider le panier ?')) return;
          cart = [];
          saveCart(cart);
          render();
        });
      }

      render();
    });
  </script>
</body>
</html>