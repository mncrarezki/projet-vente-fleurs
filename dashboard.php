<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Flora</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- 
    - favicon
  -->
  <link rel="shortcut icon" href="./images/favicon.PNG" type="image/svg+xml">

  <!-- 
    - custom css link
  -->
  <link rel="stylesheet" href="./assets/css/main.css">
  <link rel="stylesheet" href="./assets/css/home.css">

  <!-- 
    - google font link
  -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&family=Roboto:wght@400;500;700&display=swap"
    rel="stylesheet">
</head>

<body id="top">

  <!-- 
    - #HEADER
  -->

  <header class="header" data-header>


    <div class="nav-wrapper">
      <div class="container">

        <h1 class="h1">
          <a href="./index.html" class="logo">Flo<span class="span">ra</span></a>
        </h1>

        <button class="nav-open-btn" aria-label="Open Menu" data-nav-open-btn>
          <ion-icon name="menu-outline"></ion-icon>
        </button>

        <nav class="navbar" data-navbar>

          <button class="nav-close-btn" aria-label="Close Menu" data-nav-close-btn>
            <ion-icon name="close-outline"></ion-icon>
          </button>

          <ul class="navbar-list">

            <li>
              <a href="dashboard.php" class="navbar-link">Accueil</a>
            </li>

            <li>
              <a href="#catalogue" class="navbar-link">Catalogue</a>
            </li>

           
<li>
  
              <a href="#contact" class="navbar-link">Contactez-nous</a>
            </li>
<li>
  
              <a href="logout.php" class="navbar-link">Déconnexion</a>
            </li>
           

          </ul>

        </nav>

        <div class="header-action">

        


          <button class="header-action-btn" aria-label="Open whishlist" data-panel-btn="whishlist">
          <ion-icon name="cash-outline"></ion-icon>


            <data class="btn-badge" value="3">03</data>
          </button>

          <button class="header-action-btn" aria-label="Open shopping cart" data-panel-btn="cart">
            <ion-icon name="basket-outline"></ion-icon>

            <data class="btn-badge" value="2">02</data>
          </button>
  <div class="search-wrapper" data-search-wrapper>

  <!-- Search button -->
        <div class="search-wrapper" data-search-wrapper>
          <button class="header-action-btn" aria-label="Toggle search" data-search-btn>
            <img src="./images/favicon.PNG" alt="Search Icon" width="40" height="40">
          </button>
        </div> 


</div>
        </div>

      </div>
    </div>

  </header>





  <!-- 
    - #ASIDE
  -->

  <aside class="aside ">

    <div class="side-panel" data-side-panel="whishlist">

      <button class="panel-close-btn" aria-label="Close whishlist" data-panel-btn="whishlist">
        <ion-icon name="close-outline"></ion-icon>
      </button>


      <div class="subtotal">
        <p class="subtotal-text">Totale:</p>

        <data class="subtotal-value" value="215.14">$215.14</data>
      </div>
