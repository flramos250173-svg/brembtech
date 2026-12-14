import { initializeApp } from 'https://www.gstatic.com/firebasejs/13.4.0/firebase-app.js';
import {
    createUserWithEmailAndPassword,
    getAuth,
    GoogleAuthProvider,
    sendPasswordResetEmail,
    signInWithEmailAndPassword,
    signInWithPopup,
} from 'https://www.gstatic.com/firebasejs/13.4.0/firebase-auth.js';
import { doc, getFirestore, serverTimestamp, setDoc } from 'https://www.gstatic.com/firebasejs/13.4.0/firebase-firestore.js';

const config = window.firebaseConfig;
if (!config?.apiKey || !config?.projectId) {
    console.error('Firebase is not configured for this application.');
} else {
    const app = initializeApp(config);
    const auth = getAuth(app);
    const firestore = getFirestore(app);
    let csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    const status = document.getElementById('firebase-auth-status');
    if (config.measurementId) {
        import('https://www.gstatic.com/firebasejs/13.4.0/firebase-analytics.js')
            .then(async ({ getAnalytics, isSupported }) => { if (await isSupported()) getAnalytics(app); })
            .catch(() => {});
    }

    function showStatus(message, isError = true) {
        if (!status) return;
        status.textContent = message;
        status.hidden = false;
        status.setAttribute('role', isError ? 'alert' : 'status');
    }

    function friendlyError(error) {
        const messages = {
            'auth/invalid-credential': 'The email or password is incorrect.',
            'auth/email-already-in-use': 'An account already uses this email. Sign in instead.',
            'auth/weak-password': 'Choose a password with at least 8 characters.',
            'auth/popup-closed-by-user': 'Google sign-in was cancelled.',
            'auth/unauthorized-domain': 'This website domain is not yet authorized in Firebase.',
            'auth/network-request-failed': 'Could not reach Firebase. Check your connection and try again.',
        };
        return messages[error?.code] || error?.message || 'Sign-in failed. Please try again.';
    }

    async function refreshCsrfToken() {
        const response = await fetch(`${window.location.pathname}${window.location.search}`, {
            method: 'GET',
            credentials: 'same-origin',
            cache: 'no-store',
            headers: { Accept: 'text/html' },
        });
        if (!response.ok) throw new Error('Your session expired. Reload the page and try again.');

        const page = new DOMParser().parseFromString(await response.text(), 'text/html');
        const token = page.querySelector('meta[name="csrf-token"]')?.content
            || page.querySelector('input[name="_token"]')?.value;
        if (!token) throw new Error('Could not refresh your session. Reload the page and try again.');

        csrf = token;
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta) meta.content = token;
        document.querySelectorAll('input[name="_token"]').forEach((input) => { input.value = token; });
    }

    async function postFirebaseSession(endpoint, payload) {
        const send = () => fetch(endpoint, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify(payload),
        });
        let response = await send();
        if (response.status === 419) {
            await refreshCsrfToken();
            response = await send();
        }

        const result = await response.json().catch(() => ({}));
        if (!response.ok) throw new Error(result.message || 'Could not start your session. Please reload and try again.');

        return result;
    }

    async function migrateLegacyLogin() {
        const sendLegacyLogin = () => fetch(loginForm.action, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', Accept: 'text/html', 'X-CSRF-TOKEN': csrf },
            body: new URLSearchParams(new FormData(loginForm)),
        });
        let legacyResponse = await sendLegacyLogin();
        if (legacyResponse.status === 419) {
            await refreshCsrfToken();
            legacyResponse = await sendLegacyLogin();
        }
        const loginUrl = new URL(loginForm.action, window.location.href);
        if (!legacyResponse.redirected || new URL(legacyResponse.url).pathname === loginUrl.pathname) {
            throw new Error('The email or password is incorrect.');
        }

        const page = new DOMParser().parseFromString(await legacyResponse.text(), 'text/html');
        const refreshedCsrf = page.querySelector('meta[name="csrf-token"]')?.content;
        if (refreshedCsrf) {
            csrf = refreshedCsrf;
            document.querySelector('meta[name="csrf-token"]').content = refreshedCsrf;
        }

        try {
            const credential = await createUserWithEmailAndPassword(auth,
                loginForm.elements.email.value, loginForm.elements.password.value);
            await completeSignIn(credential.user, loginForm.dataset.linkUrl);
        } catch (error) {
            if (error?.code === 'auth/email-already-in-use') {
                window.location.assign(legacyResponse.url);
                return;
            }
            throw error;
        }
    }

    async function completeSignIn(user, endpoint, profile = {}) {
        if (!user.emailVerified) {
            const { sendEmailVerification } = await import('https://www.gstatic.com/firebasejs/13.4.0/firebase-auth.js');
            await sendEmailVerification(user).catch(() => {});
        }
        const result = await postFirebaseSession(endpoint, {
            ...profile,
            id_token: await user.getIdToken(),
        });

        try {
            await setDoc(doc(firestore, 'profiles', user.uid), {
                name: result.profile.name,
                email: result.profile.email,
                updatedAt: serverTimestamp(),
            }, { merge: true });
        } catch (error) {
            console.warn('Firestore profile sync failed:', error);
        }
        window.location.assign(result.redirect);
    }

    const loginForm = document.querySelector('[data-firebase-login]');
    loginForm?.addEventListener('submit', async (event) => {
        event.preventDefault();
        showStatus('Signing in…', false);
        const button = loginForm.querySelector('[type="submit"]');
        button.disabled = true;
        try {
            const user = (await signInWithEmailAndPassword(auth,
                loginForm.elements.email.value, loginForm.elements.password.value)).user;
            await completeSignIn(user, loginForm.dataset.sessionUrl);
        } catch (error) {
            if (['auth/user-not-found', 'auth/invalid-credential', 'auth/wrong-password'].includes(error?.code)) {
                try {
                    showStatus('Checking your existing account…', false);
                    await migrateLegacyLogin();
                } catch (migrationError) {
                    showStatus(friendlyError(migrationError));
                }
            } else {
                showStatus(friendlyError(error));
            }
        } finally {
            button.disabled = false;
        }
    });

    document.querySelector('[data-firebase-google]')?.addEventListener('click', async (event) => {
        const button = event.currentTarget;
        showStatus('Opening Google sign-in…', false);
        try {
            const result = await signInWithPopup(auth, new GoogleAuthProvider());
            await completeSignIn(result.user, button.dataset.sessionUrl);
        } catch (error) {
            showStatus(friendlyError(error));
        }
    });

    const registerForm = document.querySelector('[data-firebase-register]');
    registerForm?.addEventListener('submit', async (event) => {
        event.preventDefault();
        const values = new FormData(registerForm);
        if (values.get('password') !== values.get('password_confirmation')) {
            showStatus('The passwords do not match.');
            return;
        }
        if (String(values.get('password')).length < 8) {
            showStatus('Choose a password with at least 8 characters.');
            return;
        }

        showStatus('Creating your account…', false);
        const button = registerForm.querySelector('[type="submit"]');
        button.disabled = true;
        try {
            const credential = await createUserWithEmailAndPassword(auth, values.get('email'), values.get('password'));
            const profile = Object.fromEntries(['name', 'email', 'role', 'phone', 'address']
                .filter((key) => values.has(key))
                .map((key) => [key, values.get(key)]));
            await completeSignIn(credential.user, registerForm.dataset.registerUrl, profile);
        } catch (error) {
            showStatus(friendlyError(error));
        } finally {
            button.disabled = false;
        }
    });

    const resetForm = document.querySelector('[data-firebase-reset]');
    resetForm?.addEventListener('submit', async (event) => {
        event.preventDefault();
        showStatus('If an account exists for that address, a reset link is on its way.', false);
        try {
            await sendPasswordResetEmail(auth, resetForm.elements.email.value);
        } catch (error) {
            if (error?.code !== 'auth/user-not-found' && error?.code !== 'auth/invalid-email') {
                showStatus(friendlyError(error));
            }
        }
    });
}
