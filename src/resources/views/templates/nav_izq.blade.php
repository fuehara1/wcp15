 <div class="navbar-default sidebar navIzqApp" role="navigation">
                <div class="sidebar-nav navbar-collapse">
                    <ul class="nav" id="side-menu">
                        
                        <li>
                            <a href="#"><i class="fa fa-truck fa-fw"></i>Env&iacute;o de paquetes<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li>
                                    <a href="{{ url('/envio') }}"><i class='fa fa-plus fa-fw'></i>Cargar Env&iacute;o</a>
                                </li>

                                <li>
                                    <a href="{{ url('/importExport') }}"><i class='fa fa-list-ol fa-fw'></i>Carga masiva de Env&iacute;os</a>
                                </li>
                               
                                
                            </ul>
                        </li>

						<li>
                            <a href="#"><i class="fa fa-truck fa-fw"></i>Mis Env&iacute;os<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li>
                                    <a href="{{ url('/listadoconsultas') }}"><i class='fa fa-search fa-fw'></i>Consulta</a>
                                </li>
                                <li>
                                    <a href="{{ url('/listadooperaciones') }}"><i class='fa fa-file-pdf-o fa-fw'></i>Oper&aacute; con env&iacute;os</a>
                                </li>
                                <li>
                                    <a href="{{ url('/listadoseguimientos') }}"><i class='fa fa-file-text-o fa-fw'></i>Seguimiento</a>
                                </li>
                                <li>
                                    <a href="{{ url('/listadoarchivados') }}"><i class='fa fa-archive fa-fw'></i>Guardados</a>
                                </li>
								<li>
                                   <a href="{{ url('/envio-masivo') }}"><i class='fa fa-info-circle fa-fw'></i>Env&iacute;os masivos cargados</a>
                                </li>
                            </ul>
                        </li>                                            
                    </ul>
                </div>
            </div>