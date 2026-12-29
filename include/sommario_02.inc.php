 <?php 
 $ashow = array();
 for ($i=1;$i<=6;$i++) { if ($nshow == $i) { $ashow[$i] = 'show'; } else { $ashow[$i] = ''; } }
 ?>

            <li class="nav-item">
                <a class="nav-link" href="main2_2.php">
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
			

            <!-- Nav Item - Pages Collapse Menu 2 -->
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
                        <a class="collapse-item" href="richieste_interventi.php" style="">Richieste e interventi</a>
                        <a class="collapse-item" href="richieste_interventi_ante.php" style="">Interventi fino al 2025</a>
                        <a class="collapse-item" href="lavoro_bilancio.php" style="">Lavoro e bilancio</a>
                        <a class="collapse-item" href="appunti_diario.php" style="">Appunti di diario</a>
						<a class="collapse-item" href="elenco_progetti.php" style="">Progetti accompagnam.</a>
                        <a class="collapse-item" href="elenco_mappe.php" style="">Mappe vulnerabilit&agrave;</a>
                    </div>
                </div>
            </li>
<!--
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse03"
                    aria-expanded="true" aria-controls="collapse03">
                    <span>Estrazione elenchi</span>
                </a>
                <div id="collapse03" class="collapse <?php //echo $ashow[3]; ?>" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="#">Famiglie in carico</a>
                        <a class="collapse-item" href="#">Tabelle di sintesi</a>
                        <a class="collapse-item" href="#">Banco Alimentare</a>
                        <a class="collapse-item" href="#">Cancellazioni GDPR</a>
                        <a class="collapse-item" href="#">Centri attivi</a>
                    </div>
                </div>
            </li>
-->			
            <!-- Nav Item - Pages Collapse Menu 4 DA AUTOMATIZZARE CON SERVIZI IMPOSTATI -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse04"
                    aria-expanded="true" aria-controls="collapse04">
                    <!-- <i class="fas fa-fw fa-cog"></i> -->
                    <span>Erogazione servizi</span>
                </a>
                <div id="collapse04" class="collapse <?php echo $ashow[4]; ?>" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <!-- <h6 class="collapse-header">Custom Components:</h6> -->
                        <a class="collapse-item" href="tabelle_servizi_diocesi.php">Elenchi e tabelle</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Pages Collapse Menu 5 -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse05"
                    aria-expanded="true" aria-controls="collapse05">
                    <!-- <i class="fas fa-fw fa-cog"></i> -->
                    <span>Amministrazione sistema</span>
                </a>
                <div id="collapse05" class="collapse <?php echo $ashow[5]; ?>" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <!-- <h6 class="collapse-header">Custom Components:</h6> -->
                        <a class="collapse-item" href="info_diocesi.php">Centri e operatori</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Pages Collapse Menu 6 -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse06"
                    aria-expanded="true" aria-controls="collapse06">
                    <!-- <i class="fas fa-fw fa-cog"></i> -->
                    <span>Altre utilit&agrave;</span>
                </a>
                <div id="collapse06" class="collapse <?php echo $ashow[6]; ?>" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <!-- <h6 class="collapse-header">Custom Components:</h6> -->
                        <a class="collapse-item" href="tabelle_standard.php" style="">Tabelle standard</a>
                        <a class="collapse-item" href="doc_utile.php" style="">Documentazione utile</a>
                        <a class="collapse-item" href="chpwd_unif.php">Cambia password</a>
                    </div>
                </div>
            </li>
