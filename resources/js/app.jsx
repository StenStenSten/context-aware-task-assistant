import 'vite/modulepreload-polyfill';
import RefreshRuntime from 'react-refresh/runtime';

if (import.meta.hot) {
    RefreshRuntime.injectIntoGlobalHook(window);
    window.$RefreshReg$ = () => { };
    window.$RefreshSig$ = () => (type) => type;
    window.__vite_plugin_react_preamble_installed__ = true;
}

import '../css/app.css';
import './bootstrap';
import { createRoot } from 'react-dom/client';

import Onboarding from './onboarding';
import ShoppingList from './components/ShoppingList'; // <-- import your shopping list

// Render Onboarding if its root exists
const onboardingEl = document.getElementById('onboarding-root');
if (onboardingEl) {
    createRoot(onboardingEl).render(<Onboarding />);
}

// Render ShoppingList if its root exists
const shoppingEl = document.getElementById('shopping-list');
if (shoppingEl) {
    createRoot(shoppingEl).render(<ShoppingList />);
}
