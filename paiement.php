<!DOCTYPE html>
<html>
<head>
    <title>Paiement avec PayPal</title>
    <script src="https://www.paypal.com/sdk/js?client-id=AefXAajbsTTReUh3NEVPtbYhx26dBO3nRLYgE4TSo5yFdH7bghtAvcs5qJgpIsFRs9oJEaKEDrPW-m__"></script>
</head>
<body>
    <h1>Paiement avec PayPal et carte bancaire </h1>
    <div id="paypal-button-container"></div>
    
    <script>
        paypal.Buttons({
            createOrder: function(data, actions) {
                return actions.order.create({
                    purchase_units: [{
                        amount: {
                             // Montant du paiement
                        }
                    }]
                });
            },
            onApprove: function(data, actions) {
                return actions.order.capture().then(function(details) {
                    alert('Transaction réussie par ' + details.payer.name.given_name);
                });
            }
        }).render('#paypal-button-container');
    </script>
</body>
</html>