<a  class="panel-btn" onclick="payer()">Payer</a>


    </div>

    <div class="side-panel" data-side-panel="cart">

      <button class="panel-close-btn" aria-label="Close cart" data-panel-btn="cart">
        <ion-icon name="close-outline"></ion-icon>
      </button>

      <ul class="panel-list" id="wishlist">

        <li class="panel-item">
          <a  class="panel-card">

            <figure class="item-banner">
              <img src="./assets/images/product-small-1.jpg" width="46" height="46" loading="lazy"
                alt="Bright Side Vegetarian">
            </figure>

            <div>
              <p class="item-title">Bright Side Vegetarian</p>

              <span class="item-value">$20.15x1</span>
            </div>

            <button class="item-close-btn" aria-label="Remove item">
              <ion-icon name="close-outline"></ion-icon>
            </button>

          </a>
        </li>

        <li class="panel-item">
          <a  class="panel-card">

            <figure class="item-banner">
              <img src="./assets/images/product-small-2.jpg" width="46" height="46" loading="lazy" alt="Eco Vegetable">
            </figure>

            <div>
              <p class="item-title">Eco Vegetable</p>

              <span class="item-value">$13.25x2</span>
            </div>

            <button class="item-close-btn" aria-label="Remove item">
              <ion-icon name="close-outline"></ion-icon>
            </button>

          </a>
        </li>

      </ul>

      

  </aside>





  <main>
    <article>

      <!-- 
        - #HERO
      -->

      <section class="hero"> 
        <div class="container">

          <div class="hero-content">

            <p class="hero-subtitle">-25 % sur tous les produits.</p>

            <h2 class="h1 hero-title">
            Atelier <span class="span">Flora</span>
             Bouquets & <span class="span">Fleurs.</span>
            </h2>

            <p class="hero-text">
             Nous vous accompagnons dans tous les moments de votre vie avec des créations uniques, fraîches et de saison. Livraison rapide, qualité garantie, et un service client aux petits soins — pour faire fleurir vos émotions, chaque jour.
            </p>

            <a href="#catalogue" class="btn btn-primary">
              <span class="span">Commandez maintenant</span>

              <ion-icon name="chevron-forward" aria-hidden="true"></ion-icon>
            </a>

          </div>

         <img src="./assets/images/hero-banner.PNG" width="100" height="600" loading="lazy" class="w-100">


        </div>
      </section>





      <!-- 
        - #SERVICE
      -->

  <section id="catalogue" class="section product" 
  style="
   background-image: url('./images/deco.PNG'), url('./images/deco2.PNG');

    background-color: #f8f8f8;
    background-repeat: no-repeat, no-repeat;
    background-position: left bottom, right top;
    background-size: 40%, 20%;
    padding: 60px 0;
  ">

  <div class="container">

    <p class="section-subtitle" style="text-align: center; font-style: italic; font-size: 1.2rem;">-- Nos Fleurs Naturelles --</p>

    <h2 class="h2 section-title" style="text-align: center; font-size: 2.5rem; margin-bottom: 40px;">
      Voir notre collection de fleurs écoresponsables.
    </h2>

    <ul class="filter-list" style="display: flex; justify-content: center; gap: 40px; list-style: none; padding: 0;">

      <li>
        <a href="bouquet.html" class="filter-btn active" style="text-align: center; text-decoration: none; color: inherit;">
          <i class="fas fa-spa default" style="font-size: 2rem;"></i>
          <i class="fas fa-spa color" style="font-size: 2rem; display: none;"></i>
          <p class="filter-text" style="margin-top: 10px;">Bouquets</p>
        </a>
      </li>

      <li>
        <a href="plantes.html" class="filter-btn active" style="text-align: center; text-decoration: none; color: inherit;">
          <i class="fas fa-leaf default" style="font-size: 2rem;"></i>
          <i class="fas fa-leaf color" style="font-size: 2rem; display: none;"></i>
          <p class="filter-text" style="margin-top: 10px;">Plantes décoratives</p>
        </a>
      </li>

    </ul>

  </div>
</section>


      <!-- 
        - #CTA
      -->

      <section class="cta">
        <div class="container">

          <p class="section-subtitle">Offre d'Été</p>

          <h2 class="h2 section-title">Jusqu’à -50% sur tous nos produits !</h2>

        <p class="cta-text">
  Sublimez vos moments d’exception  &#128112;&#8205;&#9792;&#65039; mariages,<br> &#127891; soutenances, et autres grandes occasions.
</p>


          <a  class="btn btn-primary">
            <span>Profitez-en avant le 31 août</span>

          </a>

        </div>
      </section>





      <!-- 
        - #TOP PRODUCT
      -->

      <section class="section top-product">
        <div class="container">

            <p class="section-subtitle"> -- Nos Fleurs Naturelles --</p>

          <h2 class="h2 section-title">Explorez nos compositions florales écoresponsables pensées pour sublimer chaque instant.</h2>

          <ul class="top-product-list grid-list">

            <li class="top-product-item">
              <div class="product-card top-product-card">

                <figure class="card-banner">
                  <img src="./assets/images/top-product-1.PNG" width="100" height="100" loading="lazy"
                    alt="Fresh Orangey">
                </figure>

                <div class="card-content">

                  <div class="rating-wrapper">
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                  </div>

                  <h3 class="h4 card-title">
                    <a >éclat d'aurore</a>
                  </h3>

                  <div class="price-wrapper">
                    <del class="del">$90.00</del>

                    <data class="price" value="85.00">$45.00</data>
                  </div>

                 <button class="btn btn-primary"
        onclick="ajouterWishlist('aurore', 45.00, './assets/images/top-product-1.PNG')">
  Ajouter au panier
