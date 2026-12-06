describe('Pago Premium exitoso, anti-duplicado y eliminación de perfiles', () => {
    const sufijo = Date.now();
    const correo = `premium.${sufijo}@example.com`;
    const perfil = `Temporal${sufijo}`;

    before(() => {
        cy.request({
            method: 'POST',
            url: '/registro.php',
            form: true,
            body: {
                name: 'Cliente Premium QA',
                email: correo,
                password: '123456',
                password2: '123456',
            },
        });
    });

    it('completa el pago Premium con tarjeta Luhn válida y bloquea duplicados', () => {
        cy.login(correo, '123456');
        cy.visit('/membresia.php');
        cy.contains('button', 'Seleccionar Premium').click();
        cy.url().should('include', 'pago.php');

        cy.get('#numeroTarjeta').type('4111 1111 1111 1111');
        cy.get('#nombreTitular').type('Cliente Premium QA');
        cy.get('#fechaExpiracion').type('12/28');
        cy.get('#cvv').type('123');
        cy.get('#paymentForm button[type="submit"]').click();

        cy.contains('Pago exitoso').should('be.visible');

        cy.visit('/membresia.php');
        cy.contains('button', 'Seleccionar Premium').click();
        cy.contains('Ya tienes una membresía Premium activa').should('be.visible');
    });

    it('crea y elimina un perfil verificando su desaparición en cuenta', () => {
        cy.login(correo, '123456');
        cy.visit('/usuarios.php');

        cy.get('#addProfileBtn').click();
        cy.get('#profileModal input[name="nombre"]').type(perfil);
        cy.get('#profileModal select[name="generoFavorito"]').select('Acción');
        cy.get('#profileModal button[type="submit"]').click();
        cy.contains('.profile-name', perfil).should('be.visible');

        cy.on('window:confirm', () => true);
        cy.contains('.profile', perfil).find('.delete-btn').click();
        cy.contains('.profile-name', perfil).should('not.exist');
    });
});
