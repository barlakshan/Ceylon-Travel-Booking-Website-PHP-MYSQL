<?php
$page_title = 'Book now';
$active = 'package';
require 'includes/header.php';

// Values passed from the "Book now" buttons and the home page search form.
$selected = $_GET['package'] ?? '';
$is_date  = fn($v) => is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v);
$arrivals = $is_date($_GET['arrivals'] ?? null) ? $_GET['arrivals'] : '';
$leaving  = $is_date($_GET['leaving'] ?? null) ? $_GET['leaving'] : '';
$guests   = filter_var($_GET['guests'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 50]]) ?: '';
$today    = date('Y-m-d');
?>

<div class="heading" style="background-image:url(images/header-bg-3.png)">
    <h1>Book now</h1>
</div>

<!-- booking section start -->
<section class="booking">
    <h1 class="heading-title">Book your trip!</h1>

    <form action="book_form.php" method="post" class="book-form">

        <fieldset>
            <legend><i class="fas fa-suitcase-rolling"></i> Trip details</legend>
            <div class="flex">
                <div class="inputBox">
                    <label for="location">Where to</label>
                    <select name="location" id="location" required>
                        <option value="" disabled<?= isset(PACKAGES[$selected]) ? '' : ' selected' ?>>Select a tour package</option>
                        <?php foreach (PACKAGES as $name => [, , $price]): ?>
                            <option value="<?= e($name) ?>"<?= $name === $selected ? ' selected' : '' ?>>
                                <?= e($name) ?> ($<?= number_format($price, 2) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="inputBox">
                    <label for="guests">How many guests</label>
                    <input type="number" id="guests" min="1" max="50" placeholder="Number of guests" name="guests" value="<?= e($guests) ?>" required>
                </div>
                <div class="inputBox">
                    <label for="arrivals">Arrival</label>
                    <input type="date" id="arrivals" name="arrivals" min="<?= $today ?>" value="<?= e($arrivals) ?>" required>
                </div>
                <div class="inputBox">
                    <label for="leaving">Leaving</label>
                    <input type="date" id="leaving" name="leaving" min="<?= $today ?>" value="<?= e($leaving) ?>" required>
                </div>
            </div>
        </fieldset>

        <fieldset>
            <legend><i class="fas fa-user"></i> Your details</legend>
            <div class="flex">
                <div class="inputBox">
                    <label for="name">Name</label>
                    <input type="text" id="name" placeholder="Enter your name" name="name" autocomplete="name" required>
                </div>
                <div class="inputBox">
                    <label for="email">Email</label>
                    <input type="email" id="email" placeholder="Enter your email" name="email" autocomplete="email" required>
                </div>
                <div class="inputBox">
                    <label for="phone">Phone</label>
                    <input type="tel" id="phone" placeholder="Enter your number" name="phone" autocomplete="tel" required>
                </div>
                <div class="inputBox">
                    <label for="address">Address</label>
                    <input type="text" id="address" placeholder="Enter your address" name="address" autocomplete="street-address" required>
                </div>
                <div class="inputBox third">
                    <label for="city">City</label>
                    <input type="text" id="city" placeholder="Enter your city" name="city" autocomplete="address-level2" required>
                </div>
                <div class="inputBox third">
                    <label for="state">State</label>
                    <input type="text" id="state" placeholder="Enter your state" name="state" autocomplete="address-level1" required>
                </div>
                <div class="inputBox third">
                    <label for="zip">Zip code</label>
                    <input type="text" id="zip" placeholder="Enter your zip code" name="zip" autocomplete="postal-code" required>
                </div>
            </div>
        </fieldset>

        <fieldset>
            <legend><i class="fas fa-credit-card"></i> Payment details</legend>
            <div class="accepted-cards">
                <span>Accepted cards:</span>
                <img src="images/card_img.png" alt="Visa, Mastercard, American Express and other cards">
            </div>
            <div class="flex">
                <div class="inputBox">
                    <label for="card_name">Name on card</label>
                    <input type="text" id="card_name" placeholder="Enter the name on your card" name="card_name" autocomplete="cc-name" required>
                </div>
                <div class="inputBox">
                    <label for="card_number">Credit card number</label>
                    <input type="text" id="card_number" inputmode="numeric" maxlength="19" pattern="[0-9 ]{12,19}" title="12 to 19 digits" placeholder="1111 2222 3333 4444" name="card_number" autocomplete="cc-number" required>
                </div>
                <div class="inputBox third">
                    <label for="exp_month">Exp month</label>
                    <select id="exp_month" name="exp_month" autocomplete="cc-exp-month" required>
                        <option value="" disabled selected>Month</option>
                        <?php for ($m = 1; $m <= 12; $m++): ?>
                            <option value="<?= sprintf('%02d', $m) ?>"><?= sprintf('%02d', $m) ?> - <?= date('F', mktime(0, 0, 0, $m, 1)) ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="inputBox third">
                    <label for="exp_year">Exp year</label>
                    <select id="exp_year" name="exp_year" autocomplete="cc-exp-year" required>
                        <option value="" disabled selected>Year</option>
                        <?php for ($y = (int) date('Y'); $y <= (int) date('Y') + 10; $y++): ?>
                            <option value="<?= $y ?>"><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="inputBox third">
                    <label for="cvv">CVV</label>
                    <input type="password" id="cvv" inputmode="numeric" maxlength="4" pattern="[0-9]{3,4}" title="3 or 4 digits" placeholder="123" name="cvv" autocomplete="cc-csc" required>
                </div>
            </div>
        </fieldset>

        <input type="submit" value="Proceed to checkout" class="btn" name="send">
    </form>
</section>
<!-- booking section end -->

<?php require 'includes/footer.php'; ?>
