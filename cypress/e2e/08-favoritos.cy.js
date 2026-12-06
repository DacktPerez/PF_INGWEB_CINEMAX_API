describe('Favoritos y lista "Ver más tarde"', () => {
    beforeEach(() => {
        cy.loginCliente();
        cy.visit('/repertorio.php?perfil=1_carlos');
    });

    it('agrega y quita un favorito desde el catálogo', () => {
        cy.contains('.carousel-item:has(.favorite-btn)', 'John Wick 4')
            .find('.favorite-btn')
            .should('not.have.class', 'favorito')
            .click();

        cy.contains('.carousel-item:has(.favorite-btn)', 'John Wick 4')
            .find('.favorite-btn')
            .should('have.class', 'favorito');

        cy.visit('/favoritos.php?perfil=1_carlos');
        cy.contains('.favorite-item', 'John Wick 4').should('be.visible');
        cy.screenshot('08-favorito-agregado', { capture: 'viewport', disableTimersAndAnimations: true });

        cy.contains('.favorite-item', 'John Wick 4').contains('button', 'Quitar').click();
        cy.contains('.favorite-item', 'John Wick 4').should('not.exist');
    });

    it('agrega y quita un título de "Ver más tarde"', () => {
        cy.contains('.carousel-item:has(.watchlist-btn)', 'John Wick 4')
            .find('.watchlist-btn')
            .should('not.have.class', 'en-lista')
            .click();

        cy.contains('.carousel-item:has(.watchlist-btn)', 'John Wick 4')
            .find('.watchlist-btn')
            .should('have.class', 'en-lista');
        cy.get('#verDespuesSection').should('be.visible');
        cy.get('#verdespues-item-2 .card-title').should('contain', 'John Wick 4');
        cy.screenshot('08-ver-mas-tarde', { capture: 'viewport', disableTimersAndAnimations: true });

        cy.contains('.carousel-item:has(.watchlist-btn)', 'John Wick 4')
            .find('.watchlist-btn')
            .click();
        cy.contains('.carousel-item:has(.watchlist-btn)', 'John Wick 4')
            .find('.watchlist-btn')
            .should('not.have.class', 'en-lista');
        cy.get('#verDespuesSection').should('not.be.visible');
    });
});