</button>


                </div>

              </div>
            </li>

            <li class="top-product-item">
              <div class="product-card top-product-card">

                <figure class="card-banner">
                  <img src="./assets/images/top-product-2.PNG" width="100" height="100" loading="lazy" alt="key Lime">

                
                </figure>

                <div class="card-content">

                  <div class="rating-wrapper">
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                  </div>

                  <h3 class="h4 card-title">
                    <a >Ivresse d’Iris</a>
                  </h3>

                  <div class="price-wrapper">
                    <del class="del">$90.00</del>

                    <data class="price" value="85.00">$45.00</data>
                  </div>

                    <button class="btn btn-primary"
        onclick="ajouterWishlist('iris', 45.00,'./assets/images/top-product-2.PNG' )">
  Ajouter au panier
</button>

                </div>

              </div>
            </li>

            <li class="top-product-item">
              <div class="product-card top-product-card">

                <figure class="card-banner">
                  <img src="./assets/images/top-product-3.PNG" width="100" height="100" loading="lazy"
                    alt="Fresh Watermelon">

                 
                </figure>

                <div class="card-content">

                  <div class="rating-wrapper">
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                  </div>

                  <h3 class="h4 card-title">
                    <a >Élixir de Grâce</a>
                  </h3>

                  <div class="price-wrapper">
                    <del class="del">$90.00</del>

                    <data class="price" value="85.00">$45.00</data>
                  </div>

                   <button class="btn btn-primary"
        onclick="ajouterWishlist('grace', 45.00,'./assets/images/top-product-3.PNG' )">
  Ajouter au panier
</button>

                </div>

              </div>
            </li>

            <li class="top-product-item">
              <div class="product-card top-product-card">

                <figure class="card-banner">
                  <img src="./assets/images/top-product-4.PNG" width="100" height="100" loading="lazy" alt="Stobery">

                </figure>

                <div class="card-content">

                  <div class="rating-wrapper">
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                  </div>

                  <h3 class="h4 card-title">
                    <a >Douce Insolente</a>
                  </h3>

                  <div class="price-wrapper">
                    <del class="del">$90.00</del>

                    <data class="price" value="85.00">$45.00</data>
                  </div>

                    <button class="btn btn-primary"
        onclick="ajouterWishlist('douce', 45.00, './assets/images/top-product-4.PNG')">
  Ajouter au panier
</button>

                </div>

              </div>
            </li>

            <li class="top-product-item">
              <div class="product-card top-product-card">

                <figure class="card-banner">
                  <img src="./assets/images/top-product-5.PNG" width="100" height="100" loading="lazy"
                    alt="Pomagranate Fruit">

                 
                </figure>

                <div class="card-content">

                  <div class="rating-wrapper">
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                  </div>

                  <h3 class="h4 card-title">
                    <a >Fleur de Lune</a>
                  </h3>

                  <div class="price-wrapper">
                    <del class="del">$75.00</del>

                    <data class="price" value="85.00">$35.00</data>
                  </div>

                   <button class="btn btn-primary"
        onclick="ajouterWishlist('lune', 35.00,'./assets/images/top-product-5.PNG' )">
  Ajouter au panier
</button>

                </div>

              </div>
            </li>

            <li class="top-product-item">
              <div class="product-card top-product-card">

                <figure class="card-banner">
                  <img src="./assets/images/top-product-6.PNG" width="100" height="100" loading="lazy"
                    alt="Lens Results Broccoli">

                 
                </figure>

                <div class="card-content">

                  <div class="rating-wrapper">
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                  </div>

                  <h3 class="h4 card-title">
                    <a >Reine Silencieuse</a>
                  </h3>

                  <div class="price-wrapper">
                    <del class="del">$85.00</del>

                    <data class="price" value="85.00">$40.00</data>
                  </div>

                  <button class="btn btn-primary"
        onclick="ajouterWishlist('reine', 40.00,'./assets/images/top-product-6.PNG' )">
  Ajouter au panier
