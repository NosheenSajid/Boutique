(function () {
    const messageSelectors = [
        '[role="alert"]',
        '[role="status"]',
        '.product-alert',
        '.orders-alert',
        '.products-alert',
        '.orders-message',
        '.account-message',
        '.reset-message',
        '.forgot-error',
        '.forgot-success',
        '.login-error',
        '.register-error',
        '.admin-login-error',
        '.checkout-error',
        '.cart-notice'
    ];
    const messages = document.querySelectorAll(messageSelectors.join(', '));

    messages.forEach((message) => {
        window.setTimeout(() => {
            message.style.transition = 'opacity 0.3s ease';
            message.style.opacity = '0';
            window.setTimeout(() => message.remove(), 300);
        }, 5000);
    });
})();
