<?php

function clean_input($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function validate_required($field, $name) {
    if (empty($field)) {
        return "$name is required.";
    }
    return null;
}

function validate_email($email) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Invalid email format.";
    }
    return null;
}

function validate_number($value, $name) {
    if (!is_numeric($value)) {
        return "$name must be a number.";
    }
    return null;
}

function validate_positive($value, $name) {
    if ($value <= 0) {
        return "$name must be greater than 0.";
    }
    return null;
}

function validate_length($value, $name, $min, $max) {
    $len = strlen($value);
    if ($len < $min || $len > $max) {
        return "$name must be between $min and $max characters.";
    }
    return null;
}

function validate_password($password) {
    if (strlen($password) < 8) {
        return "Password must be at least 8 characters.";
    }
    return null;
}