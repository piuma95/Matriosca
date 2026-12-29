 <?php 
 $ashow = array();
 for ($i=1;$i<=6;$i++) { if ($nshow == $i) { $ashow[$i] = 'show'; } else { $ashow[$i] = ''; } }
 ?>
            <li class="nav-item">
                <a class="nav-link" href="main2.php">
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
			
            <!-- Nav Item - Pages Collapse Menu 1 -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collsomm01"
                    aria-expanded="true" aria-controls="collsomm01">
                    <!-- <i class="fas fa-fw fa-cog"></i> -->
                    <span>Scheda nucleo familiare</span>
                </a>
                <div id="collsomm01" class="collapse <?php echo $ashow[1]; ?>" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <!-- <h6 class="collapse-header">Custom Components:</h6> -->
                        <a class="collapse-item" href="sch_nucleo.php?idnucleo=<?php echo $idnucleo; ?>&idcentro=<?php echo $idcentro; ?>" title="Ascolti Nucleo Supporto">Dati di base</a>
                        <a class="collapse-item" href="sch_ascolto.php?idnucleo=<?php echo $idnucleo; ?>&idcentro=<?php echo $idcentro; ?>" title="Situazione familiare">Dati ascolto - colloquio</a>
                        <a class="collapse-item" href="sch_condivisa.php?idnucleo=<?php echo $idnucleo; ?>&idcentro=<?php echo $idcentro; ?>" title="Per visualizzare i dati condivisi con tutti">Dati condivisi</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Pages Collapse Menu 2 -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collsomm02"
                    aria-expanded="true" aria-controls="collsomm02">
                    <!-- <i class="fas fa-fw fa-cog"></i> -->
                    <span>Richieste e interventi</span>
                </a>
                <div id="collsomm02" class="collapse <?php echo $ashow[2]; ?>" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <!-- <h6 class="collapse-header">Custom Components:</h6> -->
                        <a class="collapse-item" href="sch_intervento.php?idnucleo=<?php echo $idnucleo; ?>&idcentro=<?php echo $idcentro; ?>" title="">Interventi</a>
                        <a class="collapse-item" href="sch_intervento.php?idnucleo=<?php echo $idnucleo; ?>&idcentro=<?php echo $idcentro; ?>&azione=sintesi" title="">Sintesi economica</a>
                        <a class="collapse-item" href="sch_accesso.php?idnucleo=<?php echo $idnucleo; ?>&idcentro=<?php echo $idcentro; ?>" title="">Accesso servizi</a>
						<!-- mettere a disposizione autorizzazioni per l'anno successivo dopo la metà dell'anno -->
						<?php
						$anno_prox = date('Y') + 1; 
						if (date('m') >= 6) 
						   { 
					        echo '<a class="collapse-item" href="sch_accesso_prox.php?idnucleo='.$idnucleo.'&idcentro='.$idcentro.'" title="">Accesso servizi '.$anno_prox.'</a>';
						   }
						?>
						<?php if (isset($_SESSION['idcentroemp_a'])) { ?>
						<a class="collapse-item" href="sch_accesso_emp.php?idnucleo=<?php echo $idnucleo; ?>&idcentro=<?php echo $idcentro; ?>&idcentroemp=<?php echo $_SESSION['idcentroemp_a']; ?>" title="Solo per chi usa applicazione EMPORIO" style="background-color: #7bdaae;">Acc. emporio alimenti</a>
						<!-- mettere a disposizione autorizzazioni per l'anno successivo dopo la metà dell'anno -->
						<?php
						$anno_prox = date('Y') + 1; 
						if (date('m') >= 6) 
						   { 
					        echo '<a class="collapse-item" href="sch_accesso_emp_prox.php?idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&idcentroemp='.$_SESSION['idcentroemp_a'].'" title="Solo per chi usa applicazione EMPORIO" style="background-color: #7bdaae;">Acc. emporio alimenti<br>'.$anno_prox.'</a>';
						   }
						?>
						<?php } ?>
						<?php if (isset($_SESSION['idcentroemp_t'])) { ?>
						<a class="collapse-item" href="sch_accesso_emp.php?idnucleo=<?php echo $idnucleo; ?>&idcentro=<?php echo $idcentro; ?>&idcentroemp=<?php echo $_SESSION['idcentroemp_t']; ?>" title="Solo per chi usa applicazione EMPORIO" style="background-color: #7bdaae;">Acc. emporio tessile</a>
						<?php } ?>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Pages Collapse Menu 3 -->
            <li class="nav-item">
                <a class="nav-link" href="sch_diario.php?idnucleo=<?php echo $idnucleo; ?>&idcentro=<?php echo $idcentro; ?>">
                    <span>Appunti di diario</span></a>
            </li>
			

            <!-- Nav Item - Pages Collapse Menu 4 -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collsomm04"
                    aria-expanded="true" aria-controls="collsomm04">
                    <!-- <i class="fas fa-fw fa-cog"></i> -->
                    <span>Fruizione servizi</span>
                </a>
                <div id="collsomm04" class="collapse <?php echo $ashow[4]; ?>" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <!-- <h6 class="collapse-header">Custom Components:</h6> 
                        <a class="collapse-item" href="buttons.html" title="">Calendario annuale</a>
                        <a class="collapse-item" href="buttons.html" title="">Calendario mensile</a>
                        <a class="collapse-item" href="buttons.html" title="">Periodi</a> -->
						<?php if (isset($_SESSION['tiposervop'])) { 
						foreach ($_SESSION['tiposervop'] as $idservizio_m => $descrizione)
						 {
							 $bgcolor = '#ffffff';
							 if ($_SESSION['closeservop'][$idservizio_m] == 'S') { $bgcolor = 'yellow'; }
							 $str_menu = '<a class="collapse-item" style="white-space: wrap; background-color: '.$bgcolor.';" href="sch_servizi_new.php?idservizio='.$idservizio_m.'&idnucleo='.$idnucleo.'">'.$descrizione.'</a>';
							 echo $str_menu;
						 }
						} else { echo '<div style="text-align: center;">Il centro non registra servizi</div>'; }
						?>
						
                    </div>
                </div>
            </li>

            <!-- Nav Item - Pages Collapse Menu 5 -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collsomm05"
                    aria-expanded="true" aria-controls="collsomm05">
                    <!-- <i class="fas fa-fw fa-cog"></i> -->
                    <span>Progettazione</span>
                </a>
                <div id="collsomm05" class="collapse <?php echo $ashow[5]; ?>" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <!-- <h6 class="collapse-header">Custom Components:</h6> -->
                        <a class="collapse-item" href="progetti_accompagnamento.php?idnucleo=<?php echo $idnucleo; ?>&idcentro=<?php echo $idcentro; ?>" title="">Progetti accompagnam.</a>
                        <a class="collapse-item" href="sch_mappa26.php?idnucleo=<?php echo $idnucleo; ?>&idcentro=<?php echo $idcentro; ?>" style="" title="">Mappe vulnerabilit&agrave;</a>
                    </div>
                </div>
            </li>
