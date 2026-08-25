<?php

function estVide($valeur) {
    if (trim($valeur) === "") {
        return true;
    } else {
        return false;
    }
}

function estAdresseIpValide($ip) {
    if (filter_var($ip, FILTER_VALIDATE_IP)) {
        return true;
    } else {
        return false;
    }
}

function estLatitudeValide($latitude) {
    if (is_numeric($latitude) && $latitude >= -90 && $latitude <= 90) {
        return true;
    } else {
        return false;
    }
}

function estLongitudeValide($longitude) {
    if (is_numeric($longitude) && $longitude >= -180 && $longitude <= 180) {
        return true;
    } else {
        return false;
    }
}