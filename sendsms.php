<<<<<<< HEAD
<?php
if (!isset($_GET['pnum']) || !isset($_GET['msg'])) {
    echo "Missing parameters.";
    exit;
}

$pnum = $_GET['pnum'];
$smsgs = $_GET['msg'];

sendsmsx($pnum, $smsgs);

function sendsmsx($pnum, $smsgs)
{
    $ch = curl_init();
    $url = "http://192.168.251/default/en_US/send.html?"; // change if your modem/router uses a different IP
    $user = "admin";
    $pass = "285952";

    $ppn = substr($pnum, 0, 4);

    switch ($ppn) {
        case '0905':
        case '0906':
        case '0915':
        case '0916':
        case '0917':
        case '0926':
        case '0927':
        case '0995':
        case '0996':
        case '0997':
            $network = 'Globe/TM';
            break;

        case '0907':
        case '0908':
        case '0909':
        case '0910':
        case '0918':
        case '0919':
        case '0920':
        case '0938':
        case '0939':
        case '0946':
        case '0947':
        case '0948':
        case '0949':
        case '0950':
        case '0951':
        case '0961':
        case '0998':
        case '0999':
            $network = 'Smart/TNT';
            break;

        default:
            $network = 'Unknown';
            break;
    }

    // Build the modem/router SMS URL
    $url .= "u=" . urlencode($user) .
            "&p=" . urlencode($pass) .
            "&number=" . urlencode($pnum) .
            "&text=" . urlencode($smsgs);

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $output = curl_exec($ch);

    if ($output === false) {
        echo "Error sending SMS: " . curl_error($ch);
    } else {
        echo "Message sent successfully to $pnum ($network)";
    }

    curl_close($ch);
}
?>
=======
<?php
if (!isset($_GET['pnum']) || !isset($_GET['msg'])) {
    echo "Missing parameters.";
    exit;
}

$pnum = $_GET['pnum'];
$smsgs = $_GET['msg'];

sendsmsx($pnum, $smsgs);

function sendsmsx($pnum, $smsgs)
{
    $ch = curl_init();
    $url = "http://192.168.251/default/en_US/send.html?"; // change if your modem/router uses a different IP
    $user = "admin";
    $pass = "285952";

    $ppn = substr($pnum, 0, 4);

    switch ($ppn) {
        case '0905':
        case '0906':
        case '0915':
        case '0916':
        case '0917':
        case '0926':
        case '0927':
        case '0995':
        case '0996':
        case '0997':
            $network = 'Globe/TM';
            break;

        case '0907':
        case '0908':
        case '0909':
        case '0910':
        case '0918':
        case '0919':
        case '0920':
        case '0938':
        case '0939':
        case '0946':
        case '0947':
        case '0948':
        case '0949':
        case '0950':
        case '0951':
        case '0961':
        case '0998':
        case '0999':
            $network = 'Smart/TNT';
            break;

        default:
            $network = 'Unknown';
            break;
    }

    // Build the modem/router SMS URL
    $url .= "u=" . urlencode($user) .
            "&p=" . urlencode($pass) .
            "&number=" . urlencode($pnum) .
            "&text=" . urlencode($smsgs);

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $output = curl_exec($ch);

    if ($output === false) {
        echo "Error sending SMS: " . curl_error($ch);
    } else {
        echo "Message sent successfully to $pnum ($network)";
    }

    curl_close($ch);
}
?>
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