</button>

                </div>

              </div>
            </li>

            <li class="top-product-item">
              <div class="product-card top-product-card">

                <figure class="card-banner">
                  <img src="./assets/images/55.png" width="100" height="100" loading="lazy"
                    alt="Lens Results Spinach">

                  
                </figure>

                <div class="card-content">

                  <div class="rating-wrapper">
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                  </div>

                  <h3 class="h4 card-title">
                    <a >Larmes de Rose</a>
                  </h3>

                  <div class="price-wrapper">
                    <del class="del">$85.00</del>

                    <data class="price" value="85.00">$70.00</data>
                  </div>

                  <button class="btn btn-primary"
        onclick="ajouterWishlist('Rose', 70.00,'./assets/images/55.png' )">
  Ajouter au panier
</button>

                </div>

              </div>
            </li>

            <li class="top-product-item">
              <div class="product-card top-product-card">

                <figure class="card-banner">
                  <img src="./assets/images/top-product-8.PNG" width="100" height="100" loading="lazy"
                    alt="Lorigun Artificial">

                </figure>

                <div class="card-content">

                  <div class="rating-wrapper">
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                  </div>

                  <h3 class="h4 card-title">
                    <a >Muse Florale</a>
                  </h3>

                  <div class="price-wrapper">
                    <del class="del">$40.00</del>

                    <data class="price" value="85.00">$20.00</data>
                  </div>

                   <button class="btn btn-primary"
        onclick="ajouterWishlist('muse', 20.00,'./assets/images/top-product-8.PNG')">
  Ajouter au panier
</button>

                </div>

              </div>
            </li>

            <li class="top-product-item">
              <div class="product-card top-product-card">

                <figure class="card-banner">
                  <img src="./assets/images/top-product-9.PNG" width="100" height="100" loading="lazy"
                    alt="Leaf lettuce">

            
                </figure>

                <div class="card-content">

                  <div class="rating-wrapper">
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                  </div>

                  <h3 class="h4 card-title">
                    <a >Émeraude Sauvage</a>
                  </h3>

                  <div class="price-wrapper">
                    <del class="del">$100.00</del>

                    <data class="price" value="85.00">$50.00</data>
                  </div>

                   <button class="btn btn-primary"
        onclick="ajouterWishlist('emraude', 50.00,'./assets/images/top-product-9.PNG')">
  Ajouter au panier
