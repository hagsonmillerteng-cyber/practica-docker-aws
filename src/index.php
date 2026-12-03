<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plataforma de Clientes - MariaDB & Email</title>
    <!-- Materialize CSS CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <!-- Google Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        .card-panel-custom,
        .card-content {
            overflow: visible !important;
        }
        .select-wrapper input.select-dropdown {
            margin-bottom: 18px !important;
        }
        .dropdown-content {
            z-index: 999 !important;
            max-height: 220px !important;
        }
        body {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
            background-color: #f4f6f9;
        }
        main {
            flex: 1 0 auto;
        }
        .hero-section {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 60px 0;
        }
        .card-panel-custom {
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
            padding: 20px;
        }
        .brand-logo-text {
            font-weight: 700;
            letter-spacing: 1px;
        }
        .table-container {
            overflow-x: auto;
        }
        tr {
            transition: background-color 0.3s ease;
        }
        .toast {
            border-radius: 8px !important;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="indigo darken-3">
        <div class="nav-wrapper container">
            <a href="#" class="brand-logo brand-logo-text"><i class="material-icons left">verified_user</i>ClientFlow</a>
            <ul id="nav-mobile" class="right hide-on-med-and-down">
                <li><a href="#registro">Registro</a></li>
                <li><a href="#directorio">Directorio (<span id="counter-badge">0</span>)</a></li>
            </ul>
        </div>
    </nav>

    <main>
        <!-- Hero Section -->
        <div class="hero-section center-align">
            <div class="container">
                <h1 class="header white-text text-lighten-2" style="font-size: 2.8rem; font-weight: 700;">Gestión Inteligente de Clientes</h1>
                <p class="col s12 light" style="font-size: 1.2rem; max-width: 700px; margin: 0 auto 20px auto;">
                    Administra, edita y registra tu base de datos conectada a MariaDB con sistema de notificaciones por correo.
                </p>
                <a href="#registro" class="waves-effect waves-light btn-large teal accent-4 pulse btn-rounded"><i class="material-icons left">person_add</i>Comenzar Registro</a>
            </div>
        </div>

        <div class="container" style="margin-top: -30px;">
            <div class="row" style="margin-top: 30px;">
                
                <!-- Columna Formulario -->
                <div class="col s12 l4" id="registro">
                    <div class="card card-panel-custom white">
                        <div class="card-content" style="padding: 0;">
                            <span class="card-title indigo-text text-darken-3" id="form-title" style="font-weight: 700;">
                                <i class="material-icons left">person_add</i>Registrar Cliente
                            </span>
                            <p class="grey-text text-darken-1" style="margin-bottom: 20px;">Complete los datos solicitados a continuación.</p>
                            
                            <form id="user-form">
                                <input type="hidden" id="user-id" value="-1">
                                <div class="input-field">
                                    <i class="material-icons prefix">account_circle</i>
                                    <input id="name" type="text" class="validate" required>
                                    <label for="name">Nombre Completo</label>
                                </div>
                                <div class="input-field">
                                    <i class="material-icons prefix">email</i>
                                    <input id="email" type="email" class="validate" required>
                                    <label for="email">Correo Electrónico</label>
                                </div>
                                <div class="input-field">
                                    <i class="material-icons prefix">phone</i>
                                    <input id="phone" type="tel" class="validate" pattern="[0-9]{7,15}" required>
                                    <label for="phone">Teléfono (7-15 dígitos)</label>
                                </div>
                                <div class="input-field" style="margin-bottom: 28px;">
                                    <i class="material-icons prefix">work</i>
                                    <select id="role" class="browser-default" required style="margin-left: 3rem; width: calc(100% - 3rem); margin-top: 8px; height: 42px; border: 1px solid #9e9e9e; border-radius: 4px; background-color: #fff;">
                                        <option value="" disabled selected>Seleccione un rol</option>
                                        <option value="Administrador">Administrador</option>
                                        <option value="Desarrollador">Desarrollador</option>
                                        <option value="Diseñador">Diseñador UI/UX</option>
                                        <option value="Marketing">Marketing / Ventas</option>
                                        <option value="Cliente VIP">Cliente VIP</option>
                                    </select>
                                </div>

                                <div class="center-align" style="margin-top: 30px;">
                                    <button type="submit" id="btn-submit" class="waves-effect waves-light btn indigo darken-3 col s12" style="height: 45px; border-radius: 6px;">
                                        <i class="material-icons left">save</i>Guardar Registro
                                    </button>
                                    <button type="button" id="btn-cancel" class="waves-effect waves-light btn grey lighten-1 col s12 hide" style="height: 45px; border-radius: 6px; margin-top: 10px;">
                                        <i class="material-icons left">cancel</i>Cancelar Edición
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Columna Tabla Directorio -->
                <div class="col s12 l8" id="directorio">
                    <div class="card card-panel-custom white">
                        <div class="card-content" style="padding: 0;">
                            <div class="row" style="margin-bottom: 10px;">
                                <div class="col s12 m6">
                                    <span class="card-title indigo-text text-darken-3" style="font-weight: 700; line-height: 40px;">
                                        <i class="material-icons left">group</i>Directorio Activo
                                    </span>
                                </div>
                                <div class="col s12 m6">
                                    <div class="input-field" style="margin: 0;">
                                        <i class="material-icons prefix" style="font-size: 20px;">search</i>
                                        <input id="search-input" type="text" placeholder="Buscar por nombre o correo..." style="font-size: 14px; height: 35px;">
                                    </div>
                                </div>
                            </div>

                            <div class="table-container">
                                <table class="highlight responsive-table">
                                    <thead>
                                        <tr>
                                            <th>Nombre</th>
                                            <th>Correo</th>
                                            <th>Teléfono</th>
                                            <th>Rol</th>
                                            <th class="center-align">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="users-table-body">
                                    </tbody>
                                </table>
                            </div>
                            
                            <div id="empty-state" class="center-align grey-text" style="padding: 40px 0; display: none;">
                                <i class="material-icons" style="font-size: 64px; color: #cfd8dc;">folder_open</i>
                                <p style="font-size: 1.1rem; margin-top: 10px;">No hay registros almacenados actualmente.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- Modal de Redacción de Correo -->
    <div id="email-modal" class="modal" style="border-radius: 12px; max-width: 550px;">
        <div class="modal-content">
            <h5 class="indigo-text text-darken-3" style="font-weight: 700;"><i class="material-icons left">email</i>Enviar Correo Electrónico</h5>
            <p class="grey-text text-darken-1">Redacta la información que deseas enviar al cliente.</p>
            
            <div class="input-field">
                <input type="email" id="modal_to" readonly>
                <label for="modal_to" class="active">Destinatario</label>
            </div>
            <div class="input-field">
                <input type="text" id="modal_subject" value="Notificación ClientFlow">
                <label for="modal_subject" class="active">Asunto</label>
            </div>
            <div class="input-field">
                <textarea id="modal_message" class="materialize-textarea" style="min-height: 100px;"></textarea>
                <label for="modal_message" class="active">Mensaje</label>
            </div>
        </div>
        <div class="modal-footer" style="padding-bottom: 20px; padding-right: 24px;">
            <a href="#!" class="modal-close waves-effect waves-grey btn-flat">Cancelar</a>
            <button type="button" id="btn-send-email" class="waves-effect waves-light btn green darken-1" style="border-radius: 6px;">
                Enviar <i class="material-icons right">send</i>
            </button>
        </div>
    </div>

    <!-- Modal de Eliminación -->
    <div id="delete-modal" class="modal" style="border-radius: 12px; max-width: 450px;">
        <div class="modal-content center-align">
            <i class="material-icons red-text text-darken-2" style="font-size: 64px;">warning</i>
            <h4 style="font-weight: 600; font-size: 1.5rem; margin-top: 10px;">¿Eliminar Registro?</h4>
            <p class="grey-text text-darken-2">Esta acción eliminará permanentemente al usuario de la base de datos MariaDB.</p>
        </div>
        <div class="modal-footer center-align" style="background-color: transparent; padding-bottom: 20px;">
            <a href="#!" class="modal-close waves-effect waves-grey btn-flat" style="margin-right: 10px;">Cancelar</a>
            <a href="#!" id="btn-confirm-delete" class="waves-effect waves-light btn red darken-2" style="border-radius: 6px;">Sí, Eliminar</a>
        </div>
    </div>

    <!-- Materialize JS CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            M.AutoInit();

            const userForm = document.getElementById('user-form');
            const userIdInput = document.getElementById('user-id');
            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const phoneInput = document.getElementById('phone');
            const roleSelect = document.getElementById('role');
            const tableBody = document.getElementById('users-table-body');
            const emptyState = document.getElementById('empty-state');
            const searchInput = document.getElementById('search-input');
            const counterBadge = document.getElementById('counter-badge');
            const formTitle = document.getElementById('form-title');
            const btnSubmit = document.getElementById('btn-submit');
            const btnCancel = document.getElementById('btn-cancel');

            // Modales
            const deleteModalInstance = M.Modal.init(document.getElementById('delete-modal'));
            const emailModalInstance = M.Modal.init(document.getElementById('email-modal'));
            const btnConfirmDelete = document.getElementById('btn-confirm-delete');
            const btnSendEmail = document.getElementById('btn-send-email');
            const modalTo = document.getElementById('modal_to');
            const modalSubject = document.getElementById('modal_subject');
            const modalMessage = document.getElementById('modal_message');

            let deleteTargetId = null;
            let currentUsers = [];

            // Cargar usuarios desde MariaDB
            async function renderUsers(filterText = '') {
                try {
                    const res = await fetch('api.php?action=list');
                    currentUsers = await res.json();
                    tableBody.innerHTML = '';
                    counterBadge.textContent = currentUsers.length;

                    const filteredUsers = currentUsers.filter(user => 
                        user.nombre.toLowerCase().includes(filterText.toLowerCase()) || 
                        user.email.toLowerCase().includes(filterText.toLowerCase())
                    );

                    if (filteredUsers.length === 0) {
                        emptyState.style.display = 'block';
                    } else {
                        emptyState.style.display = 'none';
                        filteredUsers.forEach(user => {
                            const tr = document.createElement('tr');
                            tr.innerHTML = `
                                <td><strong>${escapeHtml(user.nombre)}</strong></td>
                                <td>${escapeHtml(user.email)}</td>
                                <td>${escapeHtml(user.telefono)}</td>
                                <td><span class="new badge indigo darken-1 left" data-badge-caption="" style="border-radius: 4px; font-weight: 500;">${escapeHtml(user.rol)}</span></td>
                                <td class="center-align">
                                    <button onclick="openEmailModal('${user.id}')" class="btn-floating waves-effect waves-light green darken-1 tooltipped" data-position="top" data-tooltip="Enviar Correo" style="width: 36px; height: 36px; line-height: 36px; margin-right: 3px;">
                                        <i class="material-icons" style="font-size: 18px;">email</i>
                                    </button>
                                    <button onclick="editUser('${user.id}')" class="btn-floating waves-effect waves-light amber darken-2 tooltipped" data-position="top" data-tooltip="Editar" style="width: 36px; height: 36px; line-height: 36px; margin-right: 3px;">
                                        <i class="material-icons" style="font-size: 18px;">edit</i>
                                    </button>
                                    <button onclick="promptDeleteUser('${user.id}')" class="btn-floating waves-effect waves-light red darken-2 tooltipped" data-position="top" data-tooltip="Eliminar" style="width: 36px; height: 36px; line-height: 36px;">
                                        <i class="material-icons" style="font-size: 18px;">delete</i>
                                    </button>
                                </td>
                            `;
                            tableBody.appendChild(tr);
                        });
                        M.Tooltip.init(document.querySelectorAll('.tooltipped'));
                    }
                } catch (error) {
                    M.toast({html: 'Error de conexión con MariaDB.', classes: 'rounded red darken-2'});
                }
            }

            function escapeHtml(text) {
                if (!text) return '';
                return String(text).replace(/[&<>"']/g, m => ({ '&': '&', '<': '<', '>': '>', '"': '"', "'": ''' }[m]));
            }

            // Guardar/Actualizar en MariaDB
            userForm.addEventListener('submit', async function(e) {
                e.preventDefault();

                const payload = {
                    id: parseInt(userIdInput.value),
                    nombre: nameInput.value.trim(),
                    email: emailInput.value.trim(),
                    telefono: phoneInput.value.trim(),
                    rol: roleSelect.value
                };

                const res = await fetch('api.php?action=save', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                const data = await res.json();
                if (data.success) {
                    M.toast({html: '¡Guardado correctamente en MariaDB!', classes: 'rounded teal accent-4'});
                    resetForm();
                    renderUsers();
                } else {
                    M.toast({html: 'Error al guardar en MariaDB.', classes: 'rounded red darken-2'});
                }
            });

            // Editar Registro
            window.editUser = function(id) {
                const user = currentUsers.find(u => u.id == id);
                if (user) {
                    userIdInput.value = user.id;
                    nameInput.value = user.nombre;
                    emailInput.value = user.email;
                    phoneInput.value = user.telefono;
                    roleSelect.value = user.rol;
                    
                    M.updateTextFields();

                    formTitle.innerHTML = '<i class="material-icons left">edit</i>Editar Cliente';
                    btnSubmit.innerHTML = '<i class="material-icons left">update</i>Actualizar Registro';
                    btnSubmit.classList.remove('indigo');
                    btnSubmit.classList.add('amber', 'darken-3');
                    btnCancel.classList.remove('hide');

                    document.getElementById('registro').scrollIntoView({ behavior: 'smooth' });
                }
            };

            // Abrir Modal de Envío de Correo
            window.openEmailModal = function(id) {
                const user = currentUsers.find(u => u.id == id);
                if (user) {
                    modalTo.value = user.email;
                    modalSubject.value = `Información para ${user.nombre}`;
                    modalMessage.value = `Hola ${user.nombre},\n\nTus datos registrados en ClientFlow son:\n- Rol: ${user.rol}\n- Teléfono: ${user.telefono}\n- Correo: ${user.email}\n\nEscribe aquí tu mensaje adicional...`;
                    
                    M.updateTextFields();
                    M.textareaAutoResize(modalMessage);
                    emailModalInstance.open();
                }
            };

            // Enviar Correo vía PHPMailer
            btnSendEmail.addEventListener('click', async function() {
                const to = modalTo.value.trim();
                const subject = modalSubject.value.trim();
                const message = modalMessage.value.trim();

                if (!to || !subject || !message) {
                    M.toast({html: 'Completa todos los campos.', classes: 'orange'});
                    return;
                }

                M.toast({html: 'Enviando correo...', classes: 'blue'});

                const res = await fetch('api.php?action=send_email', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ to, subject, message })
                });

                const data = await res.json();
                if (data.success) {
                    M.toast({html: '¡Correo enviado exitosamente!', classes: 'rounded green darken-1'});
                    emailModalInstance.close();
                } else {
                    M.toast({html: data.message || 'Error al enviar.', classes: 'rounded red darken-2'});
                }
            });

            btnCancel.addEventListener('click', resetForm);

            function resetForm() {
                userForm.reset();
                userIdInput.value = '-1';
                formTitle.innerHTML = '<i class="material-icons left">person_add</i>Registrar Cliente';
                btnSubmit.innerHTML = '<i class="material-icons left">save</i>Guardar Registro';
                btnSubmit.classList.remove('amber', 'darken-3');
                btnSubmit.classList.add('indigo', 'darken-3');
                btnCancel.classList.add('hide');
                
                setTimeout(() => {
                    M.updateTextFields();
                }, 50);
            }

            window.promptDeleteUser = function(id) {
                deleteTargetId = id;
                deleteModalInstance.open();
            };

            btnConfirmDelete.addEventListener('click', async function() {
                if (deleteTargetId) {
                    const res = await fetch(`api.php?action=delete&id=${deleteTargetId}`);
                    const data = await res.json();
                    if (data.success) {
                        renderUsers();
                        deleteModalInstance.close();
                        M.toast({html: 'Registro eliminado.', classes: 'rounded red darken-3'});
                        deleteTargetId = null;
                    }
                }
            });

            searchInput.addEventListener('input', function(e) {
                renderUsers(e.target.value);
            });

            renderUsers();
        });
    </script>
</body>
</html>
