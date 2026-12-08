
<?php

include_once "lib/php/functions.php";
include_once "parts/templates.php";

$cart_items = getCartItems();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Dearly Designed</title>

    <?php include "parts/meta.php"; ?>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Antic+Didone&family=Satisfy&display=swap');
    </style>
</head>

<body>

    <?php include "parts/navbar.php"; ?>

    <main class="container">

        <div class="card soft">
            <h1>Checkout</h1>
            <p>Please enter your information to complete your order.</p>
        </div>

        <?php if (empty($cart_items)) { ?>

            <div class="card soft">
                <h2>Your cart is empty</h2>
                <p>Add some invitations before proceeding to checkout.</p>
                <a href="product_list.php" class="form-button">
                    Browse Invitations
                </a>
            </div>

        <?php } else { ?>

            <div class="grid gap">

                <div class="col-7">

                    <div class="card soft">

                        <form action="confirmation.php" method="post">

                            <h2>Shipping Information</h2>

                            <div class="form-control">
                                <label for="address-street">Street Address</label>
                                <input
                                    id="address-street"
                                    name="street"
                                    type="text"
                                    class="form-input"
                                    placeholder="Street address"
                                    autocomplete="street-address"
                                    required>
                            </div>

                            <div class="form-control">
                                <div class="grid gap">

                                    <div class="col-6">
                                        <label for="address-city">City</label>
                                        <input
                                            id="address-city"
                                            name="city"
                                            type="text"
                                            class="form-input"
                                            placeholder="City"
                                            autocomplete="address-level2"
                                            required>
                                    </div>

                                    <div class="col-6">
                                        <label for="address-state">State</label>
                                        <input
                                            id="address-state"
                                            name="state"
                                            type="text"
                                            class="form-input"
                                            placeholder="State"
                                            autocomplete="address-level1"
                                            required>
                                    </div>

                                </div>
                            </div>

                            <div class="form-control">
                                <div class="grid gap">

                                    <div class="col-6">
                                        <label for="address-zip">Zip Code</label>
                                        <input
                                            id="address-zip"
                                            name="zip"
                                            type="text"
                                            class="form-input"
                                            placeholder="Zip Code"
                                            autocomplete="postal-code"
                                            required>
                                    </div>

                                    <div class="col-6">
                                        <label for="address-country">Country</label>
                                        <input
                                            id="address-country"
                                            name="country"
                                            type="text"
                                            class="form-input"
                                            placeholder="Country"
                                            autocomplete="country-name"
                                            required>
                                    </div>

                                </div>
                            </div>

                            <h2>Payment</h2>

                            <p>
                                This is a demonstration checkout.
                                No payment will be processed.
                            </p>

                            <div class="form-control">
                                <label for="payment-method">Payment Method</label>
                                <select
                                    id="payment-method"
                                    name="payment_method"
                                    class="form-select"
                                    required>
                                    <option value="">Select Payment Method</option>
                                    <option value="demo">Demo Payment</option>
                                </select>
                            </div>

                            <button type="submit" class="form-button">
                                Place Order
                            </button>

                        </form>

                        <p>
                            <a href="cart.php">Return to Cart</a>
                        </p>

                    </div>

                </div>

                <!-- ORDER SUMMARY -->
                <div class="col-5">

                    <div class="card soft">

                        <h2>Items in Cart</h2>

                        <div class="card-section">

                            <?php

                            echo array_reduce(
                                $cart_items,
                                function($result, $item) {

                                    $name = htmlspecialchars(
                                        $item->name,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    );

                                    $total = number_format(
                                        $item->total,
                                        2,
                                        '.',
                                        ''
                                    );

                                    return $result . "
                                        <div class='display-flex'>
                                            <div class='flex-stretch'>
                                                $name
                                                <small> x $item->amount</small>
                                            </div>
                                            <div class='flex-none'>
                                                &dollar;$total
                                            </div>
                                        </div>
                                    ";
                                },
                                ''
                            );

                            ?>

                        </div>

                        <?= cartTotals(); ?>

                    </div>

                </div>

            </div>

        <?php } ?>

    </main>

</body>
</html>