</button>

                </div>

              </div>
            </li>

          </ul>

        </div>
      </section>





      <!-- 
        - #PARTNER
      -->

      <section class="section partner"
       style="
    background-image: url('./images/deco1.PNG');
   
    background-repeat: no-repeat;
    background-position: right bottom;
    background-size: 50%;
    padding: 60px 0;
    color: #333;
  ">>
        <div class="container">

          <p class="section-subtitle"> -- Fleurs Biologiques--</p>

          <h2 class="h2 section-title">Partenaires de Confiance</h2>

          <ul class="has-scrollbar">

          

            <li class="partner-item">
              <figure class="partner-logo">
                <img src="./assets/images/partner-2.png" width="132" height="134" loading="lazy" alt="Partner logo">
              </figure>
            </li>

            <li class="partner-item">
              <figure class="partner-logo">
                <img src="./assets/images/partner-3.png" width="132" height="134" loading="lazy" alt="Partner logo">
              </figure>
            </li>

            <li class="partner-item">
              <figure class="partner-logo">
                <img src="./assets/images/partner-4.png" width="132" height="134" loading="lazy" alt="Partner logo">
              </figure>
            </li>

            <li class="partner-item">
              <figure class="partner-logo">
                <img src="./assets/images/partner-5.png" width="132" height="134" loading="lazy" alt="Partner logo">
              </figure>
            </li>

            <li class="partner-item">
              <figure class="partner-logo">
                <img src="./assets/images/partner-5.png" width="132" height="134" loading="lazy" alt="Partner logo">
              </figure>
            </li>

          </ul>

        </div>
      </section>


      <!-- 
        - #TESTIMONIALS
      -->

      <section class="section testimonials">
        <div class="container">

          <p class="section-subtitle"> -- Quelques témoignages --</p>

          <h2 class="h2 section-title">Retours de nos clients</h2>

          <ul class="has-scrollbar">

            <li class="testi-item">
              <div class="testi-card">

                <div class="card-header">

                  <img src="./assets/images/quote-left.png" width="25" height="25" aria-hidden="true" alt="">

                  <img src="./assets/images/testimonial-1.JPG" width="90" height="90" loading="lazy"
                    alt="Willow Peralta" class="card-avatar">

                  <img src="./assets/images/quote-right.png" width="25" height="25" aria-hidden="true" alt="">

                </div>

                <div class="rating-wrapper">
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                </div>

                <blockquote class="card-text">
          "Les fleurs étaient magnifiques et ont duré longtemps ! Je recommande vivement Flora."
                </blockquote>

               

                <p class="card-subtitle">- Amel K.</p>

              </div>
            </li>

            <li class="testi-item">
              <div class="testi-card">

                <div class="card-header">

                  <img src="./assets/images/quote-left.png" width="25" height="25" aria-hidden="true" alt="">

                  <img src="./assets/images/testimonial-2.jpg" width="90" height="90" loading="lazy"
                    alt="Pamelia Hamrick" class="card-avatar">

                  <img src="./assets/images/quote-right.png" width="25" height="25" aria-hidden="true" alt="">

                </div>

                <div class="rating-wrapper">
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                </div>

                <blockquote class="card-text">
             "Un service impeccable et des bouquets à couper le souffle. Merci !"
                </blockquote>
                <p class="card-subtitle">- Karim B.</p>

              </div>
            </li>

            <li class="testi-item">
              <div class="testi-card">

                <div class="card-header">

                  <img src="./assets/images/quote-left.png" width="25" height="25" aria-hidden="true" alt="">

                  <img src="./assets/images/testimonial-3.JPG" width="90" height="90" loading="lazy"
                    alt="Novella Gerber" class="card-avatar">

                  <img src="./assets/images/quote-right.png" width="25" height="25" aria-hidden="true" alt="">

                </div>

                <div class="rating-wrapper">
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                </div>

                <blockquote class="card-text">
                 "Livraison rapide et fleurs encore plus belles qu'en photo. Je reviendrai !"
                </blockquote>
                <p class="card-subtitle">- Leila M.</p>
              </div>
            </li>
          </ul>

        </div>
      </section>





      <!-- 
        - #NEWSLETTER
      -->

      <section class="section newsletter">
  <div class="container">
    <div class="newsletter-card" style="
      background-image: url('./images/deco3.PNG');
      background-repeat: no-repeat;
      background-position: left calc(100% + 55px);
      background-size: 30%;
      padding: 60px 0;
      color: #333;
    ">
      <p class="section-subtitle">— Abonnez-vous à notre newsletter —</p>

      <h2 class="h2 section-title">
        Inscrivez-vous à la newsletter et recevez 
        <span class="span">Vous serez notifié dès qu’une nouveauté apparaîtra</span>
      </h2>

      <form class="newsletter-form" method="POST" action="#">
        <input 
          type="email" 
          name="email" 
          placeholder="Adresse email" 
          required 
          class="input-email"
        >

        <button type="submit" class="btn btn-primary">
          <span>Enregistrer</span>
          <ion-icon name="chevron-forward" aria-hidden="true"></ion-icon>
        </button>
      </form>
    </div>
  </div>
