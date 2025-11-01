import axios from 'axios';
import { loadStripe } from '@stripe/stripe-js';
import Swal from 'sweetalert2';

// Public key setup
const stripeKey = import.meta.env.VITE_STRIPE_KEY || window.StripePublicKey;

document.addEventListener('DOMContentLoaded', () => {
    const forms = document.querySelectorAll('form#stripeCheckoutForm');
    if (!forms.length) return;

    forms.forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const button = form.querySelector('button[type="submit"]');
            const url = form.getAttribute('action');

            if (!url) {
                Swal.fire('Error', 'No payment URL found.', 'error');
                return;
            }

            // Disable button
            button.disabled = true;
            button.textContent = 'Redirecting...';

            try {
                const res = await axios.post(url);
                const data = res.data;
                alert(data);
                // ✅ If server returned a direct URL
                if (data.url) {
                    window.location.href = data.url;
                    return;
                }

                // ✅ If server returned sessionId and we have public key
                if (data.id && stripeKey) {
                    const stripe = await loadStripe(stripeKey);
                    const result = await stripe.redirectToCheckout({
                        sessionId: data.id
                    });
                    if (result.error) {
                        Swal.fire('Error', result.error.message, 'error');
                    }
                    return;
                }

                Swal.fire('Error', 'Invalid checkout session.', 'error');
            } catch (err) {
                console.error(err);
                const msg = err?.response?.data?.message || 'Could not start checkout.';
                Swal.fire('Error', msg, 'error');
            } finally {
                // Re-enable button
                button.disabled = false;
                button.textContent = 'Buy with Stripe';
            }
        });
    });
});
