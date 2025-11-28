<!-- Navbar -->
<nav id="navbar">
  <ul class="navbar-items flexbox-col">
    <!-- Logo -->
    <li class="navbar-logo flexbox-left">
        <a class="navbar-item-inner flexbox">
            <i class="fas fa-bars"></i>
        </a>
    </li>



    <?php  
    include("controllers/cmenu.php");  
    if($datm){  
        foreach($datm as $dm){  
    ?>
      <li class="navbar-item flexbox-left">
        <a href="home.php?pg=<?= $dm['idpag'];?>" class="navbar-item-inner flexbox-left">
          <div class="navbar-item-inner-icon-wrapper flexbox">
            <i class="<?= $dm['icopag'];?>"></i>
          </div>
          <span class="link-text"><?= $dm['nompag'];?></span>
        </a>
      </li>
    <?php 
        } 
    } 
    ?>
  </ul>
</nav>


