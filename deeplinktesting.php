
<?php 

$accountId=$_GET['accountId'];
$salt='hoojBeyrekOk0nacWaij3TwunLer5OchOfEj';
$url='http://localhost/deeplink/validatingSecurelinks.php';
$hash = $_GET['hash'];
$pepper = $_GET['pepper'];

echo "Generate Secure Link<br>";
$secureLink =  $url.'?hash='.$hash.'&accountId='.$accountId.'&pepper='.$pepper;

echo "Secure Link :".$secureLink;

// Validate URLLLLL

function validateSecureUrl($salt,$secureLink):bool {
    // Retrieve the url parameters
    parse_str(parse_url($secureLink, PHP_URL_QUERY), $parameters);

    if (empty($parameters['hash']) || empty($parameters['accountId']) || empty($parameters['pepper'] )) {
        return false;
    }
    
    $_generatedHash = getHash($salt, $parameters['pepper'], $parameters['accountId']);

    if ($_generatedHash == $parameters['hash']) {
        return true;
    }

    return false;
}

function getHash($salt, $pepper, $accountId):string {
    return hash("sha256", $salt . $accountId . $pepper);
}

if (validateSecureUrl($salt, $secureLink)) {
    echo "Success: The secure link is validated";
}
else {
    echo "Error: The secure link is invalid";
}




?>
