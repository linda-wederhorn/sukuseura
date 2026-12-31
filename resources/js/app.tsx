import { createInertiaApp } from '@inertiajs/react';
import { createRoot } from 'react-dom/client';
import Page from './Pages/Page';

createInertiaApp({
    resolve: () => Page,
    setup({ el, App, props }) {
        createRoot(el!).render(<App {...props} />);
    },
});
