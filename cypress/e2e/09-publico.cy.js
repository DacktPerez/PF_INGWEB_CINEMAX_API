describe('Información pública para visitantes', () => {
    it('muestra los planes y el equipo sin iniciar sesión', () => {
        cy.clearCookies();
        Cypress.session.clearAllSavedSessions();

        cy.visit('/membresia.php');
        cy.contains('Elige tu membresía').should('be.visible');
        cy.contains('Regular').should('be.visible');
        cy.contains('Premium').should('be.visible');
        cy.contains('Inicia sesión para contratar').should('be.visible');
        cy.screenshot('09-planes-visitante', { capture: 'viewport', disableTimersAndAnimations: true });

        cy.contains('Inicia sesión para contratar').first().click();
        cy.url().should('include', 'login.php');

        cy.visit('/contactanos.php');
        cy.contains('Nuestro Equipo').should('be.visible');
        cy.contains('Diego Pérez').should('be.visible');
    });
});
