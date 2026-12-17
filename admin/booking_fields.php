<?php
// Shared booking form fields for add_booking.php and edit_booking.php.
// Expects $booking (array of current values, may be empty).
$value = fn($key) => e($booking[$key] ?? '');
$current_location = $booking['location'] ?? '';
?>
<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Name</label>
        <input type="text" id="name" name="name" value="<?= $value('name') ?>" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" value="<?= $value('email') ?>" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label for="phone" class="form-label">Phone</label>
        <input type="tel" id="phone" name="phone" value="<?= $value('phone') ?>" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label for="address" class="form-label">Address</label>
        <input type="text" id="address" name="address" value="<?= $value('address') ?>" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label for="location" class="form-label">Where To</label>
        <select id="location" name="location" class="form-select" required>
            <option value="" disabled<?= $current_location === '' ? ' selected' : '' ?>>Select a tour package</option>
            <?php if ($current_location !== '' && !isset(PACKAGES[$current_location])): ?>
                <!-- Older bookings may use a package name that is no longer in the list. -->
                <option value="<?= e($current_location) ?>" selected><?= e($current_location) ?></option>
            <?php endif; ?>
            <?php foreach (PACKAGES as $name => $_): ?>
                <option value="<?= e($name) ?>"<?= $name === $current_location ? ' selected' : '' ?>><?= e($name) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-6">
        <label for="guests" class="form-label">How many guests</label>
        <input type="number" id="guests" min="1" name="guests" value="<?= $value('guests') ?>" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label for="arrivals" class="form-label">Arrivals</label>
        <input type="date" id="arrivals" name="arrivals" value="<?= $value('arrivals') ?>" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label for="leaving" class="form-label">Leaving</label>
        <input type="date" id="leaving" name="leaving" value="<?= $value('leaving') ?>" class="form-control" required>
    </div>
</div>
