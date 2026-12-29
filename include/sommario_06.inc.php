			
            <!-- Nav Item - Pages Collapse Menu  DA AUTOMATIZZARE CON SERVIZI IMPOSTATI -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse04"
                    aria-expanded="true" aria-controls="collapse04">
                    <!-- <i class="fas fa-fw fa-cog"></i> -->
                    <span>Erogazione servizi</span>
                </a>
                <div id="collapse04" class="collapse show" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <!-- <h6 class="collapse-header">Custom Components:</h6> 
                        <a class="collapse-item" href="buttons.html">Mensa</a>
                        <a class="collapse-item" href="buttons.html">Dormitorio</a>
                        <a class="collapse-item" href="buttons.html">Centro Diurno</a>
                        <a class="collapse-item" href="buttons.html">....</a>
						-->
						<?php 
						$aelserv = EXPLODE(",",$_SESSION['idservop']);
						$query_or = '(';
						foreach ($aelserv as $val) 
						 { if ($val) { $idservizio2 = intval($val); $query_or .= 'IDSERVIZIO = '.$idservizio2.' OR '; } }
						$query_or = substr($query_or,0,strlen($query_or)-3).')'; 
						$sql = 'SELECT IDSERVIZIO, NOME FROM ca3_servizi WHERE '.$query_or.' AND (DATAFINE IS NULL OR DATAFINE like "")'; 
						$dati = mysqli_query($conn, $sql);
						while ($row = mysqli_fetch_row($dati))
 						 {
							 echo '<a class="collapse-item" style="white-space: wrap;" href="main_servizi.php?idservizio='.$row[0].'">'.$row[1].'</a>';
						 }
						?>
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
                        <a class="collapse-item" href="doc_utile.php" style="">Documentazione utile</a>
                        <a class="collapse-item" href="chpwd_unif.php">Cambia password</a>
                    </div>
                </div>
            </li>
