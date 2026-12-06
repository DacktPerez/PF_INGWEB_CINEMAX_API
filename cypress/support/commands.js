// Comandos reutilizables de las pruebas de CinemaxPlus.

Cypress.Commands.add('login', (email, password) => {
    cy.session([email, password], () => {
        cy.visit('/login.php');
        cy.get('#email').type(email);
        cy.get('#password').type(password);
        cy.get('#loginForm').submit();
        cy.url().should('not.include', 'login.php');
    });
});

Cypress.Commands.add('loginCliente', () => {
    cy.login('carlos@gmail.com', '123456');
});

Cypress.Commands.add('loginAdmin', () => {
    cy.login('admin@test.com', '123456');
});

Cypress.Commands.add('seleccionarPerfil', (perfil = '1_carlos') => {
    cy.visit(`/repertorio.php?perfil=${perfil}`);
    cy.get('.hero-title').should('be.visible');
});

Cypress.Commands.add('obtenerCsrfPagina', (ruta) => {
    cy.visit(ruta);
    return cy.get('meta[name="csrf-token"]').invoke('attr', 'content');
});

Cypress.Commands.add('obtenerCsrf', () => {
    return cy.obtenerCsrfPagina('/admin_peliculas.php');
});
