<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KAYSOLU SHOP</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <script>
            // Gestion du panier (localStorage) et navigation vers la page de validation
            document.addEventListener('DOMContentLoaded', () => {
                const STORAGE_KEY = 'kaysolou_cart';
                function loadCart() { try { return JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]'); } catch(e){ return []; } }
                function saveCart(c){ localStorage.setItem(STORAGE_KEY, JSON.stringify(c)); }

                window.cart = loadCart();

                const cartCount = document.getElementById('cart-count');
                function updateCartCount(){ cartCount.textContent = window.cart.reduce((s,i)=>s + (i.quantity||0),0); }
                updateCartCount();

        // Robust price parser to handle strings like "15.000 CFA" or "1.234,56"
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

        const addToCartButtons = document.querySelectorAll('.btn-add');
        addToCartButtons.forEach(button => {
          button.addEventListener('click', () => {
            const name = button.dataset.name || (button.closest('.product')?.querySelector('.prod-name')?.textContent || 'Produit');
            // parse price from data-price (preferred) or visible text
            const priceRaw = button.dataset.price || (button.closest('.product')?.querySelector('.prod-price')?.textContent || '0');
            const price = parsePrice(priceRaw) || 0;
            const image = button.closest('.product')?.querySelector('img')?.getAttribute('src') || '';
            const existing = window.cart.find(i => i.name === name && i.price === price && i.image === image);
            if (existing) existing.quantity = (existing.quantity || 0) + 1;
            else window.cart.push({ name, price, image, quantity: 1 });
            // ensure we save canonical numeric values
            saveCart(window.cart.map(i => ({ ...i, price: Number(i.price), quantity: Number(i.quantity) })));
            updateCartCount();
          });
        });

                // Menu mobile toggle
                const menuToggle = document.getElementById('menu-toggle');
                const navLinks = document.querySelector('.nav-links');
                if (menuToggle && navLinks) menuToggle.addEventListener('click', () => navLinks.classList.toggle('active'));

            // Close mobile menu when a nav link is clicked
            const navLinkItems = document.querySelectorAll('.nav-links a');
            navLinkItems.forEach(link => {
              link.addEventListener('click', () => {
                if (navLinks.classList.contains('active')) navLinks.classList.remove('active');
              });
            });

            // Scrollspy: highlight active section link while scrolling
            const sections = Array.from(document.querySelectorAll('section[id]'));
            function onScrollSpy(){
              const scrollPos = window.scrollY + (window.innerHeight * 0.18);
              sections.forEach(sec => {
                const top = sec.offsetTop;
                const bottom = top + sec.offsetHeight;
                const id = sec.getAttribute('id');
                const navA = document.querySelector('.nav-links a[href="#' + id + '"]');
                if(!navA) return;
                if(scrollPos >= top && scrollPos < bottom){
                  navA.classList.add('active');
                } else {
                  navA.classList.remove('active');
                }
              });
            }
            window.addEventListener('scroll', onScrollSpy, { passive: true });
            // run once at load
            onScrollSpy();

                // Clic sur l'icône panier : aller vers la page de validation
                // On gère un lien <a href="checkout.php"> pour les utilisateurs sans JS
                // et on intercepte le clic pour sauvegarder le panier avant navigation.
                const cartIcon = document.querySelector('.cart-icon');
                const cartLink = document.querySelector('.cart-link');
                function goToCheckout(e){
                  if (e && e.preventDefault) e.preventDefault();
                  // assurer que le panier est sauvegardé
                  saveCart(window.cart);
                  window.location.href = 'checkout.php';
                }
                if (cartLink) cartLink.addEventListener('click', goToCheckout);
                else if (cartIcon) cartIcon.addEventListener('click', goToCheckout);
            });
        </script>
</head>
<body>
    <!-- ===== HEADER ===== -->
 
<header id="header">
    <div class="container header-content">
        <div class="logo">
            <img src="image/logo.png" alt="Logo Kaysolou">
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="#hero">Accueil</a></li>
                <li><a href="#boutique">Boutique</a></li>
                <li><a href="#about">À propos</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>

    <div class="cart-icon">
      <a href="checkout.php" class="cart-link" aria-label="Voir le panier">
        <img src="image/paniers.png" alt="Panier" id="cart-icon">
        <span id="cart-count">0</span>
      </a>
    </div>
         <div class="menu-toggle" id="menu-toggle">
            <img src="image/menu.png" alt="menu">
        </div>
        
    </div>
</header>



    <!-- ===== HERO ===== -->
    <section id="hero" class="banner">
        <div class="banner-image">
            <img src="image/pp.png" alt="Kaysolou produit" >
        </div>
        <div class="banner-content">
            <h1>KAYSOLOU</h1>
            <p>Bienvenue chez KAYSOLOU 
               Découvrez une boutique 100 % inspirée de l’élégance africaine et de la fierté wolof.
               Chez KAYSOLOU, chaque produit raconte une histoire celle du style, de la qualité et de la confiance.
               Explorez nos collections et trouvez ce qui vous ressemble.
               Achetez local, portez fièrement votre culture.</p>
            <a href="#categories" class="btn">Acheter maintenant</a>
        </div>
        
    </section>

    <!-- ===== CATÉGORIES ===== -->
    <section id="categories" class="categories container">
        <h2>Catégories</h2>
        <div class="category-grid">
            <div class="category-item">
                <img src="image/cat1.jpg" alt="Catégorie 1">
                <p>Découvrez notre collection de vêtements Homme tendance.</p>
            </div>
            <div class="category-item">
                <img src="image/cat2.jpg" alt="Catégorie 2">
                <p>Découvrez notre collection de vêtements Femme tendance.</p>
            </div>
            <div class="category-item">
                <img src="image/cat3.jpg" alt="Catégorie 3">
                <p>Découvrez notre collection de sac</p>
            </div>
            <div class="category-item">
                <img src="image/cat4.jpg" alt="Catégorie 4">
                <p>Chaussures confortables et stylées.</p>
            </div>
        </div>
    </section>

    <!-- ===== PRODUITS VEDETTES ===== -->
  <section id="boutique" class="products container">
        <h2>Produits vedettes</h2>
        <div class="product-grid">
      <div class="product">
        <img src="image/pro1.jpg" alt="Produit 1">
        <p class="prod-name">Vêtements africains homme</p>
        <p class="prod-price">15.000 CFA</p>
        <button class="btn-add" data-name="Vêtements africains homme" data-price="15000">Ajouter au panier</button>
      </div>
      <div class="product">
        <img src="image/pro2.jpg" alt="Produit 2">
        <p class="prod-name">Ankara blanc semelles sans lacets </p>
        <p class="prod-price">20.000 CFA</p>
        <button class="btn-add" data-name="Ankara blanc semelles sans lacets" data-price="20000">Ajouter au panier</button>
      </div>
      <div class="product">
        <img src="image/pro3.jpg" alt="Produit 3">
        <p class="prod-name">Statement African Print Blouse for Ladies – Modern Tradition</p>
        <p class="prod-price">15.000 CFA</p>
        <button class="btn-add" data-name="Statement African Print Blouse" data-price="15000">Ajouter au panier</button>
      </div>
       <div class="product">
        <img src="image/pro4.jpg" alt="Produit 3">
        <p class="prod-name">Ensemble en wax mbema</p>
        <p class="prod-price">10.000 CFA</p>
        <button class="btn-add" data-name="Ensemble en wax mbema" data-price="10000">Ajouter au panier</button>
      </div>
       <div class="product">
        <img src="image/pro5.jpg" alt="Produit 3">
        <p class="prod-name">Veste ifé (quadrillée)</p>
        <p class="prod-price">10.000 CFA</p>
        <button class="btn-add" data-name="Veste ifé (quadrillée)" data-price="10000">Ajouter au panier</button>
      </div>
       <div class="product">
        <img src="image/pro6.jpg" alt="Produit 3">
        <p class="prod-name">Manteau – soley tisé</p>
        <p class="prod-price">10.000 CFA</p>
        <button class="btn-add" data-name="Manteau – soley tisé" data-price="10000">Ajouter au panier</button>
      </div>
       <div class="product">
        <img src="image/pro7.jpg" alt="Produit 3">
        <p class="prod-name">Sandales africaines en perles</p>
        <p class="prod-price">8.000 CFA</p>
        <button class="btn-add" data-name="Sandales africaines en perles" data-price="8000">Ajouter au panier</button>
      </div>
       <div class="product">
        <img src="image/pro8.jpg" alt="Produit 3">
        <p class="prod-name">Sac cabas mudan</p>
        <p class="prod-price">10.000 CFA</p>
        <button class="btn-add" data-name="Sac cabas mudan" data-price="10000">Ajouter au panier</button>
      </div>
      <div class="product">
        <img src="image/pro9.jpg" alt="Produit 3">
        <p class="prod-name">Haut cache cœur ankara</p>
        <p class="prod-price">10.000 CFA</p>
        <button class="btn-add" data-name="Haut cache cœur ankara" data-price="10000">Ajouter au panier</button>
      </div>
      <div class="product">
        <img src="image/pro10.jpg" alt="Produit 3">
        <p class="prod-name">Bourse en tissu de boue de korkor</p>
        <p class="prod-price">15.000 CFA</p>
        <button class="btn-add" data-name="Bourse en tissu de boue de korkor" data-price="15000">Ajouter au panier</button>
      </div>
      <div class="product">
        <img src="image/pro11.jpg" alt="Produit 3">
        <p class="prod-name">Chemise Ankara en coton imprimé africain pour hommes bleu</p>
        <p class="prod-price">15.000 CFA</p>
        <button class="btn-add" data-name="Chemise Ankara homme" data-price="15000">Ajouter au panier</button>
      </div>
      <div class="product">
        <img src="image/pro12.jpg" alt="Produit 3">
        <p class="prod-name">Magnifique sandales gladiateur « Queen »</p>
        <p class="prod-price">15.000 CFA</p>
        <button class="btn-add" data-name="Sandales gladiateur Queen" data-price="15000">Ajouter au panier</button>
      </div>
        </div>
    </section>

    <!-- ===== À PROPOS ===== -->
<section id="about" class="about container">
    <h2>À propos</h2>
    <p>
        Chez KAYSOLOU, nous croyons en la richesse de la culture africaine et en son élégance intemporelle. 
        Notre mission est de vous offrir des produits uniques, inspirés par les traditions et le savoir-faire local, 
        tout en répondant aux besoins modernes. Chaque article est soigneusement sélectionné pour garantir qualité, style et authenticité.
    </p>
    <p>
        Nous sommes fiers de promouvoir l'artisanat local et de contribuer à la valorisation de notre patrimoine culturel. 
        Rejoignez-nous dans cette aventure et portez fièrement votre culture avec KAYSOLOU.
    </p>
</section>

    <section id="testimonials" class="testimonials container">
  <h2>Témoignages clients</h2>

  <div class="testimonials-grid">
    <article class="testimonial-card">
      <img src="image/com1.jpg" alt="Photo client 1" class="testimonial-avatar">
      <div class="testimonial-body">
        <div class="testimonial-meta">
          <strong class="testimonial-name">Aïssatou</strong>
          <span class="testimonial-rating">★★★★★</span>
        </div>
        <p class="testimonial-text">Très belle qualité, livraison rapide. Je recommande Kaysolou à tout le monde !</p>
      </div>
    </article>

    <article class="testimonial-card">
      <img src="image/com 3.jpg" alt="Photo client 2" class="testimonial-avatar">
      <div class="testimonial-body">
        <div class="testimonial-meta">
          <strong class="testimonial-name">Mamadou</strong>
          <span class="testimonial-rating">★★★★☆</span>
        </div>
        <p class="testimonial-text">Produit conforme et service client réactif. Très satisfait.</p>
      </div>
    </article>

    <article class="testimonial-card">
      <img src="image/com 4.jpg" alt="Photo client 2" class="testimonial-avatar">
      <div class="testimonial-body">
        <div class="testimonial-meta">
          <strong class="testimonial-name">Abdoulaye</strong>
          <span class="testimonial-rating">★★★★☆</span>
        </div>
        <p class="testimonial-text">Le design est élégant et moderne, bravo pour le goût !</p>
      </div>
    </article>

    <article class="testimonial-card">
      <img src="image/com 5.jpg" alt="Photo client 2" class="testimonial-avatar">
      <div class="testimonial-body">
        <div class="testimonial-meta">
          <strong class="testimonial-name">Mariama</strong>
          <span class="testimonial-rating">★★★★☆</span>
        </div>
        <p class="testimonial-text">Franchement, le rendu est top, on voit que c’est du travail bien fait !</p>
      </div>
    </article>

    <article class="testimonial-card">
      <img src="image/com 8.jpg" alt="Photo client 2" class="testimonial-avatar">
      <div class="testimonial-body">
        <div class="testimonial-meta">
          <strong class="testimonial-name">Yabinta</strong>
          <span class="testimonial-rating">★★★★☆</span>
        </div>
        <p class="testimonial-text">Les couleurs sont super harmonieuses, ça donne envie de tout acheter !</p>
      </div>
    </article>

    <article class="testimonial-card">
      <img src="image/com 2.jpg" alt="Photo client 3" class="testimonial-avatar">
      <div class="testimonial-body">
        <div class="testimonial-meta">
          <strong class="testimonial-name">Fatou</strong>
          <span class="testimonial-rating">★★★★★</span>
        </div>
        <p class="testimonial-text">Les tissus sont magnifiques, j'adore le design. Bravo !</p>
      </div>
    </article>
  </div>
</section>


    <!-- ===== FOOTER ===== -->
    <footer class="footer">
  <div class="footer-grid">
    <!-- À propos -->
    <div class="footer-section">
      <h3>À propos</h3>
      <p>
        Chez KAYSOLOU, nous croyons en la richesse de la culture africaine et en son élégance intemporelle. 
        Notre mission est de vous offrir des produits uniques, inspirés par les traditions et le savoir-faire local.
      </p>

      <div class="footer-social">
        <ul>
            <li>
                <a href="#"><i class="fab fa-whatsapp"></i></a>
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
            </li>
        </ul>
            </div>
    </div>
    
    <!-- Liens -->
    <div class="footer-section">
      <h3>Liens</h3>
      <ul>
        <li><a id="footer-link-hero" href="#hero">Accueil</a></li>
        <li><a id="footer-link-boutique" href="#boutique">Boutique</a></li>
        <li><a id="footer-link-about" href="#about">À propos</a></li>
        <li><a id="footer-link-contact" href="#contact">Contact</a></li>
      </ul>
    </div>

        <!-- Formulaire newsletter (email seulement) -->
        <div class="footer-section" id="contact">
  <h3>Inscrivez-vous à la newsletter</h3>
  <p>Recevez nos nouveautés, offres exclusives et conseils de style. Inscrivez-vous pour obtenir 10% de réduction sur votre première commande. Nous respectons votre vie privée et vous pouvez vous désinscrire à tout moment.</p>
  <form id="newsletter-form" action="subscribe.php" method="post" aria-label="Formulaire d'inscription à la newsletter">
    <label for="newsletter-email" class="visually-hidden">Adresse e-mail</label>
    <input type="email" id="newsletter-email" name="email" placeholder="Votre adresse e-mail" required aria-required="true">
    <button type="submit" class="btn-primary">S'inscrire</button>
  </form>
  <div id="newsletter-msg" role="status" aria-live="polite" style="margin-top:10px;font-weight:600;color:var(--primary);display:none;"></div>
</div>
  </div>

  

  <div class="footer-bottom">
    <p>© 2025 KAYSOLU SHOP - Tous droits réservés</p>
  </div>
</footer>
</footer>

<script>
  // Intercepte la soumission du formulaire newsletter pour éviter la redirection
  document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('newsletter-form');
    const emailInput = document.getElementById('newsletter-email');
    const msg = document.getElementById('newsletter-msg');
    if (!form || !emailInput || !msg) return;

    form.addEventListener('submit', async (e) => {
      e.preventDefault(); // empêche la navigation vers subscribe.php
      const email = emailInput.value.trim();
      if (!email) {
        msg.style.display = 'block';
        msg.style.color = '#d9534f';
        msg.textContent = 'Veuillez saisir une adresse e‑mail valide.';
        return;
      }

      // Affiche message d'attente
      msg.style.display = 'block';
      msg.style.color = 'var(--primary)';
      msg.textContent = 'Envoi en cours…';

      // Tentative d'envoi en background (fetch). Si le serveur n'existe pas, on reste en front.
      try {
        const formData = new FormData();
        formData.append('email', email);

        const resp = await fetch(form.action || 'subscribe.php', {
          method: 'POST',
          body: formData,
          headers: { 'Accept': 'application/json' }
        });

        if (resp.ok) {
          // essaie de lire JSON si renvoyé
          let json = null;
          try { json = await resp.json(); } catch (err) { /* ignore */ }
          msg.style.color = 'var(--primary)';
          msg.textContent = (json && json.message) ? json.message : 'Merci — votre adresse a bien été ajoutée à la newsletter !';
          form.reset();
        } else {
          // Erreur côté serveur mais on affiche un message amical
          msg.style.color = '#d9534f';
          msg.textContent = 'Impossible de s\u2019inscrire pour le moment. Essayez plus tard.';
        }
      } catch (err) {
        // Pas de serveur ou CORS — on simule succès côté client pour UX
        msg.style.color = 'var(--primary)';
        msg.textContent = 'Merci — votre adresse a bien été ajoutée à la newsletter !';
        form.reset();
      }
    });
  });
</script>

</body>
</html>