</section>


  <!-- 
    - #FOOTER
  -->

  <footer class="footer">

    <div class="footer-top">
      <div class="container">

        <div class="footer-brand">

          <a href="./index.html" class="logo">Flo<span class="span">ra</span></a>

          <p class="footer-text">
            Chez Flora nous croyons que chaque fleur raconte une histoire. 
          </p>

          <ul class="social-list">

            <li>
              <a href="#" class="social-link">
                <ion-icon name="logo-facebook"></ion-icon>
              </a>
            </li>

            <li>
              <a href="#" class="social-link">
                <ion-icon name="logo-twitter"></ion-icon>
              </a>
            </li>

            <li>
              <a href="#" class="social-link">
                <ion-icon name="logo-skype"></ion-icon>
              </a>
            </li>

        

          </ul>

        </div>

        <ul class="footer-list">

       

          <li>
            <a href="./shop.html" class="footer-link">Commandez maintenant</a>
          </li>

        

          <li>
            <a href="./shop.html" class="footer-link">produits</a>
          </li>

          <li>
            <a id="contact" class="footer-link">Contactez-Nous</a>
          </li>

        </ul>

        <ul class="footer-list">

          <li>
            <p class="footer-list-title">Contactez-Nous </p>
          </li>

          <li class="footer-item">
            <div class="contact-icon">
              <ion-icon name="location-outline"></ion-icon>
            </div>

            <address class="contact-link">
              Avenue Larbi Ben M'Hidi, Tizi Ouzou, Algérie
            </address>
          </li>

          <li class="footer-item">
            <div class="contact-icon">
              <ion-icon name="call-outline"></ion-icon>
            </div>

            <a href="tel:+1800123456789" class="contact-link">+213 502533320</a>
          </li>

          <li class="footer-item">
            <div class="contact-icon">
              <ion-icon name="mail-outline"></ion-icon>
            </div>

            <a href="mailto:flora@help.com" class="contact-link">Flora@help.com</a>
          </li>

        </ul>

        <div class="footer-list">

          <p class="footer-list-title">Newsletter</p>

          <p class="newsletter-text">
            Vous serez notifié dès qu’une nouveauté apparaîtra.
          </p>

          <form action="" class="footer-form">
            <input type="email" name="email" placeholder="Adresse Email *" required class="footer-input">

            <button type="submit" class="footer-form-btn" aria-label="Submit">
              <ion-icon name="mail-outline"></ion-icon>
            </button>
          </form>

        </div>

      </div>
    </div>

    <div class="footer-bottom">
      <div class="container">

        <p class="copyright">
          &copy; 2025 <a href="#" class="copyright-link">Flora</a>. All Rights Reserved.
        </p>

        <ul class="footer-bottom-list">

          <li>
            <a href="#" class="footer-bottom-link">Termes et conditions</a>
          </li>

          <li>
            <a href="#" class="footer-bottom-link"> Politique de confidentialité</a>
          </li>

        </ul>

      </div>
    </div>

  </footer>





  <!-- 
    - #BACK TO TOP
  -->

  <a href="#top" class="back-to-top" aria-label="Back to Top" data-back-top-btn>
    <ion-icon name="arrow-up-outline"></ion-icon>
  </a>





  <!-- 
    - custom js link
  -->
  <script src="./assets/js/script.js"></script>

  <!-- 
    - ionicon link
  -->
  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
  <script>
function ajouterWishlist(nom, prix, image) {
  // Envoi vers PHP
  fetch('ajouter_wishlist.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      nom: nom,
      prix: prix,
      image: image
    })
  })
  .then(res => res.json())
  .then(data => {
    alert(data.message);

    // En option : afficher l'article dans le aside dynamiquement
    const panelList = document.querySelector('[data-side-panel="whishlist"] .panel-list');

    const li = document.createElement('li');
    li.className = 'panel-item';

    li.innerHTML = `
      <a href="#" class="panel-card">
        <figure class="item-banner">
          <img src="${image}" width="46" height="46" loading="lazy" alt="${nom}">
        </figure>
        <div>
          <p class="item-title">${nom}</p>
          <span class="item-value">$${prix.toFixed(2)} x1</span>
        </div>
        <button class="item-close-btn" aria-label="Remove item">
          <ion-icon name="close-outline"></ion-icon>
        </button>
      </a>
    `;

    panelList.appendChild(li);
  });
}
</script>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const cartList = document.querySelector('[data-side-panel="cart"] .panel-list');
    const subtotalValue = document.querySelector(".subtotal-value");

    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    function updateCartDisplay() {
      cartList.innerHTML = ""; // Reset
      let total = 0;

      cart.forEach((item, index) => {
        const li = document.createElement("li");
        li.classList.add("panel-item");

        const price = parseFloat(item.price.replace("$", "")) * item.quantity;
        total += price;

        li.innerHTML = `
          <a  class="panel-card">
            <figure class="item-banner">
              <img src="${item.img}" width="46" height="46" loading="lazy" alt="${item.title}">
            </figure>
            <div>
              <p class="item-title">${item.title}</p>
              <span class="item-value">${item.price} x${item.quantity}</span>
            </div>
            <button class="item-close-btn" aria-label="Remove item">
              <ion-icon name="close-outline"></ion-icon>
            </button>
          </a>
        `;

        // Ajoute l'écouteur pour le bouton close
        li.querySelector(".item-close-btn").addEventListener("click", function (event) {
          event.preventDefault(); // Empêche la redirection
          cart.splice(index, 1); // Supprime l'élément
          localStorage.setItem("cart", JSON.stringify(cart)); // Met à jour le localStorage
          updateCartDisplay(); // Met à jour l'affichage sans recharger la page
        });

        cartList.appendChild(li);
      });

      subtotalValue.textContent = `$${total.toFixed(2)}`;
    }

    updateCartDisplay(); // Initialisation
  });
