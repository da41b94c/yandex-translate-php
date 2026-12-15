<?php

declare(strict_types=1);

namespace Da41b94c\YandexTranslate;

require __DIR__.'/../src/YandexTranslate.php';

// Intercept the request in this process only. No credentials or network needed.
function curl_exec($Handle)
{
	++$GLOBALS['Attempts'];
	return '{}';
}

function curl_getinfo($Handle, $Option)
{
	return $GLOBALS['Status'];
}

function usleep($Microseconds)
{
	++$GLOBALS['Delays'];
}

$Failures = 0;
foreach ([[0, 429, 1], [2, 503, 3], [2, 403, 1], [2, 200, 1]] as [$Limit, $Status, $Expected]) {
	$Attempts = $Delays = 0;
	$Client = new YandexTranslate(['ApiKey' => 'test', 'FolderId' => 'test', 'MaxRetries' => $Limit]);
	$Result = $Client->get('test');
	printf("HTTP %d, MaxRetries=%d: %d requests, %d delays\n", $Status, $Limit, $Attempts, $Delays);
	if ($Attempts !== $Expected || $Delays !== $Expected - 1 || $Result->httpCode !== $Status || $Result->ok !== ($Status === 200)) {
		++$Failures;
	}
}
exit($Failures ? 1 : 0);
