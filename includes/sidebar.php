 <aside class="main-sidebar sidebar-light-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" onclick="afficher('accueil');" class="brand-link">
      <img src="dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">BACK SIWA</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" onclick="afficher('accueil');"  class="d-block">Alexander Pierce</a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library  menu-open -->
         
          <li class="nav-item">
            <a href="#" onclick="afficher('dashbord');"  class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Tableau de bord                
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" onclick="afficher('client');"  class="nav-link">
              <i class="nav-icon fas fa-user"></i>
              <p>
                Clients                
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" onclick="afficher('commande');"  class="nav-link">
              <i class="fas fa-shopping-cart"></i>
              <p>  
                Commandes                
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-tools"></i>
              <p>
                Paramètres
                <i class="fas fa-angle-left right"></i>                
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="#" onclick="afficher('categorie');"  class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Catégories</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="#" onclick="afficher('etat');"  class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Etats</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="#" onclick="afficher('marque');"  class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Marques</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="#" onclick="afficher('modepaiement');"  class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Mode de paiement</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="#" onclick="afficher('produit');"  class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Produits</p>
                </a>
              </li>              
            </ul>
          </li>
        
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>