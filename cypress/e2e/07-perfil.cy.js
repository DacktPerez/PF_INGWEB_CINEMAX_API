describe('Actualización de datos de la cuenta', () => {
    const sufijo = Date.now();
    const correo = `perfil.${sufijo}@example.com`;
    const correoEditado = `perfil.${sufijo}.editado@example.com`;
    const nombreEditado = 'Cliente Perfil Actualizado';

    before(() => {
        cy.request({
            method: 'POST',
            url: '/registro.php',
            form: true,
            body: {
                name: 'Cliente Perfil',
                email: correo,
                password: '123456',
                password2: '123456',
            },
        });
    });

    it('cambia nombre, correo y contraseña y permite iniciar sesión con los nuevos datos', () => {
        cy.login(correo, '123456');
        cy.visit('/perfil.php');
        cy.get('#nombre').should('have.value', 'Cliente Perfil');
        cy.get('#correo').should('have.value', correo);

        cy.get('#nombre').clear().type(nombreEditado);
        cy.get('#correo').clear().type(correoEditado);
        cy.get('#actual').type('123456');
        cy.get('#nueva').type('claveNueva1');
        cy.get('#confirmar').type('claveNueva1');
        cy.get('form').submit();

        cy.url().should('include', 'perfil.php?ok=1');
        cy.contains('Datos actualizados correctamente').should('be.visible');

        cy.visit('/logout.php');
        cy.clearCookies();
        Cypress.session.clearAllSavedSessions();

        cy.login(correoEditado, 'claveNueva1');
        cy.visit('/reporte_cuenta.php');
        cy.contains(nombreEditado).should('be.visible');
        cy.screenshot('07-perfil-actualizado', { capture: 'viewport', disableTimersAndAnimations: true });
    });
});
