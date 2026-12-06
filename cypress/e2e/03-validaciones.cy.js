describe('Validaciones y campos obligatorios', () => {
    it('rechaza el registro con datos inválidos', () => {
        cy.request({
            method: 'POST',
            url: '/registro.php',
            form: true,
            body: { name: '', email: 'invalido', password: '123', password2: '123' },
            failOnStatusCode: false,
        }).then((resp) => {
            expect(resp.status).to.eq(200);
            expect(resp.body).to.contain('Datos inválidos');
        });
    });

    it('rechaza un correo ya registrado', () => {
        cy.request({
            method: 'POST',
            url: '/registro.php',
            form: true,
            body: {
                name: 'Otro Cliente',
                email: 'carlos@gmail.com',
                password: '123456',
                password2: '123456',
            },
            failOnStatusCode: false,
        }).then((resp) => {
            expect(resp.body).to.contain('El correo ya está registrado');
        });
    });

    it('rechaza contraseñas que no coinciden', () => {
        cy.request({
            method: 'POST',
            url: '/registro.php',
            form: true,
            body: {
                name: 'Otro Cliente',
                email: `otro.${Date.now()}@example.com`,
                password: '123456',
                password2: '654321',
            },
            failOnStatusCode: false,
        }).then((resp) => {
            expect(resp.body).to.contain('Las contraseñas no coinciden');
        });
    });

    it('muestra los mensajes del formulario de registro vacío', () => {
        cy.visit('/registro.php');
        cy.get('#registerForm button[type="submit"]').click();
        cy.contains('Por favor ingresa tu nombre').should('be.visible');
        cy.contains('Ingresa un correo válido').should('be.visible');
        cy.contains('Mínimo 6 caracteres').should('be.visible');
        cy.screenshot('03-registro-campos-obligatorios', { capture: 'viewport', disableTimersAndAnimations: true });
    });

    it('rechaza una tarjeta que no cumple Luhn', () => {
        cy.loginCliente();
        cy.visit('/membresia.php');
        cy.contains('button', 'Seleccionar Premium').click();
        cy.url().should('include', 'pago.php');

        cy.get('#numeroTarjeta').type('4111 1111 1111 1112');
        cy.get('#nombreTitular').type('Carlos Contreras');
        cy.get('#fechaExpiracion').type('12/28');
        cy.get('#cvv').type('123');
        // Envía el formulario sin el listener de JavaScript para probar el servidor.
        cy.get('#paymentForm').then(($form) => $form[0].submit());

        cy.contains('Número de tarjeta inválido').should('be.visible');
        cy.wait(700);
        cy.screenshot('03-pago-tarjeta-invalida', { capture: 'viewport' });
    });

    it('rechaza una tarjeta vencida', () => {
        cy.loginCliente();
        cy.visit('/membresia.php');
        cy.contains('button', 'Seleccionar Premium').click();
        cy.url().should('include', 'pago.php');

        cy.get('#numeroTarjeta').type('4111 1111 1111 1111');
        cy.get('#nombreTitular').type('Carlos Contreras');
        cy.get('#fechaExpiracion').type('01/20');
        cy.get('#cvv').type('123');
        cy.get('#paymentForm').then(($form) => $form[0].submit());

        cy.contains('La tarjeta está vencida').should('be.visible');
    });

    it('rechaza un perfil vacío o demasiado largo', () => {
        cy.loginCliente();
        cy.obtenerCsrfPagina('/usuarios.php').then((csrf) => {
            cy.request({
                method: 'POST',
                url: '/usuarios.php',
                form: true,
                body: { csrf_token: csrf, nombre: '', generoFavorito: 'Drama', avatar: 'img/avatars/shrek.png' },
                failOnStatusCode: false,
            }).then((resp) => {
                expect(resp.body).to.contain('El nombre debe tener entre 1 y 50 caracteres');
            });

            cy.request({
                method: 'POST',
                url: '/usuarios.php',
                form: true,
                body: { csrf_token: csrf, nombre: 'a'.repeat(51), generoFavorito: 'Drama', avatar: 'img/avatars/shrek.png' },
                failOnStatusCode: false,
            }).then((resp) => {
                expect(resp.body).to.contain('El nombre debe tener entre 1 y 50 caracteres');
            });
        });
    });

    it('rechaza un correo duplicado al actualizar la cuenta', () => {
        cy.login('diego@cinemax.test', '123456');
        cy.obtenerCsrfPagina('/perfil.php').then((csrf) => {
            cy.request({
                method: 'POST',
                url: '/perfil.php',
                form: true,
                body: {
                    csrf_token: csrf,
                    nombre: 'Diego',
                    correo: 'carlos@gmail.com',
                    actual: '',
                    nueva: '',
                    confirmar: '',
                },
                failOnStatusCode: false,
            }).then((resp) => {
                expect(resp.body).to.contain('Ese correo ya está registrado');
            });
        });
    });

    it('devuelve 422 de la API con datos inválidos', () => {
        cy.loginAdmin();
        cy.obtenerCsrf().then((csrf) => {
            cy.request({
                method: 'POST',
                url: '/api/v1/peliculas',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-Token': csrf,
                },
                body: { titulo: '', genero: 'X', anio: 1800, duracion: 0, imagen_url: 'no' },
                failOnStatusCode: false,
            }).then((resp) => {
                expect(resp.status).to.eq(422);
                expect(resp.body.error.code).to.eq('VALIDATION_ERROR');
                expect(resp.body.error.details).to.have.property('titulo');
            });
        });
    });
});
