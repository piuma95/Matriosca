                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="profilo_operatore.php">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profilo operatore
                                </a>
								<?php if ($_SESSION['livop'] == 3) { ?>
                                <a class="dropdown-item" href="info_centro.php">
                                    <i class="fas fa-folder fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Informazioni Centro
                                </a>
								<?php } ?>
								<?php if ($_SESSION['livop'] == 2) { ?>
                                <a class="dropdown-item" href="info_diocesi.php">
                                    <i class="fas fa-folder fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Informazioni Diocesi
                                </a>
								<?php } ?>
								<?php if ($_SESSION['livop'] != 2) { ?>
                                <a class="dropdown-item" href="estrazione_carico.php">
                                    <i class="fas fa-table fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Elenco solo titolari
                                </a>
                                <a class="dropdown-item" href="estrazione_famiglie.php">
                                    <i class="fas fa-table fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Elenco completo famiglie
                                </a>
								<?php } ?>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="chpwd_unif.php">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Cambia password
                                </a>
                                <a class="dropdown-item" href="logout.php">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Esci dal programma
                                </a>
                            </div>
