describe('Control de acceso y permisos', () => {
    it('redirige al login cuando no hay sesión', () => {
        cy.clearCookies();
        Cypress.session.clearAllSavedSessions();
        cy.visit('/usuarios.php');
        cy.url().should('include', 'login.php');

        cy.request({
            url: '/reporte_cuenta.php',
            followRedirect: false,
            failOnStatusCode: false,
        }).then((resp) => {
            expect(resp.status).to.eq(302);
            expect(resp.headers.location).to.include('login.php');
        });
    });

    it('impide que un cliente abra el panel de administración', () => {
        cy.loginCliente();
        cy.request({
            url: '/admin_peliculas.php',
            failOnStatusCode: false,
        }).then((resp) => {
            expect(resp.status).to.eq(403);
            expect(resp.body).to.contain('Acceso restringido');
        });
    });

    it('protege la API sin sesión (401) y sin CSRF válido (403)', () => {
        cy.clearCookies();
        Cypress.session.clearAllSavedSessions();

        cy.request({
            url: '/api/v1/peliculas?estado=inactivo',
            failOnStatusCode: false,
        }).then((resp) => {
            expect(resp.status).to.eq(401);
            expect(resp.body.error.code).to.eq('UNAUTHENTICATED');
        });

        cy.request({
            method: 'POST',
            url: '/api/v1/peliculas',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: {},
            failOnStatusCode: false,
        }).then((resp) => {
            expect(resp.status).to.eq(401);
            expect(resp.body.error.code).to.eq('UNAUTHENTICATED');
        });

        cy.loginAdmin();
        cy.request({
            method: 'POST',
            url: '/api/v1/peliculas',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-Token': 'invalido' },
            body: {},
            failOnStatusCode: false,
        }).then((resp) => {
            expect(resp.status).to.eq(403);
            expect(resp.body.error.code).to.eq('FORBIDDEN');
        });
    });

    it('impide acceso IDOR al perfil de otra cuenta y exige CSRF en formularios', () => {
        cy.loginCliente();
        cy.visit('/repertorio.php?perfil=4_juan');
        cy.url().should('include', 'usuarios.php');

        cy.obtenerCsrfPagina('/repertorio.php?perfil=1_carlos').then((csrf) => {
            cy.request({
                method: 'POST',
                url: '/repertorio.php',
                form: true,
                body: { action: 'toggle', csrf_token: csrf, perfil: '4_juan', id: 1 },
                failOnStatusCode: false,
            }).then((resp) => {
                expect(resp.body).to.have.property('error');
            });
        });

        cy.request({
            method: 'POST',
            url: '/perfil.php',
            form: true,
            body: { nombre: 'Intento sin CSRF', correo: 'carlos@gmail.com' },
            failOnStatusCode: false,
        }).then((resp) => {
            expect(resp.status).to.eq(403);
        });
    });

    it('muestra el bloqueo del panel para un cliente', () => {
        cy.loginCliente();
        cy.visit('/admin_peliculas.php', { failOnStatusCode: false });
        cy.contains('Acceso restringido').should('be.visible');
        cy.screenshot('04-acceso-denegado', { capture: 'viewport', disableTimersAndAnimations: true });
    });

    it('bloquea archivos de configuración y documentación por HTTP', () => {
        [
            ['/database_mariadb.sql', 403],
            ['/database/migrations/0.1.sql', 403],
            ['/docs/openapi.yaml', 403],
            ['/config/check_api_schema.php', 404],
        ].forEach(([ruta, esperado]) => {
            cy.request({ url: ruta, failOnStatusCode: false }).then((resp) => {
                expect(resp.status, ruta).to.eq(esperado);
            });
        });
    });
});
