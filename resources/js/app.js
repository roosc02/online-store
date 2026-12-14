require('./bootstrap');

document.addEventListener('DOMContentLoaded', () => {

    const rscLoginForm = document.getElementById('login-form');

    if (!rscLoginForm) {
        return;
    }

    const rscLoginPanel = document.getElementById('login-panel');
    const rscCatalogPanel = document.getElementById('catalog-panel');
    const rscLoginMessage = document.getElementById('login-message');
    const rscProductsMessage = document.getElementById('products-message');
    const rscProductsContainer = document.getElementById('products-container');
    const rscLogoutButton = document.getElementById('logout-button');
    const rscUserLabel = document.getElementById('user-label');

    const rscSessionKey = 'online_store_api_token';

    let rscToken = null;

    // Mostrar mensajes
    function rscShowMessage(rscElement, rscMessage, rscType = 'danger') {

        rscElement.textContent = rscMessage;
        rscElement.className = `alert alert-${rscType} mt-3`;
        rscElement.hidden = false;

    }

    // Limpiar mensajes
    function rscClearMessage(rscElement) {

        rscElement.textContent = '';
        rscElement.hidden = true;

    }

    // Guardar token de autenticación
    function rscSetToken(rscValue) {

        rscToken = rscValue;

        sessionStorage.setItem(rscSessionKey, rscToken);

        window.axios.defaults.headers.common.Authorization =
            `Bearer ${rscToken}`;

    }

    // Eliminar token
    function rscClearToken() {

        rscToken = null;

        sessionStorage.removeItem(rscSessionKey);

        delete window.axios.defaults.headers.common.Authorization;

    }

    // Mostrar catálogo
    function rscShowCatalog(rscUser) {

        rscLoginPanel.hidden = true;
        rscCatalogPanel.hidden = false;

        rscUserLabel.textContent =
            `Sesión iniciada: ${rscUser.name}`;

        rscClearMessage(rscLoginMessage);

    }

    // Mostrar formulario de login
    function rscShowLogin() {

        rscLoginPanel.hidden = false;
        rscCatalogPanel.hidden = true;

        rscUserLabel.textContent = '';

    }

    // Construir tarjetas de productos
    function rscRenderProducts(rscProducts) {

        rscProductsContainer.replaceChildren();

        rscClearMessage(rscProductsMessage);

        if (!Array.isArray(rscProducts) || rscProducts.length === 0) {

            rscShowMessage(
                rscProductsMessage,
                'No hay productos registrados.',
                'info'
            );

            return;

        }

        rscProducts.forEach((rscProduct) => {

            const rscColumn = document.createElement('div');
            rscColumn.className = 'col-md-3 col-sm-6';

            const rscCard = document.createElement('div');
            rscCard.className = 'card h-100 shadow-sm';

            const rscImage = document.createElement('img');

            rscImage.src = rscProduct.image ||
                'https://placehold.co/300x200?text=Product';

            rscImage.className = 'card-img-top';
            rscImage.alt = rscProduct.name || 'Product';
            rscImage.style.height = '200px';
            rscImage.style.objectFit = 'cover';

            const rscBody = document.createElement('div');
            rscBody.className = 'card-body text-center';

            const rscTitle = document.createElement('h5');
            rscTitle.className = 'card-title';
            rscTitle.textContent = rscProduct.name || 'Producto sin nombre';

            const rscPrice = document.createElement('p');
            rscPrice.className = 'card-text';

            const rscPriceValue = Number(rscProduct.price);

            rscPrice.textContent = Number.isFinite(rscPriceValue)
                ? `$${rscPriceValue.toFixed(2)}`
                : 'Precio no disponible';

            const rscButton = document.createElement('button');
            rscButton.className = 'btn btn-success';
            rscButton.textContent = 'View Product';
            rscButton.disabled = true;

            rscBody.append(rscTitle, rscPrice, rscButton);

            rscCard.append(rscImage, rscBody);

            rscColumn.append(rscCard);

            rscProductsContainer.append(rscColumn);

        });

    }

    // Consultar productos mediante la API
    async function rscLoadProducts() {

        rscClearMessage(rscProductsMessage);

        try {

            const rscResponse = await window.axios.get('/api/products');

            rscRenderProducts(rscResponse.data);

        } catch (rscError) {

            if (rscError.response?.status === 401) {

                rscClearToken();

                rscShowLogin();

                rscShowMessage(
                    rscLoginMessage,
                    'Tu sesión no es válida. Inicia sesión nuevamente.',
                    'warning'
                );

                return;

            }

            rscShowMessage(
                rscProductsMessage,
                rscError.response?.data?.message ||
                    'No se pudo cargar el catálogo.',
                'danger'
            );

        }

    }

    // Iniciar sesión mediante la API
    rscLoginForm.addEventListener('submit', async (rscEvent) => {

        rscEvent.preventDefault();

        rscClearMessage(rscLoginMessage);

        const rscEmail =
            document.getElementById('login-email').value.trim();

        const rscPassword =
            document.getElementById('login-password').value;

        try {

            const rscResponse = await window.axios.post('/api/login', {
                email: rscEmail,
                password: rscPassword
            });

            rscSetToken(rscResponse.data.token);

            rscShowCatalog(rscResponse.data.user);

            await rscLoadProducts();

        } catch (rscError) {

            rscShowMessage(
                rscLoginMessage,
                rscError.response?.data?.message ||
                    'No fue posible iniciar sesión. Verifica tus credenciales.',
                'danger'
            );

        }

    });

    // Cerrar sesión mediante la API
    rscLogoutButton.addEventListener('click', async () => {

        let rscMessage = 'Sesión cerrada correctamente.';
        let rscMessageType = 'success';

        try {

            await window.axios.post('/api/logout');

        } catch (rscError) {

            rscMessageType = 'warning';

            rscMessage = rscError.response?.status === 401
                ? 'La sesión ya no estaba activa.'
                : 'No se pudo confirmar el cierre de sesión en el servidor.';

        }

        rscClearToken();

        rscLoginForm.reset();

        rscProductsContainer.replaceChildren();

        rscClearMessage(rscProductsMessage);

        rscShowLogin();

        rscShowMessage(
            rscLoginMessage,
            rscMessage,
            rscMessageType
        );

    });

    // Recuperar sesión de la pestaña, si existe
    const rscSavedToken = sessionStorage.getItem(rscSessionKey);

    if (rscSavedToken) {

        rscSetToken(rscSavedToken);

        window.axios.get('/api/user')
            .then(async (rscResponse) => {

                rscShowCatalog(rscResponse.data);

                await rscLoadProducts();

            })
            .catch((rscError) => {

                rscClearToken();

                rscShowLogin();

                rscShowMessage(
                    rscLoginMessage,
                    rscError.response?.status === 401
                        ? 'Tu sesión expiró. Inicia sesión nuevamente.'
                        : 'No se pudo validar la sesión. Intenta iniciar sesión nuevamente.',
                    'warning'
                );

            });

    }

});