</script>
<script>
  function ajouterArticle(productName, quantity, price) {
    fetch('add_to_wishlist.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        product_name: productName,
        quantity: quantity,
        price: price
      })
    })
    .then(res => res.json())
    .then(data => {
      console.log(data.message);
    });
  }
</script>
<script>
  function payer() {
    fetch('payer.php', {
      method: 'POST'
    })
    .then(res => res.json())
    .then(data => {
      alert(data.message);
      // Vider la liste affichée dans la wishlist
      document.querySelector('[data-side-panel="whishlist"] .panel-list').innerHTML = '';
    });
  }
</script>
</body>
<script>
function ajouterWishlist(nom, prix, image) {
  // Envoi vers PHP
  fetch('ajouter_wishlist.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      nom: nom,
      prix: prix,
      image: image
    })
  })
  .then(res => res.json())
  .then(data => {
    alert(data.message);

    // En option : afficher l'article dans le aside dynamiquement
    const panelList = document.querySelector('[data-side-panel="whishlist"] .panel-list');

    const li = document.createElement('li');
    li.className = 'panel-item';

    li.innerHTML = `
      <a href="#" class="panel-card">
        <figure class="item-banner">
          <img src="${image}" width="46" height="46" loading="lazy" alt="${nom}">
        </figure>
        <div>
          <p class="item-title">${nom}</p>
          <span class="item-value">$${prix.toFixed(2)} x1</span>
        </div>
        <button class="item-close-btn" aria-label="Remove item">
          <ion-icon name="close-outline"></ion-icon>
        </button>
      </a>
    `;

    panelList.appendChild(li);
  });
}
</script>


<script>
  document.addEventListener("DOMContentLoaded", function () {
    const addToCartButtons = document.querySelectorAll(".btn.btn-primary");

    addToCartButtons.forEach(button => {
      button.addEventListener("click", function () {
        const card = button.closest(".product-card");
        const title = card.querySelector(".card-title a").textContent;
        const price = card.querySelector(".price").textContent;
        const imgSrc = card.querySelector("img").getAttribute("src");

        const product = {
          title,
          price,
          img: imgSrc,
          quantity: 1
        };

        let cart = JSON.parse(localStorage.getItem("cart")) || [];

        const existing = cart.find(item => item.title === product.title);
        if (existing) {
          existing.quantity += 1;
        } else {
          cart.push(product);
        }

        localStorage.setItem("cart", JSON.stringify(cart));
      const customAlert = document.getElementById("custom-alert");
customAlert.style.display = "block";
setTimeout(() => {
  customAlert.style.display = "none";
}, 3000); // le message disparaît après 3 secondes

        updateCartDisplay(); // mettre à jour l'affichage en live
      });
    });
  });
</script>
<div id="custom-alert" style="display:none; position:fixed; top:20px; right:20px; background-color:#f8d7da; color:#721c24; padding:16px; border-radius:8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); z-index:9999;">
  <strong>Flora :</strong> Produit ajouté au panier !
</div>

</body>

</html>