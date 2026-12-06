describe('Flujo principal del cliente', () => {
    const sufijo = Date.now();
    const correo = `cypress.${sufijo}@example.com`;
    const nombre = `Cliente Cypress ${sufijo}`;
    const perfil = `Perfil ${sufijo}`;

    it('registro, membresía, perfil, catálogo, reproducción y reporte', () => {
        cy.visit('/registro.php');
        cy.get('#name').type(nombre);
        cy.get('#email').type(correo);
        cy.get('#password').type('123456');
        cy.get('#password2').type('123456');
        cy.get('#registerForm').submit();

        cy.url().should('include', 'login.php?registrado=1');
        cy.contains('Cuenta creada exitosamente').should('be.visible');

        cy.get('#email').type(correo);
        cy.get('#password').type('123456');
        cy.get('#loginForm').submit();
        cy.url().should('include', 'membresia.php');

        cy.contains('button', 'Seleccionar Regular').click();
        cy.url().should('include', 'usuarios.php');

        cy.get('#addProfileBtn').click();
        cy.get('#profileModal input[name="nombre"]').type(perfil);
        cy.get('#profileModal select[name="generoFavorito"]').select('Drama');
        cy.get('#profileModal button[type="submit"]').click();

        cy.contains('.profile-name', perfil).should('be.visible');
        cy.contains('.profile-name', perfil).click();
        cy.url().should('include', 'repertorio.php?perfil=');

        cy.contains('.genre-filter .chip', 'Acción').click();
        cy.url().should('include', 'genero=Acci');
        cy.get('.carousel-item').first().click();
        cy.url().should('include', 'reproductor.php?id=');
        cy.get('video#player').should('exist');

        cy.get('meta[name="csrf-token"]').invoke('attr', 'content').then((csrf) => {
            cy.request({
                method: 'POST',
                url: '/reproductor.php',
                form: true,
                body: {
                    action: 'guardar',
                    csrf_token: csrf,
                    id: 1,
                    segundosVideo: 60,
                    duracionVideo: 120,
                    duracionTotal: 120,
                },
            }).its('body').should('deep.equal', { ok: true });
        });

        cy.visit('/reporte_avance.php');
        cy.contains('Mi avance de reproducción').should('be.visible');
        cy.get('.avance-pct').should('contain', '50%');

        cy.visit('/reporte_cuenta.php');
        cy.contains(nombre).should('be.visible');
        cy.screenshot('01-flujo-principal-reporte', { capture: 'viewport', disableTimersAndAnimations: true });
    });
});
