<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord</title>
    <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Section avec fond dégradé bleu et diaporama en background -->
<section class="bg-gradient-blue py-3 py-md-5 py-xl-8">
  
  <div class="bg-slideshow">
    <img src="img1.jpg" alt="Image 1">
    <img src="img2.jpg" alt="Image 2">
    <img src="img3.jpg" alt="Image 3">
    <img src="img4.jpg" alt="Image 4">
  </div>
  
  <div class="container">
    <div class="row gy-4 align-items-center">
      
      <!-- Section à gauche avec le contenu sans fond -->
      <div class="col-12 col-md-6 col-xl-7">
        <div class="d-flex justify-content-center align-items-center">
          <div class="col-12 col-xl-9">
            <!-- Logo avec texte Polyclinique à côté -->
            <div class="d-flex align-items-center mb-4">
              <img class="img-fluid rounded me-2" loading="lazy" src="logo.png" width="50" height="50" alt="BootstrapBrain Logo">
              <span class="logo-text">Polyclinique La Grace</span> <!-- Texte à côté du logo -->
            </div>
            
            <hr class="border-primary-subtle mb-4">
            
            <h2 class="h1 mb-4 text-white">Des médecins bien réputés et des diagnostiques précis</h2>
            <p class="lead mb-5 text-white">Sont les premiers pas pour votre guérison</p>
            
            <div class="text-endx">
              <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="white" class="bi bi-grip-horizontal" viewBox="0 0 16 16">
                <path d="M2 8a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm0-3a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm3 3a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm0-3a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm3 3a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm0-3a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm3 3a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm0-3a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm3 3a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm0-3a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
              </svg>
            </div>
          </div>
        </div>
      </div>

      <!-- Formulaire de connexion aligné à droite -->
      <div class="col-12 col-md-6 col-xl-5">
        <div class="card border-0 rounded-4">
          <div class="card-body p-3 p-md-4 p-xl-5">
            <!-- Formulaire de connexion -->
            <div class="row">
              <div class="col-12">
                <div class="mb-4">
                  <h3>Authentification</h3>
                </div>
              </div>
            </div>
            <form action="#!">
              <div class="row gy-3 overflow-hidden">
                <div class="col-12">
                  <div class="form-floating mb-3">
                    <input type="email" class="form-control" name="email" id="email" placeholder="mail" required>
                    <label for="email" class="form-label">Adresse mail</label>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-floating mb-3">
                    <input type="password" class="form-control" name="password" id="password" value="" placeholder="mot de passe" required>
                    <label for="password" class="form-label">Mot de passe</label>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" name="remember_me" id="remember_me">
                    <label class="form-check-label text-secondary" for="remember_me">
                      Garder ma session active
                    </label>
                  </div>
                </div>
                <div class="col-12">
                  <div class="d-grid">
                    <button class="btn btn-primary btn-lg" type="submit">Connexion</button>
                  </div>
                </div>
              </div>
            </form>
            <div class="row">
              <div class="col-12">
                <div class="d-flex gap-2 gap-md-4 flex-column flex-md-row justify-content-md-end mt-4">
                  <a href="#!">Mot de passe oublié</a>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<script src="https://unpkg.com/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
