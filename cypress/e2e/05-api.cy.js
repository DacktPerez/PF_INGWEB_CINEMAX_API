describe('API de películas: respuestas y errores', () => {
    it('lista la colección pública sin datos sensibles', () => {
        cy.request('/api/v1/peliculas').then((resp) => {
            expect(resp.status).to.eq(200);
            expect(resp.headers['content-type']).to.include('application/json');
            expect(resp.body.success).to.eq(true);
            expect(resp.body.data).to.be.an('array').and.have.length.greaterThan(0);
            expect(resp.body.data[0]).to.not.have.property('video_url');
            cy.writeFile('docs/pruebas/evidencias/api-listado.json', resp.body);
        });
    });

    it('consulta el detalle y aplica filtros', () => {
        cy.request('/api/v1/peliculas/1').then((resp) => {
            expect(resp.status).to.eq(200);
            expect(resp.body.data.id).to.eq(1);
        });

        cy.request('/api/v1/peliculas?genero=Animaci%C3%B3n&limite=2').then((resp) => {
            expect(resp.status).to.eq(200);
            expect(resp.body.data.length).to.be.at.most(2);
            resp.body.data.forEach((item) => expect(item.genero).to.eq('Animación'));
        });
    });

    it('devuelve los errores públicos esperados', () => {
        cy.request({ url: '/api/v1/peliculas/999999', failOnStatusCode: false }).then((resp) => {
            expect(resp.status).to.eq(404);
            expect(resp.body.error.code).to.eq('MOVIE_NOT_FOUND');
        });

        cy.request({ url: '/api/v1/peliculas?limite=101', failOnStatusCode: false }).then((resp) => {
            expect(resp.status).to.eq(422);
            expect(resp.body.error.code).to.eq('VALIDATION_ERROR');
        });

        cy.request({ url: '/api/v1/desconocida', failOnStatusCode: false }).then((resp) => {
            expect(resp.status).to.eq(404);
            expect(resp.body.error.code).to.eq('ROUTE_NOT_FOUND');
        });

        cy.request({ method: 'PATCH', url: '/api/v1/peliculas', failOnStatusCode: false }).then((resp) => {
            expect(resp.status).to.eq(405);
            expect(resp.headers.allow).to.include('GET');
            expect(resp.headers.allow).to.include('POST');
        });

        cy.request({ url: '/api/v1/peliculas?estado=inactivo', failOnStatusCode: false }).then((resp) => {
            expect(resp.status).to.eq(401);
        });
    });

    it('ejecuta el ciclo administrativo completo', () => {
        cy.loginAdmin();
        cy.obtenerCsrf().then((csrf) => {
            const headers = {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-Token': csrf,
            };
            const titulo = `API Cypress ${Date.now()}`;
            const datos = {
                titulo,
                genero: 'Drama',
                anio: 2024,
                duracion: 100,
                imagen_url: 'https://example.com/api.jpg',
                video_url: null,
                estado: 'activo',
            };

            cy.request({ method: 'POST', url: '/api/v1/peliculas', headers, body: datos }).then((creado) => {
                expect(creado.status).to.eq(201);
                expect(creado.body.data.titulo).to.eq(titulo);
                expect(creado.headers).to.have.property('location');
                const id = creado.body.data.id;

                cy.request({
                    url: `/api/v1/peliculas/${id}`,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                }).then((detalle) => {
                    expect(detalle.status).to.eq(200);
                    expect(detalle.body.data).to.have.property('video_url');
                    const etag = detalle.headers.etag;

                    cy.request({
                        method: 'PUT',
                        url: `/api/v1/peliculas/${id}`,
                        headers,
                        body: { ...datos, duracion: 101 },
                        failOnStatusCode: false,
                    }).then((sinEtiqueta) => {
                        expect(sinEtiqueta.status).to.eq(412);
                    });

                    cy.request({
                        method: 'PUT',
                        url: `/api/v1/peliculas/${id}`,
                        headers: { ...headers, 'If-Match': etag },
                        body: { ...datos, duracion: 101 },
                    }).then((actualizado) => {
                        expect(actualizado.status).to.eq(200);
                        expect(actualizado.body.data.duracion).to.eq(101);

                        cy.request({
                            method: 'PUT',
                            url: `/api/v1/peliculas/${id}`,
                            headers: { ...headers, 'If-Match': etag },
                            body: { ...datos, duracion: 102 },
                            failOnStatusCode: false,
                        }).then((obsoleto) => {
                            expect(obsoleto.status).to.eq(412);
                        });

                        cy.request({
                            method: 'DELETE',
                            url: `/api/v1/peliculas/${id}`,
                            headers,
                            failOnStatusCode: false,
                        }).then((baja) => {
                            expect(baja.status).to.eq(204);
                            cy.writeFile('docs/pruebas/evidencias/api-crud.json', {
                                creado: creado.body,
                                actualizado: actualizado.body,
                                baja: baja.status,
                            });

                            cy.clearCookies();
                            Cypress.session.clearAllSavedSessions();
                            cy.request({ url: `/api/v1/peliculas/${id}`, failOnStatusCode: false }).then((publico) => {
                                expect(publico.status).to.eq(404);
                            });
                        });
                    });
                });
            });
        });
    });
});
