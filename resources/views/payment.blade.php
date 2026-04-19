<button id="checkout-button" class="btn btn-primary">
    Pay Now
</button>

<script src="https://js.stripe.com/v3/"></script>

<script>
var stripe = Stripe("{{ env('STRIPE_KEY') }}");

document.getElementById('checkout-button').addEventListener('click', function () {

    fetch("{{ route('stripe.session') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            user_id: {{ $user->id }}
        })
    })
    .then(res => res.json())
    .then(session => {
        return stripe.redirectToCheckout({ sessionId: session.id });
    });

});
</script>