<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago PayPal</title>
    <script src="https://www.paypal.com/sdk/js?client-id=AdUZAJ5w8qqWnpibrGsBs6kvE6tQY_hrVlmIYAm0c2N9l_kRRs7lasL6jnHzIfnlELPwJ4_My7CKsHnC&currency=MXN"></script>
</head>
<body>
    <div id="paypal-button-container"></div>

    <script>
        paypal.Buttons({
            style:{
                color: 'blue',
                shape: 'pill',
                label: 'pay'
            },
            createOrder: function(data, actions) {
                return actions.order.create({
                    purchase_units: [{
                        amount: {
                            value: 100 // Monto en MXN
                        }
                    }]
                });
            },
        
            //Cuando el pago es aprobado
            onApprove: function(data, actions) {
                return actions.order.capture().then(function(details) {
                    window.location.href="completado.html"
                });
            },

            //Cuando el usuario cancela el pago
            onCancel: function (data) {
                alert("Pago cancelado");
                console.log(data);
            },

            //Cuando ocurre un error
            onError: function (err) {
                alert("Ocurrió un error con el pago");
                console.error(err);
            }
        }).render('#paypal-button-container');
    </script>
</body>
</html>