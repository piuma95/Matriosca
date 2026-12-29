 <?php 
 $ashow = array();
 for ($i=1;$i<=6;$i++) { if ($nshow == $i) { $ashow[$i] = 'show'; } else { $ashow[$i] = ''; } }
 ?>
            <li class="nav-item">
                <a class="nav-link" href="intro_admin.php">
                    <!-- <i class="fas fa-fw fa-tachometer-alt"></i> -->
                    <span>Pagina introduzione</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">
			
            <!-- Heading 
            <div class="sidebar-heading">
                Interface
            </div>
			-->
			

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse02"
                    aria-expanded="true" aria-controls="collapse02">
                    <!-- <i class="fas fa-fw fa-cog"></i> -->
                    <span>Selezione famiglie</span>
                </a>
                <div id="collapse02" class="collapse <?php echo $ashow[2]; ?>" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <!-- <h6 class="collapse-header">Custom Components:</h6> -->
                        <a class="collapse-item" href="incontri_ascolti.php" style="">Incontri o ascolti</a>
                        <a class="collapse-item" href="elenco_progetti.php" style="">Elenco progetti accomp.</a>
                        <a class="collapse-item" href="elenco_mappe.php" style="">Mappe vulnerabilit&agrave;</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse05"
                    aria-expanded="true" aria-controls="collapse05">
                    <!-- <i class="fas fa-fw fa-cog"></i> -->
                    <span>Amministrazione sistema</span>
                </a>
                <div id="collapse05" class="collapse <?php echo $ashow[5]; ?>" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <!-- <h6 class="collapse-header">Custom Components:</h6> -->
                        <a class="collapse-item" href="admin_centri.php">Gestione Centri</a>
                        <a class="collapse-item" href="admin_operatori.php">Gestione operatori</a>
                        <a class="collapse-item" href="doppi_inserimenti.php">Doppi inserimenti</a>
                        <a class="collapse-item" href="">Controllo CdA</a>
                        <a class="collapse-item" href="">Stampa CdA </a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse06"
                    aria-expanded="true" aria-controls="collapse06">
                    <!-- <i class="fas fa-fw fa-cog"></i> -->
                    <span>Altre utilit&agrave;</span>
                </a>
                <div id="collapse06" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <!-- <h6 class="collapse-header">Custom Components:</h6> -->
                        <a class="collapse-item" href="#">Documentazione utile</a>
                        <!-- <a class="collapse-item" href="#">Forum</a> -->
                        <a class="collapse-item" href="chpwd_unif.php">Cambia password</a>
						<?php if (isset($_SESSION['multi'])) { ?>
                        <a class="collapse-item" href="#">Passaggio altri sistemi</a> <!-- per alcuni -->
						<?php } ?>
                    </div>
                </div>
            </li>
