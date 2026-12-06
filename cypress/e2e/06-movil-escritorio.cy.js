describe('Navegación y visualización en escritorio y móvil', () => {
    it('muestra la portada completa en escritorio', () => {
        cy.viewport(1280, 800);
        cy.visit('/');
        cy.contains('Películas y series sin límites').should('be.visible');
        cy.get('.landing-buttons .btn').should('have.length', 2).and('be.visible');
        cy.get('a[href="#"]').should('not.exist');
        cy.screenshot('06-portada-escritorio', { capture: 'viewport', disableTimersAndAnimations: true });
    });

    it('adapta la portada al móvil sin desbordes', () => {
        cy.viewport('iphone-x');
        cy.visit('/');
        cy.contains('Regístrate gratis').should('be.visible');
        cy.contains('Iniciar sesión').should('be.visible');
        cy.window().then((win) => {
            expect(win.document.documentElement.scrollWidth).to.be.at.most(win.innerWidth + 1);
        });
        cy.screenshot('06-portada-movil', { capture: 'viewport', disableTimersAndAnimations: true });
    });

    it('abre el menú móvil y navega al catálogo y a favoritos', () => {
        cy.viewport('iphone-x');
        cy.loginCliente();
        cy.visit('/repertorio.php?perfil=1_carlos');

        cy.window().then((win) => {
            expect(win.document.documentElement.scrollWidth).to.be.at.most(win.innerWidth + 1);
        });

        cy.get('.nav-toggle').should('be.visible').click();
        cy.get('.nav-links').should('have.class', 'open').and('be.visible');
        cy.screenshot('06-menu-movil', { capture: 'viewport', disableTimersAndAnimations: true });

        cy.get('.nav-links').contains('Mis Favoritos').click();
        cy.url().should('include', 'favoritos.php');
        cy.screenshot('06-favoritos-movil', { capture: 'viewport', disableTimersAndAnimations: true });
    });

    it('mantiene la navegación horizontal en escritorio', () => {
        cy.viewport(1280, 800);
        cy.loginCliente();
        cy.visit('/repertorio.php?perfil=1_carlos');

        cy.get('.nav-toggle').should('not.be.visible');
        cy.get('.nav-links').should('be.visible');
        cy.screenshot('06-catalogo-escritorio', { capture: 'viewport', disableTimersAndAnimations: true });
    });

    it('muestra el reporte de cuenta en móvil', () => {
        cy.viewport('iphone-x');
        cy.loginCliente();
        cy.visit('/reporte_cuenta.php');
        cy.contains('Reporte de cuenta').should('be.visible');
        cy.window().then((win) => {
            expect(win.document.documentElement.scrollWidth).to.be.at.most(win.innerWidth + 1);
        });
        cy.screenshot('06-cuenta-movil', { capture: 'viewport', disableTimersAndAnimations: true });
    });
});
