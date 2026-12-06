describe('Administración del catálogo', () => {
    const base = `Cypress ${Date.now()}`;
    const titulo = `${base} original`;
    const tituloEditado = `${base} editado`;

    before(() => {
        cy.loginAdmin();
    });

    it('crea, edita, desactiva y reactiva un título desde el panel', () => {
        cy.visit('/admin_peliculas.php');
        cy.get('#lista li').should('have.length.greaterThan', 0);

        // La búsqueda se mantiene en las recargas y coincide con el título y su edición.
        cy.get('#busqueda input[name="buscar"]').type(base);

        cy.get('input[name="titulo"]').type(titulo);
        cy.get('select[name="genero"]').select('Drama');
        cy.get('input[name="anio"]').type('2024');
        cy.get('input[name="duracion"]').type('100');
        cy.get('input[name="imagen_url"]').type('https://example.com/cypress.jpg');
        cy.contains('#editor button', 'Guardar').click();

        cy.contains('#mensaje', 'Cambios guardados').should('be.visible');
        cy.contains('#lista li', base).should('be.visible');

        cy.contains('#lista li', base).contains('button', 'Editar').click();
        cy.get('input[name="titulo"]').should('have.value', titulo);
        cy.get('input[name="titulo"]').clear().type(tituloEditado);
        cy.contains('#editor button', 'Guardar').click();
        cy.contains('#lista li', tituloEditado).should('be.visible');

        cy.contains('#lista li', tituloEditado).contains('button', 'Desactivar').click();
        cy.contains('#lista li', tituloEditado).should('contain', 'inactivo');

        cy.contains('#lista li', tituloEditado).contains('button', 'Editar').click();
        cy.get('input[name="titulo"]').should('have.value', tituloEditado);
        cy.get('#editor select[name="estado"]').select('activo');
        cy.contains('#editor button', 'Guardar').click();
        cy.contains('#lista li', tituloEditado).should('contain', 'activo');

        cy.screenshot('02-admin-catalogo');
    });
});
